@extends('layouts.app')

@section('title', 'Charging Stations | ECROS')

@section('content')
    <div style="display: grid; gap: 32px;">
        
        {{-- Success Message Notification --}}
        @if(session('success'))
            <div style="background: #22c55e; color: white; padding: 12px 24px; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 12px rgba(34,197,94,0.3); display: flex; justify-content: space-between; align-items: center;">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none'" style="background: transparent; border: none; color: white; cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        @endif

        <div class="section-heading">
            <div>
                <span class="eyebrow">Infrastructure</span>
                <h2>Charging Network</h2>
                <p class="lead">Manage charging station locations, rates, and availability.</p>
            </div>
            <div style="display: flex; gap: 12px;">
                <a href="{{ route('admin.charging-stations.create') }}" class="btn btn-primary" style="text-decoration: none;">+ Add Station</a>
            </div>
        </div>

        <div class="metric-grid">
            <article class="metric-card">
                <div class="metric-card__icon" style="background: #eff6ff; color: #3b82f6;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 7h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-1"/><path d="M6 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><line x1="11" y1="7" x2="13" y2="7"/><line x1="11" y1="17" x2="13" y2="17"/><path d="m10 11 2 2 2-2"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Total Stations</span>
                    <strong>{{ $totalStations }}</strong>
                </div>
            </article>

            <article class="metric-card">
                <div class="metric-card__icon" style="background: #f0fdf4; color: #22c55e;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Active Now</span>
                    <strong>{{ $activeStations }}</strong>
                </div>
            </article>

            <article class="metric-card">
                <div class="metric-card__icon" style="background: #fff7ed; color: #f97316;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="m17 5-5-3-5 3"/><path d="m17 19-5 3-5-3"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Avg. Rate</span>
                    <strong>₱{{ number_format($avgRate, 2) }}/kWh</strong>
                </div>
            </article>
        </div>

        <div class="panel">
            <div style="padding: 24px; border-bottom: 1px solid var(--line);">
                <h3 style="font-size: 1.1rem;">Station Directory & Rates</h3>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--line); text-align: left;">
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Station Name</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Location</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Type</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Rate (₱/kWh)</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Status</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stations as $station)
                            <tr style="border-bottom: 1px solid var(--bg-soft);">
                                <td style="padding: 16px;">
                                    <strong>{{ $station->name }}</strong>
                                </td>
                                <!-- Displaying both Zone and Location for maximum clarity -->
                                <td style="padding: 16px; font-size: 0.88rem;">
                                    {{ $station->location }}
                                    <span style="display: block; font-size: 0.76rem; color: var(--muted);">{{ $station->zone }}</span>
                                </td>
                                <td style="padding: 16px; font-size: 0.88rem;">
                                    <!-- Updated to use connector_type -->
                                    <span class="badge">{{ $station->connector_type }}</span>
                                </td>
                                <td style="padding: 16px;">
                                    <!-- Updated to use price_per_kwh -->
                                    <strong>₱{{ number_format($station->price_per_kwh, 2) }}</strong>
                                </td>
                                <td style="padding: 16px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="width: 8px; height: 8px; background: {{ $station->status === 'online' ? '#22c55e' : '#ef4444' }}; border-radius: 999px;"></span>
                                        <span style="font-size: 0.88rem; font-weight: 600; text-transform: capitalize;">{{ $station->status }}</span>
                                    </div>
                                </td>
                                <td style="padding: 16px;">
                                    <a href="{{ route('admin.charging-stations.edit', $station->id) }}" class="btn btn-secondary btn-primary--compact" style="text-decoration: none;">Edit Rate</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 32px; text-align: center; color: var(--muted);">
                                    No charging stations found. Add your first station to the network.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection