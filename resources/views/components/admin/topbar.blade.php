@props(['title'])
<header class="admin-topbar">
    <div><p class="admin-topbar-eyebrow">EDUVIA / ADMIN</p><h1>{{ $title }}</h1></div>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn admin-logout-button" type="submit"><x-ui.icon name="logout" /> <span>Keluar</span></button>
    </form>
</header>