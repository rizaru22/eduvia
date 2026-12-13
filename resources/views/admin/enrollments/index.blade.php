<x-admin.layout title="Pendaftaran">
    <x-admin.page-header title="Pendaftaran session" description="Lihat peserta yang terdaftar pada tiap session beserta catatan belajar yang terkait." />
    <div class="alert alert-info border-0">Halaman ini menampilkan pendaftaran yang tersimpan. Persetujuan, pembatalan, dan pendaftaran manual belum diaktifkan karena alurnya masih perlu keputusan produk.</div>
    <section class="admin-panel"><div class="admin-table-wrap">
        <table class="table admin-table js-data-table"><thead><tr><th>Peserta</th><th>Course</th><th>Session</th><th>Tanggal daftar</th><th>Catatan belajar</th></tr></thead><tbody>
        @foreach($enrollments as $enrollment)
            <tr><td><strong>{{ $enrollment->participant->name }}</strong><small class="d-block text-secondary">{{ $enrollment->participant->email }}</small></td><td>{{ $enrollment->session->course->title }}</td><td>{{ $enrollment->session->title }}</td><td>{{ $enrollment->created_at->format('d M Y') }}</td><td>{{ $enrollment->study_notes ? \Illuminate\Support\Str::limit($enrollment->study_notes, 110) : '—' }}</td></tr>
        @endforeach
        </tbody></table>
    </div></section>
</x-admin.layout>