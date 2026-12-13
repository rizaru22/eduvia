@props(['label' => 'Lanjutkan dengan Google', 'role' => 'participant'])

<div class="auth-provider-divider"><span>atau</span></div>
@if(config('services.google.client_id') && config('services.google.client_secret'))
    <a class="btn auth-google-button w-100" href="{{ route('auth.google.redirect', ['role' => $role]) }}">
@else
    <button class="btn auth-google-button w-100" type="button" disabled aria-describedby="google-login-unavailable">
@endif
    <svg class="auth-google-icon" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
        <path fill="#4285F4" d="M43.6 24.5c0-1.4-.1-2.8-.4-4.1H24v7.8h11a9.4 9.4 0 0 1-4.1 6.2v5.1h6.7c3.9-3.6 6-8.8 6-15Z"/>
        <path fill="#34A853" d="M24 44c5.5 0 10.1-1.8 13.5-4.8l-6.7-5.1c-1.8 1.2-4 1.9-6.8 1.9-5.2 0-9.6-3.5-11.2-8.1H5.9v5.2A20 20 0 0 0 24 44Z"/>
        <path fill="#FBBC05" d="M12.8 27.9a12 12 0 0 1 0-7.8v-5.2H5.9a20 20 0 0 0 0 18.2l6.9-5.2Z"/>
        <path fill="#EA4335" d="M24 11.9c3 0 5.7 1 7.8 3.1l5.9-5.9C34.1 5.8 29.5 4 24 4A20 20 0 0 0 5.9 14.9l6.9 5.2c1.6-4.7 6-8.2 11.2-8.2Z"/>
    </svg>
    <span>{{ $label }}</span>
@if(config('services.google.client_id') && config('services.google.client_secret'))
    </a>
@else
    </button>
    <p class="small text-secondary text-center mt-2" id="google-login-unavailable">Login Google menunggu konfigurasi OAuth.</p>
@endif
