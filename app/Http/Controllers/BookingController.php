<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Services\BookingEstimator;
use App\Services\ChargingIntelligenceService;
use App\Services\TelematicsService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingEstimator $estimator,
        private readonly ChargingIntelligenceService $chargingIntelligence,
        private readonly TelematicsService $telematics,
    ) {
    }

    /**
     * Display a listing of the bookings.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $bookings = Booking::query()
            ->with(['user', 'vehicle'])
            ->when($user->isCustomer(), fn ($query) => $query->where('user_id', $user->id))
            ->latest('start_at')
            ->get();

        $summary = [
            'total'     => $bookings->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'active'    => $bookings->where('status', 'active')->count(),
            'value'     => $bookings->sum('total_cost'),
        ];

        return view('bookings.index', [
            'bookings' => $bookings,
            'summary'  => $summary,
            'viewer'   => $user,
        ]);
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create(Request $request): View
    {
        $vehicles = Vehicle::query()
            ->with('latestTelemetry')
            ->where('status', 'available')
            ->orderByDesc('battery_soc')
            ->get();

        $this->telematics->attachSummaries($vehicles);

        $selectedVehicleId = (int) ($request->session()->getOldInput('vehicle_id') ?? $request->integer('vehicle'));

        $selectedVehicle = $selectedVehicleId > 0
            ? $vehicles->firstWhere('id', $selectedVehicleId)
            : $vehicles->first();

        $previewQuote = null;
        $recommendedStations = collect();

        if ($selectedVehicle) {
            $startAt = $this->parseBookingTime(
                $request->session()->getOldInput('start_at'),
                now()->addDay(),
            );
            $endAt = $this->parseBookingTime(
                $request->session()->getOldInput('end_at'),
                now()->addDays(2),
            );
            $distance = (int) ($request->session()->getOldInput('estimated_distance_km') ?? 80);

            $previewQuote = $this->estimator->estimate($selectedVehicle, $startAt, $endAt, $distance);
            
            // Map logic: Rankings filtered for Tagum City area
            $recommendedStations = $this->chargingIntelligence->rankForVehicle($selectedVehicle);
        }

        return view('bookings.create', [
            'vehicles'            => $vehicles,
            'selectedVehicle'     => $selectedVehicle,
            'customer'            => $request->user(),
            'previewQuote'        => $previewQuote,
            'recommendedStations' => $recommendedStations,
        ]);
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id'            => 'required|exists:vehicles,id',
            'pickup_location'       => 'required|string|max:255',
            'dropoff_location'      => 'required|string|max:255',
            'start_at'              => 'required|date|after_or_equal:today',
            'end_at'                => 'required|date|after:start_at',
            'estimated_distance_km' => 'required|numeric|min:10',
            'notes'                 => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
            
            $start = Carbon::parse($validated['start_at']);
            $end = Carbon::parse($validated['end_at']);
            $days = max(1, $start->diffInDays($end));

            // EV Cost Calculations
            $base_cost     = $days * ($vehicle->daily_rate ?? 2500);
            $distance_cost = $validated['estimated_distance_km'] * 5.50; 
            $energy_cost   = ($validated['estimated_distance_km'] / 6) * 12.00; 
            $battery_wear  = $validated['estimated_distance_km'] * 1.25; 
            
            $total_cost = $base_cost + $distance_cost + $energy_cost + $battery_wear;

            // Projected SoC Logic
            $usage = $validated['estimated_distance_km'] / 3.5;
            $projected_soc = max(0, ($vehicle->battery_soc ?? 100) - $usage);

            $booking = Booking::create([
                'user_id'               => auth()->id(),
                'vehicle_id'            => $vehicle->id,
                'status'                => 'confirmed',
                'pickup_location'       => $validated['pickup_location'],
                'dropoff_location'      => $validated['dropoff_location'],
                'start_at'              => $start,
                'end_at'                => $end,
                'estimated_distance_km' => $validated['estimated_distance_km'],
                'estimated_energy_kwh'  => $validated['estimated_distance_km'] / 6,
                'projected_return_soc'  => $projected_soc,
                'base_cost'             => $base_cost,
                'distance_cost'         => $distance_cost,
                'energy_cost'           => $energy_cost,
                'battery_wear_cost'     => $battery_wear,
                'total_cost'            => $total_cost,
                'license_verified'      => auth()->user()->license_verified ?? false,
                'notes'                 => $validated['notes'],
            ]);

            // Update vehicle status
            $vehicle->update(['status' => 'reserved']);

            return redirect()->route('bookings.index')
                ->with('success', 'Booking ' . $booking->reference . ' confirmed!');
        });
    }

    /**
     * Helper to parse date strings safely.
     */
    private function parseBookingTime(mixed $value, Carbon $fallback): Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return $fallback;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return $fallback;
        }
    }

    public function calculateQuote(Request $request): \Illuminate\Http\JsonResponse
{
    $vehicle = Vehicle::findOrFail($request->vehicle_id);
    $distance = (int) $request->estimated_distance_km;
    
    // Time Calculation
    $start = Carbon::parse($request->start_at);
    $end = Carbon::parse($request->end_at);
    $days = max(1, $start->diffInDays($end));

    // Pricing Logic (Matching your store method)
    $base_cost = $days * ($vehicle->daily_rate ?? 2500);
    $distance_cost = $distance * 5.50;
    $energy_cost = ($distance / 6) * 12.00;
    $battery_wear = $distance * 1.25;
    $total_cost = $base_cost + $distance_cost + $energy_cost + $battery_wear;

    // Battery Logic
    $usage = $distance / 3.5;
    $projected_soc = round(max(0, ($vehicle->battery_soc ?? 100) - $usage));
    
    // Intelligence States
    $requires_intervention = $distance > ($vehicle->estimated_range_km ?? 0);
    $needs_charging = $projected_soc < 30 && !$requires_intervention;

    return response()->json([
        'total_price' => number_format($total_cost, 2),
        'projected_return_soc' => $projected_soc,
        'requires_intervention' => $requires_intervention,
        'needs_charging' => $needs_charging,
        'safe_range' => max(0, ($vehicle->estimated_range_km ?? 0) - 25)
    ]);
}
}