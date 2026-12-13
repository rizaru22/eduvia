<footer class="edu-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <span><strong>EDUVIA</strong> <span class="text-secondary">oleh AISAR Labs</span></span>
        <nav class="d-flex gap-3" aria-label="Kebijakan EDUVIA">
            <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a>
            <a href="{{ route('terms') }}">Syarat Layanan</a>
        </nav>
        <span class="text-secondary">© {{ now()->year }} EDUVIA. Semua hak dilindungi.</span>
    </div>
</footer>