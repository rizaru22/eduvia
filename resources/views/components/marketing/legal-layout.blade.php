@props(['title', 'description'])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }} | EDUVIA</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-white border-bottom">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <x-brand.logo :href="route('home')" caption="Platform Pembelajaran Online" />
            <a class="btn edu-button-secondary btn-sm" href="{{ route('home') }}">Kembali ke EDUVIA</a>
        </div>
    </header>
    <main class="container py-5" style="max-width: 960px">
        <header class="mb-4">
            <p class="edu-eyebrow mb-2"><span></span>EDUVIA · AISAR LABS</p>
            <h1 class="h2 fw-bold">{{ $title }}</h1>
            <p class="text-secondary mb-0">{{ $description }}</p>
        </header>
        <article class="admin-panel p-4 p-md-5">{{ $slot }}</article>
    </main>
    <x-marketing.footer />
</body>
</html>