@component('mail::message')
# Halo, {{ $user->name }}

Akun Pengajar EDUVIA Anda telah disiapkan oleh administrator. Untuk mulai menggunakan EDUVIA, buat kata sandi melalui tombol berikut.

@component('mail::button', ['url' => $url])
Atur Kata Sandi
@endcomponent

Tautan ini berlaku selama {{ $expireMinutes }} menit dan hanya dapat digunakan satu kali.

Jika tombol tidak berfungsi, salin dan buka tautan berikut di browser:

{{ $url }}

Jika Anda tidak mengharapkan undangan ini, abaikan email ini. Jangan bagikan tautan tersebut kepada siapa pun karena tautan ini memberi akses untuk membuat kata sandi akun Anda.

Salam,
Tim EDUVIA
@endcomponent
