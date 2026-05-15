@extends('layouts.app')

@section('title', 'Customers | ECROS')

@section('content')
    <div style="display: grid; gap: 32px; position: relative;">
        
        {{-- Toast Notifications --}}
        @if(session('success'))
            <div style="background: #22c55e; color: white; padding: 12px 24px; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 12px rgba(34,197,94,0.3); display: flex; justify-content: space-between; align-items: center;">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none'" style="background: transparent; border: none; color: white; cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        @endif
        @if($errors->any())
            <div style="background: #ef4444; color: white; padding: 12px 24px; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 12px rgba(239,68,68,0.3);">
                {{ $errors->first() }}
            </div>
        @endif

        <header style="display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <span class="eyebrow">Relationship Management</span>
                <h1>Customer Directory</h1>
                <p style="color: var(--muted);">Manage your user base and view their engagement metrics.</p>
            </div>
            <div style="display: flex; gap: 12px;">
                <button class="btn btn-primary" onclick="document.getElementById('invite-modal').style.display='flex'">+ Invite Customer</button>
            </div>
        </header>

        <div class="panel" style="padding: 0; overflow: hidden;">
            <form action="{{ route('admin.customers') }}" method="GET" style="padding: 24px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center;">
                <div class="search-bar" style="width: 320px; position: relative;">
                    <svg style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--muted);" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." style="background: var(--bg-soft); border: none; border-radius: 12px; padding: 10px 16px 10px 48px; width: 100%; outline: none;">
                    <button type="submit" style="display: none;"></button>
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <span style="font-size: 0.88rem; color: var(--muted);">Sort by:</span>
                    <select name="sort" onchange="this.form.submit()" style="border: 1px solid var(--line); background: transparent; border-radius: 8px; padding: 6px 12px; font-size: 0.88rem; outline: none; cursor: pointer;">
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="most_active" {{ request('sort') === 'most_active' ? 'selected' : '' }}>Most Active</option>
                    </select>
                </div>
            </form>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--line); text-align: left;">
                            <th style="padding: 20px; font-size: 0.82rem; color: var(--muted); text-transform: uppercase;">Customer</th>
                            <th style="padding: 20px; font-size: 0.82rem; color: var(--muted); text-transform: uppercase;">Status</th>
                            <th style="padding: 20px; font-size: 0.82rem; color: var(--muted); text-transform: uppercase;">Total Trips</th>
                            <th style="padding: 20px; font-size: 0.82rem; color: var(--muted); text-transform: uppercase;">Joined Date</th>
                            <th style="padding: 20px; font-size: 0.82rem; color: var(--muted); text-transform: uppercase; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                  <tbody>
                        @forelse ($customers as $customer)
                            <tr style="border-bottom: 1px solid var(--line); transition: var(--transition);" onmouseover="this.style.background='var(--bg-soft)'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 20px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; border-radius: 12px; background: #f1f5f9; display: grid; place-items: center; font-weight: 700; color: var(--primary);">
                                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; text-decoration: {{ $customer->is_banned ? 'line-through' : 'none' }};">{{ $customer->name }}</div>
                                            <div style="font-size: 0.76rem; color: var(--muted);">{{ $customer->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 20px;">
                                    @if($customer->is_banned)
                                        <span class="badge" style="background: #fee2e2; color: #991b1b; border: none;">Banned</span>
                                    @else
                                        <span class="badge" style="background: #dcfce7; color: #166534; border: none;">Active</span>
                                    @endif
                                </td>
                                <td style="padding: 20px; font-weight: 600;">{{ $customer->bookings_count }} Trips</td>
                                <td style="padding: 20px; color: var(--muted);">{{ $customer->created_at->format('M d, Y') }}</td>
                                
                                <td style="padding: 20px; text-align: right;">
                                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                        
                                        <form action="{{ route('admin.customers.toggle-ban', $customer->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; color: {{ $customer->is_banned ? 'var(--success)' : '#d97706' }}; border: 1px solid currentColor; background: transparent;">
                                                {{ $customer->is_banned ? 'Restore' : 'Ban' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely delete {{ $customer->name }}? This will erase their account permanently.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn" style="padding: 6px 12px; font-size: 0.8rem; color: var(--danger); border: 1px solid var(--danger); background: transparent;">
                                                Delete
                                            </button>
                                        </form>
                                        
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 32px; text-align: center; color: var(--muted);">
                                    @if(request('search'))
                                        No customers found matching "{{ request('search') }}".
                                    @else
                                        No customers registered yet.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
            </div>

            @if($customers->hasPages())
                <div style="padding: 24px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.88rem; color: var(--muted);">Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }} of {{ $customers->total() }} customers</span>
                    <div style="display: flex; gap: 8px;">
                        {{ $customers->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- INVITATION MODAL --}}
    <div id="invite-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 100; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div class="panel" style="width: 100%; max-width: 480px; padding: 40px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 1.25rem; margin: 0;">Invite New Customer</h2>
                <button type="button" onclick="document.getElementById('invite-modal').style.display='none'" style="background: transparent; border: none; cursor: pointer; color: var(--muted);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            
            <form action="{{ route('admin.customers.invite') }}" method="POST" style="display: grid; gap: 24px;">
                @csrf
                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 12px; padding: 12px 16px;">
                    <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Customer Full Name</span>
                    <input type="text" name="name" required placeholder="e.g. Jane Doe" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>

                <label style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 12px; padding: 12px 16px;">
                    <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Email Address</span>
                    <input type="email" name="email" required placeholder="jane@example.com" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                </label>

                <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 16px; border-top: 1px solid var(--line);">
                    <button type="button" onclick="document.getElementById('invite-modal').style.display='none'" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Invitation</button>
                </div>
            </form>
        </div>
    </div>
@endsection