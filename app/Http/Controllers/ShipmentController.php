<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'scenario']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Search & Filter (Required by UAS brief)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('scenario_id')) {
            $query->where('scenario_id', $request->input('scenario_id'));
        }

        if ($request->filled('delayed')) {
            $query->where('is_delayed', $request->boolean('delayed'));
        }

        $shipments = $query->latest()->paginate(10)->withQueryString();
        $scenarios = ScenarioConfig::where('is_active', true)->get();
        $carriers = Carrier::where('is_active', true)->get();

        return view('shipments.index', compact('shipments', 'scenarios', 'carriers'));
    }

    public function show(Shipment $shipment): View
    {
        // Enforce policy: Customer can only view their own shipment
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'scenario',
            'items',
            'trackingEvents.createdBy',
            'exceptions'
        ]);

        return view('shipments.show', compact('shipment'));
    }
}
