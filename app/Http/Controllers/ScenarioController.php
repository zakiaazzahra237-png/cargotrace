<?php

namespace App\Http\Controllers;

use App\Models\ScenarioConfig;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScenarioController extends Controller
{
    public function index(): View
    {
        $scenarios = ScenarioConfig::withCount([
            'shipments',
            'shipments as delayed_count' => function ($q) {
                $q->where('is_delayed', true);
            },
            'shipments as delivered_count' => function ($q) {
                $q->where('status', 'DELIVERED');
            }
        ])->get();

        return view('scenarios.index', compact('scenarios'));
    }
}
