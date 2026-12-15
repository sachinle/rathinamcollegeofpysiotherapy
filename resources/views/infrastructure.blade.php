@extends('layouts.app')
@section('title', 'Infrastructure')
@section('content')
@include('partials.page-hero', ['title' => 'Infrastructure'])
<section class="section">
    <div class="container-site">
        <div class="section__head section__head--center" data-reveal>
            <p class="eyebrow">Infrastructure</p>
            <h2 class="section__title">Our Facilities</h2>
        </div>
        <div class="facility-grid">
            @foreach (config('rcp.facilities') as $f)
                <div class="facility" data-reveal>
                    <div class="facility__icon"><img src="{{ asset('images/' . $f[1]) }}" alt="" loading="lazy"></div>
                    <h3>{{ $f[0] }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>
@include('partials.cta')
@endsection
