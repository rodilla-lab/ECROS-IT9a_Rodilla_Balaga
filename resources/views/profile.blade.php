@extends('layouts.app')

@section('title', 'My Profile | ECROS')

@section('content')
    <div style="max-width: 800px; margin: 0 auto; display: grid; gap: 32px;">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Account Settings</span>
                <h2>Personal Profile</h2>
                <p class="lead">Manage your account information and preferences.</p>
            </div>
        </div>

        <div class="panel" style="padding: 40px;">
            {{-- Added Success Message --}}
            @if(session('success'))
                <div style="background: #dcfce7; color: #166534; padding: 12px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- The Functional Form (Must include enctype for file uploads) --}}
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 24px;">
                @csrf
                @method('PATCH')

                {{-- Photo Header --}}
                <div style="display: flex; gap: 32px; align-items: flex-start; margin-bottom: 16px; padding-bottom: 40px; border-bottom: 1px solid var(--line);">
                    
                    {{-- Avatar Display Logic --}}
                    @if(auth()->user()->avatar)
                        <div style="width: 100px; height: 100px; border-radius: 32px; overflow: hidden; border: 2px solid var(--line); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                            <img id="avatarPreview" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Profile Photo" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @else
                        <div id="avatarInitials" style="width: 100px; height: 100px; background: var(--primary-soft); color: var(--primary); border-radius: 32px; display: grid; place-items: center; font-size: 2.5rem; font-weight: 800; border: 2px solid transparent;">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        {{-- Hidden image tag used only for javascript previewing --}}
                        <div id="avatarPreviewContainer" style="display: none; width: 100px; height: 100px; border-radius: 32px; overflow: hidden; border: 2px solid var(--line); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                            <img id="avatarPreview" src="" alt="Profile Photo" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @endif

                    <div style="flex: 1;">
                        <h3 style="font-size: 1.5rem; margin-bottom: 4px;">{{ auth()->user()->name }}</h3>
                        <p style="color: var(--muted); margin-bottom: 16px;">{{ auth()->user()->email }}</p>
                        <div style="display: flex; gap: 8px;">
                            <span class="badge" style="background: #f0fdf4; color: #166534; padding: 6px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700;">
                                {{ auth()->user()->license_verified ? 'Driver License Verified' : 'License Pending Verification' }}
                            </span>
                            <span class="badge" style="background: var(--bg-soft); color: var(--text); padding: 6px 12px; border-radius: 999px; font-size: 0.75rem; font-weight: 700;">
                                Customer Since {{ auth()->user()->created_at->format('M Y') }}
                            </span>
                        </div>
                    </div>
                    
                    {{-- Hidden file input triggered by the button --}}
                    <input type="file" name="avatar" id="avatarInput" style="display: none;" accept="image/png, image/jpeg, image/webp" onchange="previewImage(event)">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('avatarInput').click();">Edit Photo</button>
                    @error('avatar') <span style="color: #ef4444; font-size: 0.8rem; display: block; margin-top: 8px;">{{ $message }}</span> @enderror
                </div>

                {{-- Text Inputs --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <label class="modern-field" style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Full Name</span>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                        @error('name') <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </label>
                    <label class="modern-field" style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Email Address</span>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                        @error('email') <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span> @enderror
                    </label>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <label class="modern-field" style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Phone Number</span>
                        <input type="text" name="phone" value="{{ auth()->user()->phone }}" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none;">
                    </label>
                    <label class="modern-field" style="background: var(--bg-soft); border: 1px solid var(--line); border-radius: 16px; padding: 12px 20px;">
                        <span style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--muted); display: block; margin-bottom: 4px;">Preferred Zone</span>
                        <select name="preferred_zone" style="width: 100%; border: none; background: transparent; font-size: 1rem; font-weight: 600; color: var(--text); outline: none; appearance: none;">
                            <option value="Tagum City - Central" {{ auth()->user()->preferred_zone == 'Tagum City - Central' ? 'selected' : '' }}>Tagum City - Central</option>
                            <option value="Tagum City - North" {{ auth()->user()->preferred_zone == 'Tagum City - North' ? 'selected' : '' }}>Tagum City - North</option>
                            <option value="Tagum City - South" {{ auth()->user()->preferred_zone == 'Tagum City - South' ? 'selected' : '' }}>Tagum City - South</option>
                        </select>
                    </label>
                </div>

                {{-- Action Buttons --}}
                <div style="margin-top: 16px; display: flex; justify-content: flex-end; gap: 12px;">
                    <a href="{{ route('profile') }}" class="btn btn-secondary" style="text-decoration: none;">Discard Changes</a>
                    <button type="submit" class="btn btn-primary">Save Profile</button>
                </div>
            </form>
        </div>
<div class="panel" style="padding: 32px; background: #fee2e2; border: 1px solid #fecaca;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="color: #991b1b; font-size: 1.1rem; margin-bottom: 4px;">Danger Zone</h3>
            <p style="color: #b91c1c; font-size: 0.88rem;">Once you delete your account, there is no going back. Please be certain.</p>
        </div>
        
        {{-- The Functional Delete Form --}}
        <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Are you absolutely sure you want to permanently delete your account? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn" style="background: #ef4444; color: #fff; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 700; cursor: pointer;">
                Delete Account
            </button>
        </form>
    </div>
</div>

    {{-- Javascript to instantly preview the image before uploading --}}
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var preview = document.getElementById('avatarPreview');
                preview.src = reader.result;
                
                // If they previously had no avatar, hide initials and show the preview container
                var initials = document.getElementById('avatarInitials');
                var previewContainer = document.getElementById('avatarPreviewContainer');
                if(initials) {
                    initials.style.display = 'none';
                    previewContainer.style.display = 'block';
                }
            }
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection