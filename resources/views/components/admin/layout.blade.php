@props(['title' => 'Admin EDUVIA'])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Admin EDUVIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <x-admin.sidebar />
        <div class="admin-main">
            <x-admin.topbar :title="$title" />
            <main class="admin-content">
                <x-ui.flash />
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>