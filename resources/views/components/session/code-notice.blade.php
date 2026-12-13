@if(session('session_verification_code'))
    <div class="alert alert-info d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4" role="status">
        <div><strong>Kode verifikasi untuk {{ session('session_verification_title') }}:</strong><br><span class="small">Bagikan hanya kepada peserta yang berhak. Kode ini ditampilkan sekali; terbitkan ulang jika terlupa.</span></div>
        <code class="fs-3 fw-bold text-nowrap px-3 py-2 bg-white rounded border">{{ session('session_verification_code') }}</code>
    </div>
@endif
