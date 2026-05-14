<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        // 1. Calculate Critical Alerts (Battery < 85 or already in maintenance)
        $criticalAlertsCount = Vehicle::where('battery_health', '<', 85)
            ->orWhere('status', 'maintenance')
            ->count();

        // 2. Calculate Expiring Soon (Service due within the next 7 days)
        $expiringSoonCount = Vehicle::whereBetween('next_service_due_at', [now(), now()->addDays(7)])
            ->count();

        // 3. Calculate Completed (Serviced within the current month & year)
        $completedThisMonthCount = Vehicle::whereMonth('last_service_at', now()->month)
            ->whereYear('last_service_at', now()->year)
            ->count();

        // 4. Fetch the actual list of vehicles for the table below
        $maintenanceVehicles = Vehicle::where('battery_health', '<', 90)
            ->orWhereIn('status', ['maintenance', 'charging'])
            ->get();

        return view('admin.maintenance', compact(
            'maintenanceVehicles', 
            'criticalAlertsCount', 
            'expiringSoonCount', 
            'completedThisMonthCount'
        ));
    }
    // 1. Logic for "Download Log" Button
    public function downloadLog()
    {
        // Fetching the same vehicles that appear on the dashboard
        $vehicles = Vehicle::where('battery_health', '<', 90)
            ->orWhereIn('status', ['maintenance', 'charging'])
            ->get();

        $csvFileName = 'maintenance-log-' . date('Y-m-d') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($vehicles) {
            $file = fopen('php://output', 'w');
            
            // Generate CSV Column Headers
            fputcsv($file, ['ID', 'Vehicle Name', 'Plate Number', 'Battery Health', 'Status']);

            // Insert Data Rows
            foreach ($vehicles as $vehicle) {
                fputcsv($file, [
                    $vehicle->id,
                    $vehicle->name,
                    $vehicle->plate_number,
                    $vehicle->battery_health . '%',
                    strtoupper($vehicle->status)
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 2. Logic for "Schedule Service" Button
   // 2. Logic to view the "Schedule Service" form
    public function schedule()
    {
        // Fetch vehicles that are NOT already in maintenance so we can schedule them
        $vehicles = Vehicle::where('status', '!=', 'maintenance')->get();
        
        return view('admin.maintenance.schedule', compact('vehicles'));
    }

    // NEW: Logic to save the scheduled service
    public function storeSchedule(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'scheduled_date' => 'required|date',
        ]);

        // 2. Find the vehicle in the database
        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        // 3. Update the vehicle to push it to the maintenance list
        $vehicle->update([
            'status' => 'maintenance', // This makes it appear on the Maintenance dashboard
            'next_service_due_at' => $request->scheduled_date,
        ]);

        // 4. Redirect back to the main dashboard with a success message
        return redirect()->route('admin.maintenance')
            ->with('success', "Service scheduled for {$vehicle->name}. It has been added to the Maintenance queue.");
    }

    // 3. Logic for "Manage" Button (Specific Vehicle)
    public function manage(Vehicle $vehicle)
    {
        // This will point to a new blade file you create at: resources/views/admin/maintenance/manage.blade.php
        return view('admin.maintenance.manage', compact('vehicle'));
    }
    // 4. Logic to Toggle Vehicle Status
 public function toggleStatus(Request $request, Vehicle $vehicle)
    {
        $currentStatus = strtolower(trim($vehicle->status));

        if ($currentStatus !== 'maintenance') {
            // ACTION 1: SEND TO MAINTENANCE
            $vehicle->update(['status' => 'maintenance']);
            
            // Stay on the manage page so the user sees the button change
            return back()->with('success', "{$vehicle->name} is now in Maintenance. Work order started.");
            
        } else {
            // ACTION 2: RETURN TO FLEET (RESOLVE ISSUE)
            $vehicle->update([
                'status' => 'available',
                'battery_health' => 100, // Simulate replacing/fixing the battery
                'last_service_at' => now(), // Log it to history
            ]);
            
            // Redirect back to the main table because the vehicle is fixed and should disappear
            return redirect()->route('admin.maintenance')
                ->with('success', "{$vehicle->name} has been serviced, logged, and returned to the active fleet.");
        }
    }
}