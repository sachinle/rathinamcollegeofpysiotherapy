@extends('layouts.app')
@section('title', 'Gallery')
@section('content')
@include('partials.page-hero', ['title' => 'Gallery'])
@php
    $filters = ['all' => 'All'];
    foreach ($sections as $s) { $filters[$s['cat']] = $s['title']; }
@endphp
<section class="section">
    <div class="container-site">
        <div class="tabs" role="toolbar" aria-label="Filter gallery">
            @foreach ($filters as $key => $label)
                <button type="button" data-filter="{{ $key }}" class="{{ $loop->first ? 'is-active' : '' }}">{{ $label }}</button>
            @endforeach
        </div>

        @foreach ($sections as $s)
            <div class="gallery-block" data-cat="{{ $s['cat'] }}">
                <h2 class="section__title" style="font-size:1.6rem">{{ $s['title'] }}</h2>
                <div class="gallery">
                    @foreach ($s['images'] as $img)
                        <a href="{{ asset('images/gallery/' . $img) }}" data-zoom><img src="{{ asset('images/gallery/' . $img) }}" alt="{{ $s['title'] }}" loading="lazy"></a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<div class="lightbox" data-lightbox role="dialog" aria-label="Photo viewer">
    <button class="icon-button" type="button" aria-label="Close"><x-icon name="close" :size="20"/></button>
    <img alt="">
</div>
@include('partials.cta')
@endsection
