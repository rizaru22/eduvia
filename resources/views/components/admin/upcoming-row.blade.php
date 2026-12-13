@props(['title', 'subtitle', 'meta', 'tone' => 'amber'])
<div class="admin-upcoming-row">
    <span class="admin-stat-icon admin-stat-icon--{{ $tone }}"><x-ui.icon name="calendar" /></span>
    <span><strong>{{ $title }}</strong><small>{{ $subtitle }}</small><small>{{ $meta }}</small></span>
</div>