@extends('layouts.app')

@section('title', 'Edit Station | ECROS')

@section('content')
<div style="max-width: 800px; margin: 0 auto; display: grid; gap: 32px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <a href="{{ route('admin.charging-stations') }}" class="btn-icon" style="background: var(--bg-soft); border: 1px solid var(--line);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <div>
            <span class="eyebrow">Infrastructure</span>
            <h2 style="margin: 0;">Edit {{ $station->name }}</h2>
        </div>
    </div>

    <!-- The outer panel wrapper (Not a form!) -->
    <div class="panel" style="padding: 40px; display: grid; gap: 32px;">
        
        <!-- 1. THE UPDATE FORM (Isolated) -->
        <form id="update-form" action="{{ route('admin.charging-stations.update', $station->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="display: grid; gap: 24px;">
                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Station Name</span>
                    <input type="text" name="name" value="{{ $station->name }}" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Specific Location</span>
                        <input type="text" name="location" value="{{ $station->location }}" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                    </label>

                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">City / Zone</span>
                        <input type="text" name="zone" value="{{ $station->zone }}" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                    </label>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px;">
                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Connector Type</span>
                        <select name="connector_type" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                            <option value="CCS2" {{ $station->connector_type == 'CCS2' ? 'selected' : '' }}>CCS2 (DC Fast)</option>
                            <option value="Type 2" {{ $station->connector_type == 'Type 2' ? 'selected' : '' }}>Type 2 (AC Standard)</option>
                            <option value="CHAdeMO" {{ $station->connector_type == 'CHAdeMO' ? 'selected' : '' }}>CHAdeMO</option>
                        </select>
                    </label>

                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Total Ports</span>
                        <input type="number" name="total_ports" min="1" value="{{ $station->total_ports }}" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                    </label>

                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Current Rate (₱/kWh)</span>
                        <input type="number" name="price_per_kwh" step="0.01" value="{{ $station->price_per_kwh }}" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                    </label>
                </div>

                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Operational Status</span>
                    <select name="status" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                        <option value="online" {{ $station->status == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ $station->status == 'offline' ? 'selected' : '' }}>Offline / Maintenance</option>
                    </select>
                </label>
            </div>
        </form> <!-- CLOSING THE UPDATE FORM HERE -->

        <!-- 2. THE ACTION BUTTONS & DELETE FORM -->
        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--line); padding-top: 24px;">
            
            <!-- DELETE FORM (Completely separate) -->
            <form id="delete-form" action="{{ route('admin.charging-stations.destroy', $station->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <!-- Triggers the delete-form explicitly by its ID -->
                <button type="button" onclick="if(confirm('Are you sure you want to permanently delete this charging station?')) { document.getElementById('delete-form').submit(); }" class="btn" style="background: transparent; color: var(--danger); border: 1px solid var(--danger); cursor: pointer;">Delete Station</button>
            </form>

            <div style="display: flex; gap: 16px;">
                <a href="{{ route('admin.charging-stations') }}" class="btn btn-secondary">Cancel</a>
                <!-- Triggers the update-form explicitly by its ID -->
                <button type="button" onclick="document.getElementById('update-form').submit();" class="btn btn-primary">Update Station</button>
            </div>
        </div>

    </div>
</div>
@endsection