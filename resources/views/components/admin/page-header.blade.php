@props(['title', 'description' => null])
<div class="admin-page-header">
    <div><h2>{{ $title }}</h2>@if($description)<p>{{ $description }}</p>@endif</div>
    @if($slot->isNotEmpty())<div class="admin-page-actions">{{ $slot }}</div>@endif
</div>