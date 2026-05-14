@extends('layouts.app')

@section('title', 'Admin Dashboard | ECROS')

@section('content')
    <div style="display: grid; gap: 32px;">
        {{-- Header Stats Row - Hooked up to your Controller's $stats --}}
        <div class="metric-grid">
            <article class="metric-card">
                <div class="metric-card__icon" style="background: #eff6ff; color: #3b82f6;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Active Rentals</span>
                    <strong>{{ $stats['activeRentals'] }}</strong>
                    <div class="metric-card__trend trend--up">Live Count</div>
                </div>
            </article>

            <article class="metric-card">
                <div class="metric-card__icon" style="background: #f0fdf4; color: #22c55e;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Avg Fleet Health</span>
                    <strong>{{ $stats['avgHealth'] }}%</strong>
                    <div class="metric-card__trend {{ $stats['avgHealth'] < 85 ? 'trend--down' : 'trend--up' }}">System Average</div>
                </div>
            </article>

            <article class="metric-card">
                <div class="metric-card__icon" style="background: #f3e8ff; color: #a855f7;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 7h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-1"/><path d="M6 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><line x1="11" y1="7" x2="13" y2="7"/><line x1="11" y1="17" x2="13" y2="17"/><path d="m10 11 2 2 2-2"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Grid Ready (Scheduled)</span>
                    <strong>{{ $stats['gridReady'] }}</strong>
                    <div class="metric-card__trend">In Charging Queue</div>
                </div>
            </article>

            <article class="metric-card">
                <div class="metric-card__icon" style="background: #fff7ed; color: #f97316;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="metric-card__body">
                    <span>Total Revenue</span>
                    <strong>₱{{ number_format($stats['revenue'], 2) }}</strong>
                    <div class="metric-card__trend trend--up">All Time</div>
                </div>
            </article>
        </div>

        {{-- Main Dashboard Grid --}}
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px;">
            {{-- Fleet Map (Tagum City Centered) --}}
            <div class="panel" style="padding: 0; overflow: hidden;">
                <div style="padding: 24px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center;">
                    <h2 style="font-size: 1.25rem;">Live Fleet Map</h2>
                    <div style="display: flex; gap: 8px;">
                        <button id="btn-sat" class="badge" style="background: var(--bg-soft); border: none; cursor: pointer; transition: 0.2s;">Satellite</button>
                        <button id="btn-street" class="badge" style="background: var(--primary-soft); color: var(--primary); border: none; cursor: pointer; transition: 0.2s;">Street</button>
                    </div>
                </div>
                <div id="dashboard-map" style="height: 500px; background: #f1f5f9; position: relative; z-index: 1;"></div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const map = L.map('dashboard-map', {
                            center: [7.4478, 125.8080], // Tagum City center
                            zoom: 14,
                            zoomControl: false
                        });

                        const streetLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                            maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'], attribution: '&copy; Google Maps'
                        });
                        const satLayer = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
                            maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'], attribution: '&copy; Google Maps'
                        });

                        streetLayer.addTo(map);

                        document.getElementById('btn-sat').addEventListener('click', (e) => {
                            map.removeLayer(streetLayer); satLayer.addTo(map);
                            e.target.style.background = 'var(--primary-soft)'; e.target.style.color = 'var(--primary)';
                            document.getElementById('btn-street').style.background = 'var(--bg-soft)'; document.getElementById('btn-street').style.color = 'var(--text)';
                        });

                        document.getElementById('btn-street').addEventListener('click', (e) => {
                            map.removeLayer(satLayer); streetLayer.addTo(map);
                            e.target.style.background = 'var(--primary-soft)'; e.target.style.color = 'var(--primary)';
                            document.getElementById('btn-sat').style.background = 'var(--bg-soft)'; document.getElementById('btn-sat').style.color = 'var(--text)';
                        });

                        const vehicles = @json($vehicles);
                        
                        vehicles.forEach(vehicle => {
                            // Uses actual GPS if available, else scatters in Tagum
                            const lat = vehicle.gps_latitude || (7.4478 + (Math.random() - 0.5) * 0.04);
                            const lng = vehicle.gps_longitude || (125.8080 + (Math.random() - 0.5) * 0.04);

                            let markerColor = '#64748b'; // default grey
                            if(vehicle.status === 'available') markerColor = '#22c55e';
                            if(vehicle.status === 'charging') markerColor = '#3b82f6';
                            if(vehicle.status === 'maintenance') markerColor = '#ef4444';
                            if(vehicle.status === 'active' || vehicle.status === 'reserved') markerColor = '#f97316';

                            const markerHtml = `
                                <div style="background: ${markerColor}; width: 32px; height: 32px; border-radius: 999px; border: 3px solid #fff; box-shadow: var(--shadow-lg); display: grid; place-items: center; color: #fff;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>
                                </div>
                            `;

                            L.marker([lat, lng], {icon: L.divIcon({html: markerHtml, className: 'custom-div-icon', iconSize: [32, 32], iconAnchor: [16, 16]})})
                                .addTo(map)
                                .bindPopup(`<strong>${vehicle.name}</strong><br>Status: ${vehicle.status.toUpperCase()}<br>SOC: ${vehicle.battery_soc}%`);
                        });

                        // Tagum Charging Stations
                        const stations = [
                            { name: 'Robinsons Place Tagum', lat: 7.4385, lng: 125.8021, rate: 18 },
                            { name: 'Gaisano Mall of Tagum', lat: 7.4449, lng: 125.8038, rate: 20 },
                            { name: 'Energy Park', lat: 7.4523, lng: 125.8182, rate: 12 }
                        ];

                        stations.forEach(station => {
                            L.marker([station.lat, station.lng], {icon: L.divIcon({
                                html: `<div style="background: #0f172a; width: 28px; height: 28px; border-radius: 8px; border: 2px solid #fff; box-shadow: var(--shadow-md); display: grid; place-items: center; color: #fff;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2.5"><path d="M15 7h1a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-1"/><path d="M6 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><line x1="11" y1="7" x2="13" y2="7"/><line x1="11" y1="17" x2="13" y2="17"/><path d="m10 11 2 2 2-2"/></svg></div>`,
                                className: 'custom-div-icon', iconSize: [28, 28], iconAnchor: [14, 14]
                            })}).addTo(map).bindPopup(`<strong>${station.name} Station</strong><br>₱${station.rate}/kWh`);
                        });

                        L.control.zoom({ position: 'bottomright' }).addTo(map);
                    });
                </script>
            </div>

            {{-- Activity / Alerts (Dynamic from your Telematics Service) --}}
            <div style="display: grid; gap: 32px; align-content: start;">
                <div class="panel">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                        <h2 style="font-size: 1.1rem;">Operational Alerts</h2>
                        <span class="badge {{ $alerts->count() > 0 ? 'badge--danger' : 'badge--primary' }}">{{ $alerts->count() }}</span>
                    </div>
                    
                    <div style="display: grid; gap: 16px;">
                        @forelse ($alerts as $alert)
                            @php
                                // Map your custom controller alert levels to UI colors
                                $colorMap = [
                                    'Critical' => ['bg' => '#fee2e2', 'text' => '#ef4444', 'icon' => 'alert-triangle'],
                                    'Watch' => ['bg' => '#fff7ed', 'text' => '#f97316', 'icon' => 'clock'],
                                    'Queue' => ['bg' => '#f3e8ff', 'text' => '#a855f7', 'icon' => 'users'],
                                    'Stale' => ['bg' => '#f1f5f9', 'text' => '#64748b', 'icon' => 'wifi-off'],
                                    'Security' => ['bg' => '#fef2f2', 'text' => '#dc2626', 'icon' => 'shield-alert'],
                                ];
                                $style = $colorMap[$alert['level']] ?? ['bg' => '#eff6ff', 'text' => '#3b82f6', 'icon' => 'info'];
                            @endphp
                            
                            <article style="display: flex; gap: 16px; padding: 16px; background: var(--bg-soft); border-radius: 16px;">
                                <div style="width: 40px; height: 40px; background: {{ $style['bg'] }}; color: {{ $style['text'] }}; border-radius: 12px; display: grid; place-items: center; flex-shrink: 0;">
                                    @if($style['icon'] === 'alert-triangle')
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                                    @elseif($style['icon'] === 'clock')
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    @else
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <strong style="display: block; font-size: 0.94rem; margin-bottom: 4px;">{{ $alert['title'] }}</strong>
                                    <p style="font-size: 0.82rem; color: var(--muted); margin-bottom: 8px;">{{ $alert['copy'] }}</p>
                                    @if(in_array($alert['level'], ['Critical', 'Watch']))
                                        <a href="{{ route('admin.maintenance') }}" class="text-link" style="font-size: 0.76rem;">Manage &rarr;</a>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div style="text-align: center; padding: 20px; color: var(--muted);">
                                No critical alerts at this time.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="panel" style="background: #0f172a; color: #fff; border: none;">
                    <h2 style="font-size: 1.1rem; margin-bottom: 16px;">Analytics Health</h2>
                    <div style="display: grid; gap: 16px;">
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 8px;">
                                <span style="opacity: 0.7;">Downtime Rate</span>
                                <strong style="color: {{ $analytics['downtime_rate'] > 15 ? '#ef4444' : '#22c55e' }};">{{ $analytics['downtime_rate'] }}%</strong>
                            </div>
                            <div style="height: 6px; background: rgba(255,255,255,0.1); border-radius: 999px;">
                                <div style="width: {{ min($analytics['downtime_rate'], 100) }}%; height: 100%; background: {{ $analytics['downtime_rate'] > 15 ? '#ef4444' : '#22c55e' }}; border-radius: inherit;"></div>
                            </div>
                        </div>
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 8px;">
                                <span style="opacity: 0.7;">Stale Data (Connectivity loss)</span>
                                <strong style="color: {{ $analytics['stale_data_rate'] > 5 ? '#f97316' : '#3b82f6' }};">{{ $analytics['stale_data_rate'] }}%</strong>
                            </div>
                            <div style="height: 6px; background: rgba(255,255,255,0.1); border-radius: 999px;">
                                <div style="width: {{ min($analytics['stale_data_rate'], 100) }}%; height: 100%; background: {{ $analytics['stale_data_rate'] > 5 ? '#f97316' : '#3b82f6' }}; border-radius: inherit;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Fleet Overview --}}
        <div class="panel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 1.25rem;">Live Fleet Status</h2>
                <a href="{{ route('fleet.index') }}" class="text-link">Full Inventory &rarr;</a>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--line); text-align: left;">
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Vehicle</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Status</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Charge (SOC)</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Location</th>
                            <th style="padding: 16px; color: var(--muted); font-size: 0.82rem; text-transform: uppercase;">Health</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vehicles->take(6) as $vehicle)
                            <tr style="border-bottom: 1px solid var(--bg-soft);">
                                <td style="padding: 16px;">
                                    <strong>{{ $vehicle->name }}</strong>
                                    <span style="display: block; font-size: 0.76rem; color: var(--muted);">{{ $vehicle->brand }} {{ $vehicle->model }}</span>
                                </td>
                                <td style="padding: 16px;">
                                    <span class="status-pill {{ 'status-'.$vehicle->status }}">{{ ucfirst($vehicle->status) }}</span>
                                </td>
                                <td style="padding: 16px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <strong>{{ $vehicle->battery_soc }}%</strong>
                                        <div style="width: 48px; height: 6px; background: var(--bg-soft); border-radius: 999px;">
                                            <div style="width: {{ $vehicle->battery_soc }}%; height: 100%; background: {{ $vehicle->battery_soc < 20 ? '#ef4444' : '#22c55e' }}; border-radius: inherit;"></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 16px; font-size: 0.88rem;">{{ $vehicle->location_zone }}</td>
                                <td style="padding: 16px;">
                                    <span class="badge" style="background: {{ $vehicle->battery_health < 85 ? '#fee2e2' : '#f0fdf4' }}; color: {{ $vehicle->battery_health < 85 ? '#991b1b' : '#166534' }};">
                                        {{ $vehicle->battery_health }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection