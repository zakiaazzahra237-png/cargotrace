<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SEED SCENARIO CONFIGURATIONS (Skenario A, B, C Wajib Simultan)
        $scenarioA = ScenarioConfig::updateOrCreate(
            ['scenario_key' => 'SCENARIO_A'],
            [
                'name' => 'Scenario A: Southeast Asia to Europe',
                'route_code' => 'SEA-EUR',
                'route_description' => 'Maritime corridor connecting Southeast Asian hubs to North-Western European ports.',
                'delay_threshold_hours' => 12,
                'primary_exception' => ShipmentException::TYPE_CUSTOMS_HOLD,
                'target_kpi' => 'On-Time Delivery Rate',
                'description' => 'Strict 12-hour threshold. Focus on European customs clearance and maritime choke-points.',
                'is_active' => true,
            ]
        );

        $scenarioB = ScenarioConfig::updateOrCreate(
            ['scenario_key' => 'SCENARIO_B'],
            [
                'name' => 'Scenario B: Asia to North America',
                'route_code' => 'ASIA-NAM',
                'route_description' => 'Trans-Pacific shipping corridor connecting Asian industrial centers to West Coast US ports.',
                'delay_threshold_hours' => 18,
                'primary_exception' => ShipmentException::TYPE_WEATHER_DELAY,
                'target_kpi' => 'Average Delay Duration',
                'description' => '18-hour threshold. High vulnerability to seasonal Pacific storm tracks and marine weather fronts.',
                'is_active' => true,
            ]
        );

        $scenarioC = ScenarioConfig::updateOrCreate(
            ['scenario_key' => 'SCENARIO_C'],
            [
                'name' => 'Scenario C: Southeast Asia to Australia',
                'route_code' => 'SEA-AUS',
                'route_description' => 'Southern maritime route serving Australasia biosecurity & customs regimes.',
                'delay_threshold_hours' => 24,
                'primary_exception' => ShipmentException::TYPE_DOCUMENTATION_ISSUE,
                'target_kpi' => 'Exception Resolution Time',
                'description' => '24-hour threshold. Sensitive to quarantine declarations and import permit compliance.',
                'is_active' => true,
            ]
        );

        // 2. SEED CARRIERS
        $carriers = [
            [
                'code' => 'MAERSK',
                'name' => 'A.P. Moller - Maersk',
                'mode' => 'OCEAN',
                'contact_email' => 'support@maersk.com',
                'contact_phone' => '+45 3363 3363',
                'tracking_url_template' => 'https://www.maersk.com/tracking/{tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'DHL',
                'name' => 'DHL Global Forwarding',
                'mode' => 'MULTIMODAL',
                'contact_email' => 'cs@dhl.com',
                'contact_phone' => '+49 228 1820',
                'tracking_url_template' => 'https://www.dhl.com/global-en/home/tracking.html?tracking-id={tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'ONE',
                'name' => 'Ocean Network Express',
                'mode' => 'OCEAN',
                'contact_email' => 'support@one-line.com',
                'contact_phone' => '+65 6890 1800',
                'tracking_url_template' => 'https://ecomm.one-line.com/one-ecom/manage-shipment/cargo-tracking?ref={tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'MSC',
                'name' => 'Mediterranean Shipping Company',
                'mode' => 'OCEAN',
                'contact_email' => 'info@msc.com',
                'contact_phone' => '+41 22 703 8888',
                'tracking_url_template' => 'https://www.msc.com/track-a-shipment?number={tracking_number}',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $c) {
            Carrier::updateOrCreate(['code' => $c['code']], $c);
        }

        // 3. SEED LOCATIONS (Koordinat Nyata & Akurat)
        $locations = [
            [
                'code' => 'IDTPP',
                'name' => 'Port of Tanjung Priok',
                'city' => 'Jakarta',
                'country_code' => 'ID',
                'country_name' => 'Indonesia',
                'latitude' => -6.1023000,
                'longitude' => 106.8833000,
                'timezone' => 'Asia/Jakarta',
            ],
            [
                'code' => 'SGSIN',
                'name' => 'Port of Singapore',
                'city' => 'Singapore',
                'country_code' => 'SG',
                'country_name' => 'Singapore',
                'latitude' => 1.2644000,
                'longitude' => 103.8222000,
                'timezone' => 'Asia/Singapore',
            ],
            [
                'code' => 'NLRTM',
                'name' => 'Port of Rotterdam',
                'city' => 'Rotterdam',
                'country_code' => 'NL',
                'country_name' => 'Netherlands',
                'latitude' => 51.9547000,
                'longitude' => 4.1486000,
                'timezone' => 'Europe/Amsterdam',
            ],
            [
                'code' => 'USLAX',
                'name' => 'Port of Los Angeles',
                'city' => 'Los Angeles',
                'country_code' => 'US',
                'country_name' => 'United States',
                'latitude' => 33.7432000,
                'longitude' => -118.2673000,
                'timezone' => 'America/Los_Angeles',
            ],
            [
                'code' => 'AUSYD',
                'name' => 'Port Botany (Sydney)',
                'city' => 'Sydney',
                'country_code' => 'AU',
                'country_name' => 'Australia',
                'latitude' => -33.9734000,
                'longitude' => 151.2069000,
                'timezone' => 'Australia/Sydney',
            ],
            [
                'code' => 'DEHAM',
                'name' => 'Port of Hamburg',
                'city' => 'Hamburg',
                'country_code' => 'DE',
                'country_name' => 'Germany',
                'latitude' => 53.5323000,
                'longitude' => 9.9723000,
                'timezone' => 'Europe/Berlin',
            ],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        // 4. SEED USERS (3 Roles Wajib)
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '+62 811 0000 001',
                'company_name' => 'CargoTrace HQ Global',
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Aditya Pratama (Logistics Operator)',
                'password' => Hash::make('password123'),
                'role' => 'operator',
                'phone' => '+62 812 0000 002',
                'company_name' => 'Pacific Freight Logistics',
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'budi@globalindotech.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '+62 813 0000 003',
                'company_name' => 'PT Global Indo Tech',
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'sarah@pacifictrades.com'],
            [
                'name' => 'Sarah Jenkins',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'phone' => '+61 400 000 004',
                'company_name' => 'Pacific Trades Australasia Pty',
            ]
        );

        // 5. SEED SHIPMENTS MEWAKILI 3 SKENARIO
        $maersk = Carrier::where('code', 'MAERSK')->first();
        $dhl = Carrier::where('code', 'DHL')->first();
        $one = Carrier::where('code', 'ONE')->first();

        $locJkt = Location::where('code', 'IDTPP')->first();
        $locSin = Location::where('code', 'SGSIN')->first();
        $locRtm = Location::where('code', 'NLRTM')->first();
        $locLax = Location::where('code', 'USLAX')->first();
        $locSyd = Location::where('code', 'AUSYD')->first();

        $now = Carbon::now();

        // Shipment 1: Skenario A (SE Asia -> Europe, CUSTOMS_HOLD, DELAYED)
        $shipment1 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-0001'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $locJkt->id,
                'destination_id' => $locRtm->id,
                'scenario_id' => $scenarioA->id,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'cargo_type' => 'Industrial Precision Sensors & Electronics',
                'total_weight_kg' => 8450.00,
                'total_volume_cbm' => 28.50,
                'expected_departure' => $now->copy()->subDays(12),
                'expected_arrival' => $now->copy()->addDays(6),
                'current_eta' => $now->copy()->addDays(6)->addHours(16), // Delay 16 jam (> 12 jam threshold Skenario A)
                'actual_departure' => $now->copy()->subDays(12)->addHours(2),
                'is_delayed' => true,
                'delay_hours' => 16,
                'delay_severity' => 'MEDIUM',
                'notes' => 'Route via Strait of Malacca & Suez Canal. Customs hold flagged in transit.',
            ]
        );

        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipment1->id, 'item_description' => 'IoT Smart Flow Sensors Model X-800'],
            [
                'quantity' => 120,
                'weight_kg' => 3600.00,
                'volume_cbm' => 12.00,
                'hs_code' => '9026.20.00',
            ]
        );
        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipment1->id, 'item_description' => 'Optoelectronic Interface Controllers'],
            [
                'quantity' => 250,
                'weight_kg' => 4850.00,
                'volume_cbm' => 16.50,
                'hs_code' => '8542.31.00',
            ]
        );

        TrackingEvent::create([
            'shipment_id' => $shipment1->id,
            'event_type' => 'DEPARTURE',
            'status_applied' => Shipment::STATUS_PICKED_UP,
            'event_time' => $now->copy()->subDays(12),
            'location_name' => 'Tanjung Priok Terminal 1, Jakarta',
            'latitude' => -6.1023,
            'longitude' => 106.8833,
            'description' => 'Container sealed, customs export clearance approved and vessel loaded.',
            'source' => 'OPERATOR_MANUAL',
            'created_by_id' => $operator->id,
        ]);

        TrackingEvent::create([
            'shipment_id' => $shipment1->id,
            'event_type' => 'TRANSIT_CHECKPOINT',
            'status_applied' => Shipment::STATUS_IN_TRANSIT,
            'event_time' => $now->copy()->subDays(9),
            'location_name' => 'Port of Singapore Transshipment Hub',
            'latitude' => 1.2644,
            'longitude' => 103.8222,
            'description' => 'Transferred to mother vessel MV Maersk McKinney Moller for European leg.',
            'source' => 'CARRIER_API',
            'created_by_id' => null,
        ]);

        TrackingEvent::create([
            'shipment_id' => $shipment1->id,
            'event_type' => 'CUSTOMS_HOLD_NOTICE',
            'status_applied' => Shipment::STATUS_IN_TRANSIT,
            'event_time' => $now->copy()->subDays(1),
            'location_name' => 'Suez Maritime Transit Point',
            'latitude' => 29.9765,
            'longitude' => 32.5599,
            'description' => 'EU Import Customs flagged HS Code documentation inconsistency.',
            'source' => 'SYSTEM_RULE',
            'created_by_id' => null,
        ]);

        ShipmentException::create([
            'shipment_id' => $shipment1->id,
            'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD,
            'severity' => ShipmentException::SEVERITY_MEDIUM,
            'status' => ShipmentException::STATUS_INVESTIGATING,
            'root_cause' => 'European Union Import Control System (ICS2) request for clarified dual-use classification papers.',
            'reported_at' => $now->copy()->subDays(1),
            'created_by_id' => $operator->id,
        ]);

        // Shipment 2: Skenario B (Asia -> North America, WEATHER_DELAY, DELAYED)
        $shipment2 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-0002'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $one->id,
                'origin_id' => $locSin->id,
                'destination_id' => $locLax->id,
                'scenario_id' => $scenarioB->id,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'cargo_type' => 'Consumer Computer Hardware & Displays',
                'total_weight_kg' => 14200.00,
                'total_volume_cbm' => 54.00,
                'expected_departure' => $now->copy()->subDays(8),
                'expected_arrival' => $now->copy()->addDays(8),
                'current_eta' => $now->copy()->addDays(8)->addHours(26), // Delay 26 jam (> 18 jam threshold Skenario B)
                'actual_departure' => $now->copy()->subDays(8),
                'is_delayed' => true,
                'delay_hours' => 26,
                'delay_severity' => 'HIGH',
                'notes' => 'Trans-Pacific North Route. Severe weather redirection near Aleutian Islands.',
            ]
        );

        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipment2->id, 'item_description' => 'High-Resolution 4K Gaming Monitors'],
            [
                'quantity' => 600,
                'weight_kg' => 14200.00,
                'volume_cbm' => 54.00,
                'hs_code' => '8528.52.00',
            ]
        );

        TrackingEvent::create([
            'shipment_id' => $shipment2->id,
            'event_type' => 'DEPARTURE',
            'status_applied' => Shipment::STATUS_PICKED_UP,
            'event_time' => $now->copy()->subDays(8),
            'location_name' => 'Pasir Panjang Terminal, Singapore',
            'latitude' => 1.2644,
            'longitude' => 103.8222,
            'description' => 'Vessel departed berth. Weather forecast favorable at departure.',
            'source' => 'OPERATOR_MANUAL',
            'created_by_id' => $operator->id,
        ]);

        TrackingEvent::create([
            'shipment_id' => $shipment2->id,
            'event_type' => 'WEATHER_REROUTE',
            'status_applied' => Shipment::STATUS_IN_TRANSIT,
            'event_time' => $now->copy()->subHours(18),
            'location_name' => 'North Pacific Ocean (Coordinates: 38.5N, 165.2W)',
            'latitude' => 38.5000,
            'longitude' => -165.2000,
            'description' => 'Master vessel enacted severe storm detour following high wave advisory (Wave height > 8m).',
            'source' => 'CARRIER_API',
            'created_by_id' => null,
        ]);

        ShipmentException::create([
            'shipment_id' => $shipment2->id,
            'exception_type' => ShipmentException::TYPE_WEATHER_DELAY,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'status' => ShipmentException::STATUS_OPEN,
            'root_cause' => 'Pacific winter storm system forced speed reduction and 450 NM southward diversion.',
            'reported_at' => $now->copy()->subHours(18),
            'created_by_id' => $operator->id,
        ]);

        // Shipment 3: Skenario C (SE Asia -> Australia, DOCUMENTATION_ISSUE, RESOLVED)
        $shipment3 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-0003'],
            [
                'customer_id' => $customer2->id,
                'carrier_id' => $dhl->id,
                'origin_id' => $locJkt->id,
                'destination_id' => $locSyd->id,
                'scenario_id' => $scenarioC->id,
                'status' => Shipment::STATUS_DELIVERED,
                'cargo_type' => 'Specialty Coffee Beans & Agricultural Produce',
                'total_weight_kg' => 19500.00,
                'total_volume_cbm' => 45.00,
                'expected_departure' => $now->copy()->subDays(16),
                'expected_arrival' => $now->copy()->subDays(2),
                'current_eta' => $now->copy()->subDays(2),
                'actual_departure' => $now->copy()->subDays(16),
                'actual_arrival' => $now->copy()->subDays(2),
                'is_delayed' => false,
                'delay_hours' => 0,
                'delay_severity' => 'NONE',
                'notes' => 'Biosecurity fumigation certificates verified and released by DAFF Australia.',
            ]
        );

        ShipmentItem::updateOrCreate(
            ['shipment_id' => $shipment3->id, 'item_description' => 'Single Origin Gayo Arabica Green Beans'],
            [
                'quantity' => 320,
                'weight_kg' => 19500.00,
                'volume_cbm' => 45.00,
                'hs_code' => '0901.11.00',
            ]
        );

        TrackingEvent::create([
            'shipment_id' => $shipment3->id,
            'event_type' => 'DELIVERY_COMPLETED',
            'status_applied' => Shipment::STATUS_DELIVERED,
            'event_time' => $now->copy()->subDays(2),
            'location_name' => 'Port Botany Logistics Park, Sydney',
            'latitude' => -33.9734,
            'longitude' => 151.2069,
            'description' => 'Shipment safely delivered to customer facility. Consignee signature collected.',
            'source' => 'OPERATOR_MANUAL',
            'created_by_id' => $operator->id,
        ]);

        ShipmentException::create([
            'shipment_id' => $shipment3->id,
            'exception_type' => ShipmentException::TYPE_DOCUMENTATION_ISSUE,
            'severity' => ShipmentException::SEVERITY_LOW,
            'status' => ShipmentException::STATUS_RESOLVED,
            'root_cause' => 'Missing timber packing declaration certificate required under ISPM-15.',
            'resolution_notes' => 'Broker submitted amended fumigation certificate and received immediate DAFF clearance.',
            'reported_at' => $now->copy()->subDays(7),
            'resolved_at' => $now->copy()->subDays(5),
            'created_by_id' => $operator->id,
            'resolved_by_id' => $operator->id,
        ]);

        // Notifications
        Notification::create([
            'user_id' => $customer1->id,
            'shipment_id' => $shipment1->id,
            'title' => 'Customs Clearance Notice (CT-202611-0001)',
            'message' => 'Your shipment has encountered a customs hold in transit. Our operator is actively resolving the required documentation.',
            'type' => 'EXCEPTION_LOGGED',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer1->id,
            'shipment_id' => $shipment2->id,
            'title' => 'Weather Advisory Delay (CT-202611-0002)',
            'message' => 'Shipment delayed by 26 hours due to Pacific storm avoidance. Revised ETA is updated.',
            'type' => 'DELAY_ALERT',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $customer2->id,
            'shipment_id' => $shipment3->id,
            'title' => 'Delivery Confirmed (CT-202611-0003)',
            'message' => 'Your shipment to Sydney has been successfully delivered.',
            'type' => 'STATUS_UPDATE',
            'is_read' => true,
            'read_at' => $now->copy()->subDays(1),
        ]);

        // Audit Logs
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'SYSTEM_INIT',
            'auditable_type' => 'App\Models\ScenarioConfig',
            'auditable_id' => $scenarioA->id,
            'old_values' => null,
            'new_values' => ['scenarios_initialized' => ['SCENARIO_A', 'SCENARIO_B', 'SCENARIO_C']],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Console / DatabaseSeeder',
            'created_at' => $now->copy()->subDays(15),
        ]);
    }
}
