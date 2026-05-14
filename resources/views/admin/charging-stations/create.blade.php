@extends('layouts.app')

@section('title', 'Add Station | ECROS')

@section('content')
<div style="max-width: 800px; margin: 0 auto; display: grid; gap: 32px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <a href="{{ route('admin.charging-stations') }}" class="btn-icon" style="background: var(--bg-soft); border: 1px solid var(--line);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <div>
            <span class="eyebrow">Infrastructure</span>
            <h2 style="margin: 0;">Add Charging Station</h2>
        </div>
    </div>

    <form action="{{ route('admin.charging-stations.store') }}" method="POST" class="panel" style="padding: 40px; display: grid; gap: 32px;">
        @csrf
        <div style="display: grid; gap: 24px;">
            <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Station Name</span>
                <input type="text" name="name" required placeholder="e.g., Tagum Central Hub" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
            </label>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Specific Location</span>
                    <input type="text" name="location" required placeholder="e.g., Ground Floor Parking" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>

                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">City / Zone</span>
                    <input type="text" name="zone" required placeholder="e.g., Magugpo South, Tagum City" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>
            </div>

           <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 24px;">
                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Connector Type</span>
                    <select name="connector_type" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                        <option value="CCS2">CCS2 (DC Fast)</option>
                        <option value="Type 2">Type 2 (AC Standard)</option>
                        <option value="CHAdeMO">CHAdeMO</option>
                    </select>
                </label>

                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Total Ports</span>
                    <input type="number" name="total_ports" min="1" required placeholder="e.g., 4" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>

                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Rate (₱/kWh)</span>
                    <input type="number" name="price_per_kwh" step="0.01" required placeholder="15.00" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>
            </div>
            <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Initial Status</span>
                <select name="status" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                    <option value="online">Online / Operational</option>
                    <option value="offline">Offline / Maintenance</option>
                </select>
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 16px;">
            <a href="{{ route('admin.charging-stations') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Deploy Station</button>
        </div>
    </form>
</div>
@endsection