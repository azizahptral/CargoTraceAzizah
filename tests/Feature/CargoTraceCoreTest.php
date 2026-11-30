<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\EtaService;
use App\Services\ExceptionService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

class CargoTraceCoreTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $customer1;
    protected User $customer2;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer1 = User::factory()->create(['role' => 'customer']);
        $this->customer2 = User::factory()->create(['role' => 'customer']);

        $this->carrier = Carrier::create(['name' => 'Maersk', 'code' => 'MSK']);
        $this->origin = Location::create(['name' => 'Tanjung Priok', 'latitude' => -6.10, 'longitude' => 106.88]);
        $this->destination = Location::create(['name' => 'Singapore PSA', 'latitude' => 1.28, 'longitude' => 103.83]);
    }

    public function test_guests_are_redirected_to_login()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_user_can_access_dashboard()
    {
        $response = $this->actingAs($this->operator)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Control Tower');
    }

    public function test_customer_cannot_see_other_customers_shipment_details()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-TEST-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Garments',
            'current_status' => 'CREATED',
        ]);

        $response = $this->actingAs($this->customer2)->get("/shipments/{$shipment->id}");
        $response->assertStatus(403);
    }

    public function test_customer_cannot_see_other_customer_shipment_via_api()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-TEST-002',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Electronics',
            'current_status' => 'CREATED',
        ]);

        $token = $this->customer2->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson("/api/shipments/{$shipment->id}");

        $response->assertStatus(403);
    }

    public function test_public_registration_forces_customer_role_even_if_admin_requested()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Hacker Want Admin',
            'email' => 'hacker@example.com',
            'password' => 'password123',
            'role' => 'admin', // Should be ignored and forced to customer
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', [
            'email' => 'hacker@example.com',
            'role' => 'customer',
        ]);
    }

    public function test_invalid_status_transition_is_blocked()
    {
        $shipmentService = app(ShipmentService::class);

        // DELIVERED is terminal, cannot transition to BOOKED
        $this->expectException(ValidationException::class);
        $shipmentService->validateStatusTransition('DELIVERED', 'BOOKED');
    }

    public function test_tracking_event_invalid_time_order_is_rejected()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-TEST-TIME',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Machinery',
            'current_status' => 'CREATED',
        ]);

        $trackingService = app(TrackingService::class);

        // Record first event
        $trackingService->recordEvent($shipment, [
            'status' => 'BOOKED',
            'event_time' => Carbon::now(),
            'location_name' => 'Priok Pier',
        ], $this->operator->id);

        // Attempt to record second event with past time
        $this->expectException(ValidationException::class);
        $trackingService->recordEvent($shipment, [
            'status' => 'PICKED_UP',
            'event_time' => Carbon::now()->subHours(2), // Invalid: earlier than previous
            'location_name' => 'Priok Pier',
        ], $this->operator->id);
    }

    public function test_eta_and_delay_calculation_rule()
    {
        $etaService = app(EtaService::class);

        // Case 1: On-time (expected arrival in the future)
        $resultOnTime = $etaService->evaluateDelay(Carbon::now()->addHours(10));
        $this->assertFalse($resultOnTime['is_delayed']);
        $this->assertEquals('NONE', $resultOnTime['severity']);

        // Case 2: Delayed by 4 hours (Low: <= 6h)
        $resultLow = $etaService->evaluateDelay(Carbon::now()->subHours(4));
        $this->assertTrue($resultLow['is_delayed']);
        $this->assertEquals('LOW', $resultLow['severity']);

        // Case 3: Delayed by 15 hours (Medium: >6h and <=24h)
        $resultMed = $etaService->evaluateDelay(Carbon::now()->subHours(15));
        $this->assertTrue($resultMed['is_delayed']);
        $this->assertEquals('MEDIUM', $resultMed['severity']);

        // Case 4: Delayed by 30 hours (High: >24h)
        $resultHigh = $etaService->evaluateDelay(Carbon::now()->subHours(30));
        $this->assertTrue($resultHigh['is_delayed']);
        $this->assertEquals('HIGH', $resultHigh['severity']);
    }

    public function test_unauthorized_role_cannot_manage_shipments()
    {
        // Customer tries to create shipment via API
        $token = $this->customer1->createToken('cust_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/shipments', [
                'customer_id' => $this->customer1->id,
                'carrier_id' => $this->carrier->id,
                'origin_id' => $this->origin->id,
                'destination_id' => $this->destination->id,
                'cargo_type' => 'Illegal Attempts',
            ]);

        $response->assertStatus(403);
    }

    public function test_exception_management_workflow()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-EXC-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Chemicals',
            'current_status' => 'IN_TRANSIT',
        ]);

        $excService = app(ExceptionService::class);

        // Raise exception
        $exception = $excService->createException($shipment, [
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'OPEN',
            'description' => 'Documentation review hold at border.',
        ], $this->operator->id);

        $this->assertEquals('CUSTOMS_HOLD', $exception->type);
        $this->assertEquals('OPEN', $exception->status);

        // Update to RESOLVED
        $updated = $excService->updateException($exception, [
            'status' => 'RESOLVED',
        ], $this->operator->id);

        $this->assertEquals('RESOLVED', $updated->status);
        $this->assertNotNull($updated->resolved_at);
    }
}
