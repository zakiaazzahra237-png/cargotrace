<?php

namespace App\Http\Controllers;

use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExceptionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = ShipmentException::with(['shipment.carrier', 'shipment.scenario', 'createdBy', 'resolvedBy']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }

        if ($request->filled('type')) {
            $query->where('exception_type', $request->input('type'));
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $exceptions = $query->latest('reported_at')->paginate(10)->withQueryString();

        return view('exceptions.index', compact('exceptions'));
    }
}
