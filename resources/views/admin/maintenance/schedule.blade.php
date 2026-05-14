@extends('layouts.app')

@section('title', 'Schedule Service | ECROS')

@section('content')
    <div style="max-width: 800px; margin: 0 auto; display: grid; gap: 32px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <a href="{{ route('admin.maintenance') }}" class="btn-icon" style="background: var(--bg-soft); border: 1px solid var(--line);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <div>
                <span class="eyebrow">Fleet Health</span>
                <h2 style="margin: 0;">Schedule New Service</h2>
            </div>
        </div>

        <!-- 1. Update the form action and method -->
        <form action="{{ route('admin.maintenance.store-schedule') }}" method="POST" class="panel" style="padding: 40px; display: grid; gap: 32px;">
            @csrf
            
            <div style="display: grid; gap: 24px;">
                <h3 style="font-size: 1.1rem; padding-bottom: 12px; border-bottom: 1px solid var(--line);">Service Details</h3>
                
                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Select Vehicle</span>
                    
                    <!-- 2. Loop through real database vehicles -->
                    <select name="vehicle_id" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                        <option value="">Choose a vehicle from the fleet...</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->plate_number }})</option>
                        @endforeach
                    </select>
                </label>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Service Type</span>
                        <select name="service_type" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                            <option>Routine Checkup</option>
                            <option>Battery Diagnostics</option>
                            <option>Software Update</option>
                            <option>Tire Rotation / Replacement</option>
                            <option>Collision Repair</option>
                        </select>
                    </label>

                    <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Scheduled Date</span>
                        <input type="date" name="scheduled_date" required style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                    </label>
                </div>

                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                    <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Service Notes</span>
                    <textarea name="notes" rows="4" placeholder="Describe the issue or specific requests for the service team..." style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; resize: none;"></textarea>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 16px; padding-top: 24px; border-top: 1px solid var(--line);">
                <a href="{{ route('admin.maintenance') }}" class="btn btn-secondary">Cancel</a>
                
                <!-- 3. Remove the mock JS alert and let the form submit naturally -->
                <button type="submit" class="btn btn-primary">Confirm Schedule</button>
            </div>
        </form>
    </div>
@endsection