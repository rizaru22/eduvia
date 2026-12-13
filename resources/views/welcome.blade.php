@extends('layouts.app')

@section('title', 'EDUVIA | Platform Pembelajaran Online')

@section('content')
<x-marketing.header />
<main>
    <x-marketing.hero />
    <x-marketing.learning-steps />
    <x-marketing.course-catalog :courses="$courses" />
    <x-marketing.about />
</main>
<x-marketing.footer />
@endsection
