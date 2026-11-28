<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::withCount(['originShipments', 'destinationShipments'])->latest()->paginate(10);
        return view('locations.index', compact('locations'));
    }
}
