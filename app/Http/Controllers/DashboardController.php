<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main operational dashboard.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Base query partitioned by tenancy / authorization
        $shipmentsQuery = Shipment::query()->with(['customer', 'carrier', 'origin', 'destination', 'scenario']);

        if ($user->isCustomer()) {
            $shipmentsQuery->where('customer_id', $user->id);
        }

        // Metrics derived directly from real database records (no fake/static numbers)
        $totalShipments = (clone $shipmentsQuery)->count();
        $inTransitCount = (clone $shipmentsQuery)->where('status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $shipmentsQuery)->where('status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $shipmentsQuery)->where('is_delayed', true)->count();

        // Exceptions query
        $exceptionsQuery = ShipmentException::query()->with('shipment');
        if ($user->isCustomer()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptionsCount = (clone $exceptionsQuery)->where('status', '!=', ShipmentException::STATUS_RESOLVED)->count();

        // Recent shipments for table
        $recentShipments = (clone $shipmentsQuery)->latest()->take(6)->get();

        // Scenario performance analysis (Required by UAS brief)
        $scenarios = ScenarioConfig::withCount([
            'shipments',
            'shipments as delayed_shipments_count' => function ($q) {
                $q->where('is_delayed', true);
            },
            'shipments as delivered_shipments_count' => function ($q) {
                $q->where('status', Shipment::STATUS_DELIVERED);
            }
        ])->get();

        // Status distribution for Chart.js
        $statusDistribution = [
            'CREATED' => (clone $shipmentsQuery)->where('status', Shipment::STATUS_CREATED)->count(),
            'BOOKED' => (clone $shipmentsQuery)->where('status', Shipment::STATUS_BOOKED)->count(),
            'PICKED_UP' => (clone $shipmentsQuery)->where('status', Shipment::STATUS_PICKED_UP)->count(),
            'IN_TRANSIT' => $inTransitCount,
            'DELIVERED' => $deliveredCount,
        ];

        return view('dashboard', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'recentShipments',
            'scenarios',
            'statusDistribution'
        ));
    }
}
