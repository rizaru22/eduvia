@php
$items = [
    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'grid', 'tone' => 'aqua'],
    ['label' => 'Pengguna', 'route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'users', 'tone' => 'blue'],
    ['label' => 'Course', 'route' => 'admin.courses.index', 'match' => 'admin.courses.*', 'icon' => 'book', 'tone' => 'mint'],
    ['label' => 'Session', 'route' => 'admin.sessions.index', 'match' => 'admin.sessions.*', 'icon' => 'calendar', 'tone' => 'amber'],
    ['label' => 'Materi', 'route' => 'admin.materials.index', 'match' => 'admin.materials.*', 'icon' => 'layers', 'tone' => 'violet'],
    ['label' => 'Pendaftaran', 'route' => 'admin.enrollments.index', 'match' => 'admin.enrollments.*', 'icon' => 'enrollment', 'tone' => 'coral'],
];
@endphp
<aside class="admin-sidebar">
    <a class="admin-sidebar-brand" href="{{ route('admin.dashboard') }}">
        <span class="edu-brand-mark" aria-hidden="true">E</span>
        <span><strong>EDUVIA</strong><small>ADMIN WORKSPACE</small></span>
    </a>
    <div class="admin-sidebar-label">MENU UTAMA</div>
    <nav class="admin-sidebar-nav" aria-label="Navigasi Admin">
        @foreach($items as $item)
            <a class="admin-nav-link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}" href="{{ route($item['route']) }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                <span class="admin-icon-tile admin-icon--{{ $item['tone'] }}"><x-ui.icon :name="$item['icon']" /></span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
    <div class="admin-sidebar-footer">
        <span class="admin-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
        <span class="admin-account-copy"><strong>{{ auth()->user()->name }}</strong><small>Admin EDUVIA</small></span>
    </div>
</aside>