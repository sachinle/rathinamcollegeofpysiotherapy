@extends('layouts.app')
@section('title', 'Achievements')
@section('content')
@include('partials.page-hero', ['title' => 'Achievements'])
<section class="section">
    <div class="container-site">
        <div class="section__head section__head--center" data-reveal>
            <p class="eyebrow">Our Pride</p>
            <h2 class="section__title">Achievements</h2>
            <p class="section__lead">Toppers, distinction achievers and moments of recognition from Rathinam College of Physiotherapy.</p>
        </div>
        <div class="achievements">
            @foreach (config('achievements') as $a)
                <a href="{{ asset('images/achievements/' . $a['file']) }}" data-zoom style="--ar: {{ round($a['w'] / $a['h'], 3) }}">
                    <img src="{{ asset('images/achievements/' . $a['file']) }}" width="{{ $a['w'] }}" height="{{ $a['h'] }}" alt="{{ $a['alt'] }}" loading="lazy">
                </a>
            @endforeach
        </div>
    </div>
</section>

<div class="lightbox" data-lightbox role="dialog" aria-label="Photo viewer">
    <button class="icon-button" type="button" aria-label="Close"><x-icon name="close" :size="20"/></button>
    <img alt="">
</div>
@include('partials.cta')
@endsection
