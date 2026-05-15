@extends('layouts.auth')

@section('title', 'Register | ECROS')

@section('content')
    <style>
        /* Modern Card Wrapper */
        .auth-card {
            background: #ffffff;
            padding: 48px;
            border-radius: 24px;
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.05);
            border: 1px solid var(--line);
            max-width: 540px;
            margin: 0 auto;
        }
        
        /* Clean Typography for Labels */
        .modern-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }
        
        /* Rounded, Smooth Input Fields */
        .modern-input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--bg-soft);
            color: var(--text);
            font-size: 1rem;
            transition: all 0.2s ease;
            outline: none;
            box-sizing: border-box;
        }
        
        /* Focus State Glow */
        .modern-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
            background: #ffffff;
        }
        
        .form-row {
            margin-bottom: 24px;
        }
        
        /* Red validation text */
        .error-text {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 6px;
            display: block;
            font-weight: 500;
        }
    </style>

    <div class="auth-stack auth-card">
        <div style="text-align: center; margin-bottom: 32px;">
            <span class="eyebrow" style="color: var(--primary); font-weight: 700; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">Create account</span>
            <h2 style="margin: 8px 0; font-size: 1.75rem;">Join ECROS</h2>
            <p class="lead" style="color: var(--muted); font-size: 0.95rem; line-height: 1.5; margin: 0;">
                Create a customer login to save your preferred pickup zone, track bookings, and reserve EVs securely.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="form-grid">
            @csrf

            <div class="form-row">
                <label class="modern-label" for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required class="modern-input" placeholder="e.g. Jane Doe">
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <label class="modern-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="modern-input" placeholder="jane@example.com">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                <div>
                    <label class="modern-label" for="phone">Phone Number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel" required class="modern-input" placeholder="+63 900 000 0000">
                    @error('phone') <span class="error-text">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="modern-label" for="preferred_zone">Preferred Zone</label>
                    <input id="preferred_zone" type="text" name="preferred_zone" value="{{ old('preferred_zone') }}" class="modern-input" placeholder="e.g. North Hub">
                    @error('preferred_zone') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <label class="modern-label" for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required class="modern-input" placeholder="••••••••">
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <label class="modern-label" for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required class="modern-input" placeholder="••••••••">
            </div>

            <div class="form-grid__full" style="margin-top: 32px;">
                <button class="btn btn-primary" type="submit" style="width: 100%; padding: 14px; border-radius: 12px; font-weight: 600; font-size: 1rem; cursor: pointer;">
                    Create Customer Account
                </button>
            </div>
        </form>

        <div class="auth-switch" style="text-align: center; margin-top: 24px; font-size: 0.9rem; color: var(--muted);">
            <span>Already have an account?</span>
            <a class="text-link" href="{{ route('login') }}" style="color: var(--primary); font-weight: 600; text-decoration: none; margin-left: 4px;">Log in instead</a>
        </div>
    </div>
@endsection