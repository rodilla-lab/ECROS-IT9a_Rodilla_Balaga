<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChargingStation;
use Illuminate\Http\Request;

class ChargingStationController extends Controller
{
    public function index()
    {
        $stations = ChargingStation::all();
        $totalStations = $stations->count();
        $activeStations = $stations->where('status', 'online')->count();
        $avgRate = $stations->avg('price_per_kwh') ?? 0;

        return view('admin.charging-stations', compact('stations', 'totalStations', 'activeStations', 'avgRate'));
    }

    public function create()
    {
        return view('admin.charging-stations.create');
    }
public function store(Request $request)
    {
        // 1. Validate the inputs coming from your UI form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'zone' => 'required|string',
            'connector_type' => 'required|string',
            'total_ports' => 'required|integer|min:1',
            'price_per_kwh' => 'required|numeric|min:0',
            'status' => 'required|in:online,offline',
        ]);

        // 2. Map the ports
        $validated['available_ports'] = $validated['total_ports'];
        $validated['live_availability'] = $validated['total_ports'];

        // 3. BULLETPROOF DEFAULTS: Satisfy all remaining NOT NULL database constraints
        $validated['distance_from_hub_km'] = 5.0; // Default 5km
        $validated['power_kw'] = 50; // Default 50kW 
        $validated['operational_status'] = 'active';
        $validated['confidence_score'] = 100;
        $validated['is_partner_hub'] = false;
        $validated['latitude'] = 7.4478; // Default Tagum City latitude
        $validated['longitude'] = 125.8080; // Default Tagum City longitude

        // 4. Save to database safely
        ChargingStation::create($validated);

        return redirect()->route('admin.charging-stations')
            ->with('success', 'New charging station added to the network.');
    }

    // ==========================================
    // THIS IS THE METHOD THAT WAS MISSING!
    // ==========================================
    public function edit(ChargingStation $station)
    {
        return view('admin.charging-stations.edit', compact('station'));
    }

    public function update(Request $request, ChargingStation $station)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'zone' => 'required|string',
            'connector_type' => 'required|string',
            'total_ports' => 'required|integer|min:1',
            'price_per_kwh' => 'required|numeric|min:0',
            'status' => 'required|in:online,offline',
        ]);

        $station->update($validated);

        return redirect()->route('admin.charging-stations')
            ->with('success', "Rates, ports, and status for {$station->name} have been updated.");
    }

    public function destroy(ChargingStation $station)
    {
        $stationName = $station->name;
        $station->delete();

        return redirect()->route('admin.charging-stations')
            ->with('success', "{$stationName} has been permanently removed from the network.");
    }
}