<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sertifikat {{ $enrollment->session->course->title }} | EDUVIA</title>
    <style>
        :root { color-scheme: light; font-family: Arial, Helvetica, sans-serif; color: #183247; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef3f5; }
        .toolbar { display: flex; justify-content: center; gap: .75rem; padding: 1rem; }
        .toolbar a, .toolbar button { border: 0; border-radius: .45rem; padding: .7rem 1rem; text-decoration: none; font: inherit; cursor: pointer; }
        .toolbar a { color: #183247; background: #fff; }
        .toolbar button { color: #fff; background: #009f9a; }
        .certificate { width: min(1120px, calc(100% - 2rem)); min-height: 760px; margin: 0 auto 2rem; padding: 3.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: #fff; border: 12px solid #0b4961; outline: 2px solid #25a9a1; outline-offset: -23px; box-shadow: 0 1rem 3rem #19364a1c; }
        .brand { display: block; width: 190px; height: 64px; object-fit: contain; margin-bottom: .5rem; }
        .eyebrow { margin: 2.5rem 0 .65rem; color: #627987; font-size: .85rem; letter-spacing: .2em; text-transform: uppercase; }
        h1 { margin: 0; color: #12344b; font-family: Georgia, 'Times New Roman', serif; font-size: clamp(2.7rem, 6vw, 4.5rem); font-weight: 500; letter-spacing: .05em; }
        .intro { margin: 1.7rem 0 .5rem; color: #536b78; font-size: 1.1rem; }
        .recipient { margin: .5rem 0; color: #008b88; font-family: Georgia, 'Times New Roman', serif; font-size: clamp(2rem, 4vw, 3.2rem); }
        .body-copy { max-width: 760px; margin: .5rem auto; color: #536b78; font-size: 1.05rem; line-height: 1.8; }
        .course { color: #12344b; font-size: 1.7rem; font-weight: 700; }
        .session { color: #617985; }
        .meta { width: min(740px, 100%); display: flex; justify-content: space-between; gap: 2rem; margin-top: 3.5rem; color: #536b78; }
        .meta-item { min-width: 190px; border-top: 1px solid #aebdc4; padding-top: .7rem; }
        .meta-label { display: block; margin-bottom: .3rem; color: #82949d; font-size: .72rem; letter-spacing: .12em; text-transform: uppercase; }
        .meta-value { color: #183247; font-weight: 700; }
        @page { size: A4 landscape; margin: 0; }
        @media print { body { background: #fff; print-color-adjust: exact; -webkit-print-color-adjust: exact; } .toolbar { display: none; } .certificate { width: 297mm; height: 210mm; min-height: 0; margin: 0; border-width: 10px; box-shadow: none; } }
        @media (max-width: 640px) { .certificate { min-height: 660px; padding: 2rem; } .meta { flex-direction: column; gap: 1.5rem; margin-top: 2rem; } .meta-item { min-width: 0; } }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>
<body>
    <nav class="toolbar" aria-label="Aksi sertifikat">
        <a href="{{ route('participant.enrollments.show', $enrollment) }}">Kembali ke course</a>
        <button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </nav>
    <main class="certificate">
        <img class="brand" src="{{ asset('images/eduvia-logo.png') }}" alt="EDUVIA">
        <p class="eyebrow">Sertifikat Penyelesaian</p>
        <h1>SERTIFIKAT</h1>
        <p class="intro">Dengan ini menyatakan bahwa</p>
        <p class="recipient">{{ $enrollment->participant->name }}</p>
        <p class="body-copy">telah menyelesaikan pembelajaran dan dinyatakan <strong>lulus</strong> pada course</p>
        <p class="course">{{ $enrollment->session->course->title }}</p>
        <div class="meta">
            <div class="meta-item"><span class="meta-label">Tanggal diterbitkan</span><span class="meta-value">{{ $enrollment->result_updated_at?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}</span></div>
            <div class="meta-item"><span class="meta-label">Pengajar</span><span class="meta-value">{{ $enrollment->session->course->teacher->name ?? 'Pengajar EDUVIA' }}</span></div>
            <div class="meta-item"><span class="meta-label">Nomor sertifikat</span><span class="meta-value">{{ $certificateNumber }}</span></div>
        </div>
    </main>
</body>
</html>