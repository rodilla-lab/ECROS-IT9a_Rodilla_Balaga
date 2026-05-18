@extends('layouts.auth')

@section('title', 'Login | ECROS')

@section('content')
    <div class="auth-header-modern">
        <h1>Welcome Back</h1>
        <p>Please enter your details to continue.</p>
    </div>

    
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="modern-input-group">
            <div class="modern-field">
                <label>
                    <span>Email Address</span>
                    <input type="email" name="email" value="{{ old('email', 'dane@ecros.test') }}" placeholder="name@company.com" autocomplete="email" required>
                </label>
            </div>

            <div class="modern-field">
                <label>
                    <span>Password</span>
                    <input type="password" name="password" value="password" placeholder="••••••••" autocomplete="current-password" required>
                </label>
            </div>
        </div>

        <div class="auth-row" style="margin-bottom: 24px;">
            <label class="checkbox-row">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span style="font-size: 0.9rem; color: var(--muted);">Keep me signed in</span>
            </label>

            <a class="text-link" href="{{ route('password.request') }}" style="font-size: 0.9rem;">Forgot password?</a>
        </div>

        <button class="btn-modern" type="submit">Continue</button>
    </form>

  
   

    <div class="form-footer-modern">
        <span>Need a customer account?</span>
        <a href="{{ route('register') }}">Create one now</a>
    </div>

    <div style="margin-top: 48px; border-top: 1px solid #e2e8f0; padding-top: 32px;">
        <span class="eyebrow" style="margin-bottom: 16px;">Demo Access</span>
        <div class="auth-demo-grid">
            @foreach ($demoAccounts as $account)
                <article class="auth-demo-card" style="padding: 16px;" onclick="fillDemo('{{ $account['email'] }}', '{{ $account['password'] }}')">
                    <div class="auth-demo-card__header" style="margin-bottom: 4px;">
                        <span style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--primary);">{{ $account['label'] }}</span>
                    </div>
                    <strong style="font-size: 0.9rem; display: block; overflow: hidden; text-overflow: ellipsis;">{{ $account['email'] }}</strong>
                </article>
            @endforeach
        </div>
    </div>

    <script>
        function fillDemo(email, password) {
            document.querySelector('input[name="email"]').value = email;
            document.querySelector('input[name="password"]').value = password;
            
            // Pulse the button for visual feedback
            const button = document.querySelector('.btn-modern');
            button.classList.add('pulse-once');
            setTimeout(() => button.classList.remove('pulse-once'), 500);
        }
    </script>
@endsection
