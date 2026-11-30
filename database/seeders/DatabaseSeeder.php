<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users with roles
        $admin = User::firstOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Azizah Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $operator = User::firstOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Budi Logistics Operator',
                'password' => Hash::make('password123'),
                'role' => 'operator',
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@cargotrace.com'],
            [
                'name' => 'PT Global Maju Customer',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'citra@customer.com'],
            [
                'name' => 'Citra Pratama',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );

        // 2. Regional Southeast Asia & Global Carriers operating in ASEAN
        $carrierOceanNetwork = Carrier::firstOrCreate(
            ['code' => 'ONE'],
            [
                'name' => 'Ocean Network Express (ASEAN)',
                'contact_email' => 'support.asean@one-line.example',
                'phone' => '+62-21-50998877',
            ]
        );

        $carrierSamudera = Carrier::firstOrCreate(
            ['code' => 'SMDR'],
            [
                'name' => 'Samudera Shipping Line (SEA)',
                'contact_email' => 'liner@samudera.example',
                'phone' => '+62-21-50998811',
            ]
        );

        $carrierRcl = Carrier::firstOrCreate(
            ['code' => 'RCL'],
            [
                'name' => 'Regional Container Lines (Bangkok-SG-JKT)',
                'contact_email' => 'commercial@rclgroup.example',
                'phone' => '+66-2-2961088',
            ]
        );

        // 3. Southeast Asia Strategic Hub Locations (ASEAN Ports)
        $locJkt = Location::firstOrCreate(
            ['name' => 'Port of Tanjung Priok'],
            [
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1022,
                'longitude' => 106.8824,
            ]
        );

        $locSgp = Location::firstOrCreate(
            ['name' => 'Port of Singapore (PSA Hub)'],
            [
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2847,
                'longitude' => 103.8398,
            ]
        );

        $locKlang = Location::firstOrCreate(
            ['name' => 'Port Klang (Westports)'],
            [
                'city' => 'Selangor',
                'country' => 'Malaysia',
                'latitude' => 2.9998,
                'longitude' => 101.3928,
            ]
        );

        $locLch = Location::firstOrCreate(
            ['name' => 'Port of Laem Chabang'],
            [
                'city' => 'Chonburi / Bangkok',
                'country' => 'Thailand',
                'latitude' => 13.0827,
                'longitude' => 100.8837,
            ]
        );

        $locCatLai = Location::firstOrCreate(
            ['name' => 'Cat Lai Port (Ho Chi Minh)'],
            [
                'city' => 'Ho Chi Minh City',
                'country' => 'Vietnam',
                'latitude' => 10.7601,
                'longitude' => 106.7938,
            ]
        );

        $locSby = Location::firstOrCreate(
            ['name' => 'Port of Tanjung Perak'],
            [
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'latitude' => -7.1994,
                'longitude' => 112.7306,
            ]
        );

        // 4. Sample Southeast Asia Regional Shipments
        
        // Shipment 1: Jakarta -> Port Klang, Malaysia (Delayed due to Malacca Strait Congestion)
        $shipment1 = Shipment::updateOrCreate(
            ['shipment_number' => 'CGT-SEA-JKT-PKG-001'],
            [
                'customer_id' => $customer1->id,
                'created_by' => $operator->id,
                'carrier_id' => $carrierOceanNetwork->id,
                'origin_id' => $locJkt->id,
                'destination_id' => $locKlang->id,
                'cargo_type' => 'Automotive Spare Parts & Electronics',
                'weight' => 14250.00,
                'volume' => 48.50,
                'expected_departure' => Carbon::now()->subDays(4),
                'expected_arrival' => Carbon::now()->subHours(10), // Passed -> Delayed by 10h
                'current_status' => 'IN_TRANSIT',
            ]
        );

        $shipment1->items()->delete();
        $shipment1->items()->createMany([
            ['item_name' => 'EV Lithium Battery Cells', 'quantity' => 20, 'weight' => 7000.00],
            ['item_name' => 'Precision Sensor Modules', 'quantity' => 15, 'weight' => 7250.00],
        ]);

        $shipment1->trackingEvents()->delete();
        $shipment1->trackingEvents()->createMany([
            [
                'user_id' => $operator->id,
                'location_id' => $locJkt->id,
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(4)->subHours(4),
                'location_name' => 'Port of Tanjung Priok, Jakarta',
                'latitude' => -6.1022,
                'longitude' => 106.8824,
                'description' => 'Export booking registered and pre-shipment container sealed.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locJkt->id,
                'status' => 'BOOKED',
                'event_time' => Carbon::now()->subDays(4)->subHours(2),
                'location_name' => 'Jakarta International Container Terminal (JICT)',
                'latitude' => -6.1022,
                'longitude' => 106.8824,
                'description' => 'Feeder vessel berth reserved (ONE ASEAN EXPRESS).',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locJkt->id,
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(4),
                'location_name' => 'Tanjung Priok Pier 300',
                'latitude' => -6.1022,
                'longitude' => 106.8824,
                'description' => 'Container loaded aboard vessel.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locSgp->id,
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subDays(2),
                'location_name' => 'Singapore PSA Feeder Anchorage',
                'latitude' => 1.2847,
                'longitude' => 103.8398,
                'description' => 'Transiting Malacca Strait towards Port Klang feeder lane.',
            ],
        ]);

        $shipment1->exceptions()->delete();
        $shipment1->exceptions()->create([
            'type' => 'PORT_CONGESTION',
            'severity' => 'MEDIUM',
            'status' => 'OPEN',
            'description' => 'Vessel queue delays in Malacca Strait corridor (+10h past ETA).',
            'detected_at' => Carbon::now()->subHours(10),
        ]);

        // Shipment 2: Surabaya -> Singapore (Delivered successfully)
        $shipment2 = Shipment::updateOrCreate(
            ['shipment_number' => 'CGT-SEA-SBY-SGP-002'],
            [
                'customer_id' => $customer2->id,
                'created_by' => $operator->id,
                'carrier_id' => $carrierSamudera->id,
                'origin_id' => $locSby->id,
                'destination_id' => $locSgp->id,
                'cargo_type' => 'Processed Agricultural Commodities & Coffee',
                'weight' => 8600.00,
                'volume' => 32.00,
                'expected_departure' => Carbon::now()->subDays(5),
                'expected_arrival' => Carbon::now()->subDays(1),
                'current_status' => 'DELIVERED',
            ]
        );

        $shipment2->items()->delete();
        $shipment2->items()->createMany([
            ['item_name' => 'Robusta Specialty Green Coffee Beans', 'quantity' => 120, 'weight' => 8600.00],
        ]);

        $shipment2->trackingEvents()->delete();
        $shipment2->trackingEvents()->createMany([
            [
                'user_id' => $operator->id,
                'location_id' => $locSby->id,
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(5)->subHours(3),
                'location_name' => 'Tanjung Perak Terminal, Surabaya',
                'latitude' => -7.1994,
                'longitude' => 112.7306,
                'description' => 'Export declaration PEB verified by Customs Surabaya.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locSby->id,
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(5),
                'location_name' => 'Tanjung Perak Pier 2',
                'latitude' => -7.1994,
                'longitude' => 112.7306,
                'description' => 'Loaded aboard Samudera Palapa vessel.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locSgp->id,
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subDays(2),
                'location_name' => 'Singapore Anchorage',
                'latitude' => 1.2847,
                'longitude' => 103.8398,
                'description' => 'Approaching PSA Singapore berths.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locSgp->id,
                'status' => 'DELIVERED',
                'event_time' => Carbon::now()->subDays(1),
                'location_name' => 'Jurong Port Logistics Hub, Singapore',
                'latitude' => 1.3000,
                'longitude' => 103.7500,
                'description' => 'Cargo safely discharged and delivered to consignee.',
            ],
        ]);

        // Shipment 3: Bangkok (Laem Chabang) -> Ho Chi Minh (Cat Lai) (Customs Hold)
        $shipment3 = Shipment::updateOrCreate(
            ['shipment_number' => 'CGT-SEA-BKK-SGN-003'],
            [
                'customer_id' => $customer1->id,
                'created_by' => $admin->id,
                'carrier_id' => $carrierRcl->id,
                'origin_id' => $locLch->id,
                'destination_id' => $locCatLai->id,
                'cargo_type' => 'Pharmaceutical Packaging Materials',
                'weight' => 5400.00,
                'volume' => 18.00,
                'expected_departure' => Carbon::now()->subDays(2),
                'expected_arrival' => Carbon::now()->addDays(2),
                'current_status' => 'CUSTOMS_HOLD',
            ]
        );

        $shipment3->items()->delete();
        $shipment3->items()->createMany([
            ['item_name' => 'Medical Grade Blister Foils', 'quantity' => 40, 'weight' => 5400.00],
        ]);

        $shipment3->trackingEvents()->delete();
        $shipment3->trackingEvents()->createMany([
            [
                'user_id' => $operator->id,
                'location_id' => $locLch->id,
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(2)->subHours(8),
                'location_name' => 'Laem Chabang Terminal C2, Thailand',
                'latitude' => 13.0827,
                'longitude' => 100.8837,
                'description' => 'Electronic cargo booking created for ASEAN coastal feeder route.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locLch->id,
                'status' => 'BOOKED',
                'event_time' => Carbon::now()->subDays(2)->subHours(4),
                'location_name' => 'Laem Chabang Gate 1',
                'latitude' => 13.0827,
                'longitude' => 100.8837,
                'description' => 'Vessel RCL Bangkok Feeder confirmed.',
            ],
            [
                'user_id' => $operator->id,
                'location_id' => $locLch->id,
                'status' => 'CUSTOMS_HOLD',
                'event_time' => Carbon::now()->subHours(6),
                'location_name' => 'Thai Customs Export Control Inspection Area',
                'latitude' => 13.0827,
                'longitude' => 100.8837,
                'description' => 'Export declaration Certificate of Origin (Form D ASEAN) audit pending.',
            ],
        ]);

        $shipment3->exceptions()->delete();
        $shipment3->exceptions()->create([
            'type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'INVESTIGATING',
            'description' => 'ASEAN Free Trade Area (Form D) trade document compliance verification required.',
            'detected_at' => Carbon::now()->subHours(6),
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'SYSTEM_INIT',
            'entity_type' => User::class,
            'entity_id' => $admin->id,
            'description' => 'CargoTrace Southeast Asia regional maritime corridors initialized.',
        ]);
    }
}
