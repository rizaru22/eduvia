@props(['href' => null, 'caption' => null, 'class' => ''])
@if($href)
    <a class="edu-brand edu-brand-lockup {{ $class }} text-decoration-none" href="{{ $href }}" aria-label="EDUVIA beranda">
        <img class="edu-brand-image" src="{{ asset('images/eduvia-logo.png') }}" alt="EDUVIA">
        @if($caption)<span class="edu-brand-caption">{{ $caption }}</span>@endif
    </a>
@else
    <span class="edu-brand-lockup {{ $class }}">
        <img class="edu-brand-image" src="{{ asset('images/eduvia-logo.png') }}" alt="EDUVIA">
        @if($caption)<span class="edu-brand-caption">{{ $caption }}</span>@endif
    </span>
@endif