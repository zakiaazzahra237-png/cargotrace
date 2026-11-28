<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'latestTrackingEvent', 'carrier', 'scenario'])
            ->whereIn('status', [Shipment::STATUS_PICKED_UP, Shipment::STATUS_IN_TRANSIT]);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $activeShipments = $query->get();

        return view('tracking.index', compact('activeShipments'));
    }
}
