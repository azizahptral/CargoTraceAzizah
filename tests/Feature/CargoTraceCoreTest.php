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
use App\Services\ExternalService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Http;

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

        $this->carrier = Carrier::create(['name' => 'ONE Line', 'code' => 'ONE']);
        $this->origin = Location::create(['name' => 'Tanjung Priok', 'country' => 'Indonesia', 'latitude' => -6.10, 'longitude' => 106.88]);
        $this->destination = Location::create(['name' => 'Port Klang', 'country' => 'Malaysia', 'latitude' => 2.99, 'longitude' => 101.39]);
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
        $response->assertSee('Control Tower Dashboard');
    }

    public function test_customer_cannot_see_other_customers_shipment_details()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-SEA-TEST-001',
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
            'shipment_number' => 'CGT-SEA-TEST-002',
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
            'role' => 'admin', // Enforced customer role
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', [
            'email' => 'hacker@example.com',
            'role' => 'customer',
        ]);
    }

    public function test_regional_asean_validation_rejects_non_southeast_asia_ports()
    {
        $nonAseanLocation = Location::create([
            'name' => 'Rotterdam Port',
            'country' => 'Netherlands', // Non ASEAN
            'latitude' => 51.92,
            'longitude' => 4.47,
        ]);

        $shipmentService = app(ShipmentService::class);

        $this->expectException(ValidationException::class);
        $shipmentService->createShipment([
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $nonAseanLocation->id, // Should trigger regional exception
            'cargo_type' => 'Auto parts',
        ], $this->operator->id);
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
            'shipment_number' => 'CGT-SEA-TEST-TIME',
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

    public function test_accurate_eta_and_delay_calculation_rule()
    {
        $etaService = app(EtaService::class);
        $expectedArrival = Carbon::now();

        // Case 1: On-time (Estimated Arrival earlier or equal to expected)
        $resultOnTime = $etaService->evaluateDelay($expectedArrival, Carbon::now()->subHour());
        $this->assertFalse($resultOnTime['is_delayed']);
        $this->assertEquals('NONE', $resultOnTime['severity']);

        // Case 2: Delayed by 4 hours (Low: <= 6h)
        $resultLow = $etaService->evaluateDelay($expectedArrival, Carbon::now()->addHours(4));
        $this->assertTrue($resultLow['is_delayed']);
        $this->assertEquals('LOW', $resultLow['severity']);
        $this->assertEquals(4.0, $resultLow['delay_hours']);

        // Case 3: Delayed by 15 hours (Medium: >6h and <=24h)
        $resultMed = $etaService->evaluateDelay($expectedArrival, Carbon::now()->addHours(15));
        $this->assertTrue($resultMed['is_delayed']);
        $this->assertEquals('MEDIUM', $resultMed['severity']);

        // Case 4: Delayed by 30 hours (High: >24h)
        $resultHigh = $etaService->evaluateDelay($expectedArrival, Carbon::now()->addHours(30));
        $this->assertTrue($resultHigh['is_delayed']);
        $this->assertEquals('HIGH', $resultHigh['severity']);

        // Case 5: Delivered shipment is frozen and NOT actively late
        $resultDelivered = $etaService->evaluateDelay($expectedArrival->subDays(5), Carbon::now(), 'DELIVERED');
        $this->assertFalse($resultDelivered['is_delayed']);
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

    public function test_shipment_crud_by_operator_and_admin()
    {
        // Operator creates shipment
        $shipmentService = app(ShipmentService::class);
        $shipment = $shipmentService->createShipment([
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Solar Cell Modules',
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(2),
        ], $this->operator->id);

        $this->assertDatabaseHas('shipments', ['shipment_number' => $shipment->shipment_number]);

        // Operator updates shipment
        $shipmentService->updateShipment($shipment, [
            'cargo_type' => 'Solar Cell Premium Tier',
        ], $this->operator->id);

        $this->assertEquals('Solar Cell Premium Tier', $shipment->fresh()->cargo_type);

        // Operator CANNOT delete shipment (Admin only)
        $response = $this->actingAs($this->operator)->delete("/shipments/{$shipment->id}");
        $response->assertStatus(403);

        // Admin CAN delete shipment
        $responseAdmin = $this->actingAs($this->admin)->delete("/shipments/{$shipment->id}");
        $responseAdmin->assertRedirect('/shipments');
        $this->assertDatabaseMissing('shipments', ['id' => $shipment->id]);
    }

    public function test_public_tracking_portal_returns_shipment_without_login()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-SEA-PUBLIC-101',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Coffee Beans',
            'current_status' => 'IN_TRANSIT',
        ]);

        $response = $this->get('/track?shipment_number=CGT-SEA-PUBLIC-101');
        $response->assertStatus(200);
        $response->assertSee('CGT-SEA-PUBLIC-101');
        $response->assertSee('Tanjung Priok');
        $response->assertSee('Port Klang');
        // Assert customer identity is masked on public page
        $response->assertDontSee($this->customer1->email);
    }

    public function test_external_weather_api_with_fallback_on_failure()
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response(null, 500),
        ]);

        $externalService = app(ExternalService::class);
        $weather = $externalService->getWeather(1.2847, 103.8398);

        $this->assertNotNull($weather);
        $this->assertEquals('OFFLINE_FALLBACK', $weather['status']);
    }

    public function test_notification_sent_when_tracking_checkpoint_recorded()
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CGT-SEA-NOTIF-01',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Batteries',
            'current_status' => 'CREATED',
        ]);

        $trackingService = app(TrackingService::class);
        $trackingService->recordEvent($shipment, [
            'status' => 'BOOKED',
            'event_time' => Carbon::now(),
            'location_name' => 'Terminal 3',
        ], $this->operator->id);

        $this->assertEquals(1, $this->customer1->unreadNotifications()->count());
    }
}
