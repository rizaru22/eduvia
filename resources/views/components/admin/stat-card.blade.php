@props(['label', 'value', 'icon', 'tone' => 'aqua'])
<article class="admin-stat-card">
    <span class="admin-stat-icon admin-stat-icon--{{ $tone }}"><x-ui.icon :name="$icon" /></span>
    <span><small>{{ $label }}</small><strong>{{ number_format($value) }}</strong></span>
</article>