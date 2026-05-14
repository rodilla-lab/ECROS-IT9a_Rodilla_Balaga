@extends('layouts.app')

@section('title', 'Manage ' . $vehicle->name . ' | ECROS')

@section('content')
    <div style="display: grid; gap: 32px;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <a href="{{ route('admin.maintenance') }}" class="btn-icon" style="background: var(--bg-soft); border: 1px solid var(--line);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </a>
                <div>
                    <span class="eyebrow">Vehicle Profile</span>
                    <h2 style="margin: 0; font-size: 2rem;">{{ $vehicle->name }}</h2>
                    <span style="color: var(--muted); font-size: 0.95rem;">{{ $vehicle->plate_number }} &middot; {{ $vehicle->location_zone }}</span>
                </div>
            </div>
            
     <div style="display: flex; gap: 12px;">
    <form action="{{ route('admin.maintenance.toggle-status', $vehicle->id) }}" method="POST">
        @csrf
        
        @if(strtolower(trim($vehicle->status)) !== 'maintenance')
            <!-- Button when the car is broken -->
            <button type="submit" class="btn" style="background: var(--danger); color: white; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                Mark as Maintenance
            </button>
        @else
            <!-- Button when the car is in the shop and ready to deploy -->
            <button type="submit" class="btn" style="background: #22c55e; color: white; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                Return to Fleet (Resolve)
            </button>
        @endif
    </form>
</div>

<!-- Success Toast Notification -->
@if(session('success'))
    <div style="position: absolute; top: 24px; left: 50%; transform: translateX(-50%); background: #22c55e; color: white; padding: 12px 24px; border-radius: 99px; font-weight: 600; box-shadow: 0 4px 12px rgba(34,197,94,0.3); z-index: 50; animation: slideDown 0.3s ease-out;">
        {{ session('success') }}
    </div>
    <style>
        @keyframes slideDown {
            from { top: -20px; opacity: 0; }
            to { top: 24px; opacity: 1; }
        }
    </style>
@endif

<!-- Optional: Add this right below to show the success message when it reloads -->
@if(session('success'))
    <div style="position: absolute; top: 24px; left: 50%; transform: translateX(-50%); background: #22c55e; color: white; padding: 12px 24px; border-radius: 99px; font-weight: 600; box-shadow: 0 4px 12px rgba(34,197,94,0.3); z-index: 50;">
        {{ session('success') }}
    </div>
@endif
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
            <div style="display: grid; gap: 24px;">
                <div class="panel" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 32px;">
                    <div>
                        <span style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Battery Health</span>
                        <strong style="font-size: 1.8rem; color: {{ $vehicle->battery_health < 85 ? 'var(--danger)' : 'var(--text)' }};">{{ $vehicle->battery_health }}%</strong>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Odometer</span>
                        <strong style="font-size: 1.8rem;">{{ number_format($vehicle->odometer_km) }} <span style="font-size: 1rem; color: var(--muted);">km</span></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Connector Type</span>
                        <strong style="font-size: 1.8rem;">{{ $vehicle->connector_type ?? 'N/A' }}</strong>
                    </div>
                </div>

                <div class="panel" style="padding: 0;">
                    <div style="padding: 24px; border-bottom: 1px solid var(--line);">
                        <h3 style="font-size: 1.1rem; margin: 0;">Active Diagnostic Codes</h3>
                    </div>
                    <div style="padding: 24px;">
                        @if($vehicle->battery_health < 85)
                            <div style="background: #fef2f2; border: 1px solid #fca5a5; padding: 16px; border-radius: 12px; display: flex; gap: 16px;">
                                <div style="color: #ef4444; margin-top: 2px;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                                </div>
                                <div>
                                    <strong style="color: #991b1b; display: block; margin-bottom: 4px;">BATT_DEGRADATION_WARN (Code 0x4A)</strong>
                                    <p style="color: #b91c1c; font-size: 0.9rem; margin: 0;">Battery health has dropped below optimal threshold. Schedule deep diagnostic cycle.</p>
                                </div>
                            </div>
                        @else
                            <div style="text-align: center; color: var(--muted); padding: 20px;">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom: 12px; color: #22c55e;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <p style="margin: 0;">No active diagnostic codes. Vehicle systems normal.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="panel" style="height: fit-content;">
                <h3 style="font-size: 1.1rem; margin-bottom: 20px;">Service History</h3>
                <div style="display: grid; gap: 16px;">
                    <!-- Mock History Item 1 -->
                    <div style="padding-bottom: 16px; border-bottom: 1px solid var(--line);">
                        <strong style="display: block; font-size: 0.95rem;">Routine Maintenance</strong>
                        <span style="font-size: 0.8rem; color: var(--muted); display: block; margin-top: 4px;">Feb 14, 2026 &middot; Completed by Tech Team Alpha</span>
                    </div>
                    <!-- Mock History Item 2 -->
                    <div style="padding-bottom: 16px; border-bottom: 1px solid var(--line);">
                        <strong style="display: block; font-size: 0.95rem;">Software OTA Update v2.4</strong>
                        <span style="font-size: 0.8rem; color: var(--muted); display: block; margin-top: 4px;">Jan 05, 2026 &middot; System Automated</span>
                    </div>
                    <!-- Mock History Item 3 -->
                    <div>
                        <strong style="display: block; font-size: 0.95rem;">Tire Rotation</strong>
                        <span style="font-size: 0.8rem; color: var(--muted); display: block; margin-top: 4px;">Nov 22, 2025 &middot; Completed by Davao Service Center</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection