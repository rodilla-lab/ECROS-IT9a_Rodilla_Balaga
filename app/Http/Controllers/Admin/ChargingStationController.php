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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'zone' => 'required|string',
            'connector_type' => 'required|string',
            'total_ports' => 'required|integer|min:1',
            'price_per_kwh' => 'required|numeric|min:0',
            'status' => 'required|in:online,offline,busy',
        ]);

        // Automatically set available ports to equal total ports on creation
        $validated['available_ports'] = $validated['total_ports'];
        
        // Satisfy the DB requirement for distance
        $validated['distance_from_hub_km'] = 5.0; 
        
        // Optional location defaults (Tagum City)
        $validated['latitude'] = 7.4478; 
        $validated['longitude'] = 125.8080; 

        ChargingStation::create($validated);

        return redirect()->route('admin.charging-stations')
            ->with('success', 'New charging station added to the network.');
    }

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
            'status' => 'required|in:online,offline,busy',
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