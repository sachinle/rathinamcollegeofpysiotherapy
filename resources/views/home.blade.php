@extends('layouts.app')
@section('title', 'Best Physiotherapy College in Coimbatore')

@section('content')
@php
    $slides = [
        ['img' => 'campus-1280.jpeg', 'eyebrow' => 'Rathinam Group of Institutions · Coimbatore', 'title' => 'Welcome To RCP', 'text' => 'RCP is a symbol of excellence dedicated to inculcating education with unique standards that prepares competent Physiotherapists for global demands.', 'cta' => ['Apply Now', null], 'sub' => ['Our Vision', '#vision']],
        ['img' => 'cel_visit-1.338a44586c99a583e091.webp', 'eyebrow' => 'Our Vision', 'title' => 'Quality physiotherapy education', 'text' => 'To inculcate quality physiotherapy education and produce competent Physiotherapists to meet out the International standards.', 'cta' => ['Our Mission', '#vision'], 'sub' => ['Who We Are', '#who']],
        ['img' => 'Cli_Visit-3.c131e88854890ba6718e.webp', 'eyebrow' => 'Our Mission', 'title' => 'A conducive environment to learn', 'text' => 'To impart quality education by providing a conducive learning environment to enrich students’ knowledge and skills to explore their talents in the field of Physiotherapy.', 'cta' => ['Clinical Training', '#clinical'], 'sub' => ['Campus Life', '#campus']],
        ['img' => 'cel_visit-3.bf499b40bcacf713ae89.webp', 'eyebrow' => 'Our Motto', 'title' => 'Shaping Youth into Professionals.', 'text' => 'Bachelor of Physiotherapy (B.P.T) — four years of learning and a six-month clinical internship.', 'cta' => ['View Admission', route('admission')], 'sub' => ['Facilities', route('infrastructure')]],
    ];
    $pillars = [
        ['Experienced Staff', 'external-teacher-elearning-and-education-justicon-lineal-justicon.png'],
        ['Hi-tech Labs', 'external-laboratory-ecology-tulpahn-detailed-outline-tulpahn.png'],
        ['Smart Classes', 'external-Projector-cenima-flatart-icons-outline-flatarticons.png'],
        ['Workshops', 'external-training-training-and-coaching-wanicon-lineal-wanicon.png'],
    ];
    $campus = ['cel_visit-1.338a44586c99a583e091.webp','cel_visit-2.e926d92dbef83713fa2e.webp','cel_visit-3.bf499b40bcacf713ae89.webp','cel_visit-4.a02329ed7fedad769305.webp'];
    $clinical = ['Cli_Visit-1.fa17d500a11064305ef5.webp','Cli_Visit-2.2af9e4bd6b4d74f03781.webp','Cli_Visit-3.c131e88854890ba6718e.webp','Cli_Visit-4.77e847da07f4e811eb64.webp','Cli_Visit-5.ee0fdc0f00640eb49a3a.webp','Cli_Visit-6.6b1e3a97e51fbc563627.webp','Cli_Visit-7.8a424b60d900a0e76dce.webp'];
    $events = [
        ['Teacher\'s Day Celebration', 'gallery_img-6.26b22d33e794636c012e.webp'],
        ['Anugraha Freshmen Induction', 'anugraha-4.c3bfb257365c9507ff15.webp'],
        ['Physio Arise Inter College Meet', 'img_03-7.fb0d6caee3ca297b9d45-1024x768.webp'],
        ['Sports', 'sport-1.a2f96ac3a7f1fff09715-1024x1024.webp'],
    ];
@endphp

{{-- 1. Hero slider --}}
<section class="hero" aria-label="Highlights" aria-roledescription="carousel" data-hero>
    <div class="hero__stage">
        @foreach ($slides as $i => $s)
            <article class="hero-panel {{ $i === 0 ? 'is-active' : '' }}" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($slides) }}" data-hero-slide>
                <div class="hero-panel__bg"><img src="{{ asset('images/' . $s['img']) }}" alt="" @if($i) loading="lazy" @endif></div>
                <div class="hero-panel__content">
                    <p class="eyebrow eyebrow--light">{{ $s['eyebrow'] }}</p>
                    @if ($i === 0)<h1 class="hero-panel__title">{{ $s['title'] }}</h1>@else<p class="hero-panel__title">{{ $s['title'] }}</p>@endif
                    <p class="hero-panel__text">{{ $s['text'] }}</p>
                    <div class="hero-panel__actions">
                        @if ($i === 0)
                            <a class="button button--primary" href="{{ config('rcp.admissions') }}">Apply Now <x-icon name="arrow" :size="18"/></a>
                        @else
                            <a class="button button--primary" href="{{ $s['cta'][1] }}">{{ $s['cta'][0] }} <x-icon name="arrow" :size="18"/></a>
                        @endif
                        <a class="hero-panel__video" href="{{ $s['sub'][1] }}"><span class="hero-panel__play"><x-icon name="play" :size="14"/></span>{{ $s['sub'][0] }}</a>
                        <a class="hero-panel__video" href="{{ config('rcp.brochure') }}"><span class="icon-badge"><x-icon name="file" :size="16"/></span>Brochure</a>
                    </div>
                </div>
            </article>
        @endforeach
        <div class="hero__controls">
            <span class="hero__count"><b data-hero-current>01</b> <span>/ {{ str_pad(count($slides), 2, '0', STR_PAD_LEFT) }}</span></span>
            <div class="hero__dots">
                @foreach ($slides as $i => $s)<button class="hero__dot {{ $i === 0 ? 'is-active' : '' }}" type="button" aria-label="Go to slide {{ $i + 1 }}"></button>@endforeach
            </div>
            <div class="hero__arrows">
                <button class="icon-button" type="button" aria-label="Previous slide" data-hero-prev><x-icon name="left" :size="20"/></button>
                <button class="icon-button" type="button" aria-label="Pause slideshow" data-hero-toggle>
                    <span data-hero-pause-icon aria-hidden="true">&#10074;&#10074;</span>
                    <span data-hero-play-icon hidden><x-icon name="play" :size="18"/></span>
                </button>
                <button class="icon-button" type="button" aria-label="Next slide" data-hero-next><x-icon name="right" :size="20"/></button>
            </div>
        </div>
    </div>
</section>

{{-- 2. At a glance --}}
<div class="container-site">
    <div class="stats" data-reveal>
        <div class="stat"><p class="stat__value">2021</p><p class="stat__label">Year established</p></div>
        <div class="stat"><p class="stat__value">4 Years</p><p class="stat__label">Bachelor of Physiotherapy</p></div>
        <div class="stat"><p class="stat__value">6 Months</p><p class="stat__label">Clinical internship</p></div>
        <div class="stat"><p class="stat__value">70 Acres</p><p class="stat__label">Rathinam Group campus</p></div>
        <div class="stat"><p class="stat__value">40+ Years</p><p class="stat__label">Of Rathinam Group</p></div>
    </div>
</div>

{{-- 3. Who we are + programme --}}
<section class="section" id="who">
    <div class="container-site">
        <div class="split" data-reveal>
            <div>
                <p class="eyebrow">Who We Are ?</p>
                <h2 class="section__title">The new blossom of Rathinam Group of Institutions</h2>
                <p class="section__lead">It was started as the new blossom of Rathinam Group of Institutions with the focus to produce skilled and dedicated Physiotherapy Professionals.</p>
                <p>Rathinam College of Physiotherapy was established in the year 2021 and it offers an intense and high-quality Bachelor of Physiotherapy (BPT) course that combines creative and experimental learning. The College of Physiotherapy is committed to strive to be one of the best Physiotherapy colleges in Coimbatore with educational excellence.</p>
                <a class="button button--primary" href="{{ route('academics') }}#about-rcp">About RCP <x-icon name="arrow" :size="18"/></a>
            </div>
            <figure class="media-frame" style="margin:0"><img src="{{ asset('images/campus.jpeg') }}" alt="Rathinam College of Physiotherapy campus" loading="lazy"></figure>
        </div>
    </div>
</section>

<section class="section section--tint" id="programme">
    <div class="container-site">
        <div class="section__head" data-reveal>
            <p class="eyebrow">Our Programme</p>
            <h2 class="section__title">Bachelor of Physiotherapy (B.P.T)</h2>
        </div>
        <article class="programme" data-reveal>
            <div class="programme__media"><img src="{{ asset('images/anatomy-classroom.jpg') }}" alt="Physiotherapy students studying a skeleton model in class" loading="lazy"></div>
            <div class="programme__body">
                <p>The Bachelor degree in Physiotherapy (B.P.T) is a four years full time academic programme with non-semester pattern of examination. After the 4th year, students undergo a clinical internship for a period of 6 months in various departments.</p>
                <div class="chips">
                    <span class="chip"><x-icon name="clock" :size="14"/> 4 years full time</span>
                    <span class="chip"><x-icon name="building" :size="14"/> 6 months internship</span>
                    <span class="chip"><x-icon name="cap" :size="14"/> Non-semester pattern</span>
                </div>
                <div style="display:flex;gap:.8rem;flex-wrap:wrap">
                    <a class="button button--primary" href="{{ route('admission') }}">Eligibility &amp; Admission</a>
                    <a class="button button--outline" href="{{ config('rcp.admissions') }}">Apply Now</a>
                </div>
            </div>
        </article>
    </div>
</section>

{{-- 4. Vision / Mission / Motto --}}
<section class="section section--panel" id="vision">
    <div class="panel">
        <div class="container-site">
            <div class="section__head section__head--center" data-reveal>
                <p class="eyebrow eyebrow--light">Vision · Mission · Motto</p>
                <h2 class="section__title">What drives RCP</h2>
            </div>
            <div class="vmm" data-reveal>
                <div class="vmm__card"><img src="{{ asset('images/vision.webp') }}" alt="" loading="lazy"><h3>Our Vision</h3><p>To inculcate quality physiotherapy education and produce competent Physiotherapists to meet out the International standards.</p></div>
                <div class="vmm__card"><img src="{{ asset('images/mission.webp') }}" alt="" loading="lazy"><h3>Our Mission</h3><p>To impart quality education by providing a conducive learning environment to enrich students’ knowledge and skills to explore their talents in the field of Physiotherapy.</p></div>
                <div class="vmm__card"><img src="{{ asset('images/motto.webp') }}" alt="" loading="lazy"><h3>Motto</h3><p>Shaping Youth into Professionals.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- 5. The RCP way --}}
<section class="section">
    <div class="container-site">
        <div class="section__head section__head--center" data-reveal>
            <p class="eyebrow">Why RCP</p>
            <h2 class="section__title">Learning built around you</h2>
        </div>
        <div class="pillars">
            @foreach ($pillars as $n => $p)
                <article class="pillar" data-reveal>
                    <span class="pillar__num">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="pillar__icon"><img src="{{ asset('images/' . $p[1]) }}" alt="" loading="lazy"></span>
                    <h3>{{ $p[0] }}</h3>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. Campus life --}}
<section class="section section--warm" id="campus">
    <div class="container-site">
        <div class="section__head" data-reveal>
            <p class="eyebrow">Campus Life</p>
            <h2 class="section__title">A lively place to learn, live, play, dine, grow and explore</h2>
        </div>
        <div class="photo-grid" data-reveal>
            @foreach ($campus as $c)<figure><img src="{{ asset('images/' . $c) }}" alt="Campus life at Rathinam College of Physiotherapy" loading="lazy"></figure>@endforeach
        </div>
        <div class="split" style="margin-top:2.5rem" data-reveal>
            <p>Why should we opt Rathinam Group of Institutions? Though the answer varies for each student, there are some things that we all agree upon. There is diversity in people here and everyone are open-minded, passionate towards their work and friendly.</p>
            <p>We are one of the best Physiotherapy colleges in Coimbatore with equal aspects of creativity and knowledge. We offer an all-inclusive residential college experience, which means that the campus is a lively place to learn, live, play, dine, grow and explore.</p>
        </div>
    </div>
</section>

{{-- 7. Facilities --}}
<section class="section section--panel">
    <div class="panel">
        <div class="container-site">
            <div class="section__head" data-reveal>
                <p class="eyebrow eyebrow--light">Infrastructure</p>
                <h2 class="section__title">Our Facilities</h2>
            </div>
            <div class="facility-grid facility-grid--compact" data-reveal>
                @foreach (array_slice(config('rcp.facilities'), 0, 12) as $f)
                    <div class="facility"><div class="facility__icon"><img src="{{ asset('images/' . $f[1]) }}" alt="" loading="lazy"></div><h3>{{ $f[0] }}</h3></div>
                @endforeach
            </div>
            <p style="margin-top:2rem"><a class="button button--white" href="{{ route('infrastructure') }}">All facilities <x-icon name="arrow" :size="18"/></a></p>
        </div>
    </div>
</section>

{{-- 8. Clinical training --}}
<section class="section section--sky" id="clinical">
    <div class="container-site">
        <div class="split" data-reveal>
            <div>
                <p class="eyebrow">Clinical Training</p>
                <h2 class="section__title">Real hospital exposure from the first years</h2>
                <p>Physiotherapy Students are exposed to various multi speciality hospitals during the 4 years of their study for orientation and clinical skills acquisition. Also, during the 6 months Internship program, they are exclusively posted in several departments of numerous hospitals to enhance their clinical knowledge.</p>
                <p>These skills learnt during clinical training will be of great benefit to them in a real healthcare set up.</p>
            </div>
            <div data-rail>
                <div class="rail" data-rail-track>
                    @foreach ($clinical as $c)<figure class="rail__item"><img src="{{ asset('images/' . $c) }}" alt="Clinical training visit" loading="lazy"></figure>@endforeach
                </div>
                <div class="rail-controls">
                    <button class="icon-button icon-button--dark" type="button" aria-label="Previous photos" data-rail-prev><x-icon name="left" :size="20"/></button>
                    <button class="icon-button icon-button--dark" type="button" aria-label="Next photos" data-rail-next><x-icon name="right" :size="20"/></button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 9. Life at RCP --}}
<section class="section">
    <div class="container-site">
        <div class="section__head" data-reveal>
            <p class="eyebrow">Events</p>
            <h2 class="section__title">Life at RCP</h2>
        </div>
        <div class="event-cards" data-reveal>
            @foreach ($events as $e)
                <a class="event-card" href="{{ route('events') }}"><img src="{{ asset('images/' . $e[1]) }}" alt="" loading="lazy"><span>{{ $e[0] }}</span></a>
            @endforeach
        </div>
        <p style="margin-top:2rem"><a class="button button--primary" href="{{ route('events') }}">Open the full gallery <x-icon name="arrow" :size="18"/></a></p>
    </div>
</section>

{{-- 10. About Rathinam --}}
<section class="section section--tint">
    <div class="container-site">
        <div class="split" data-reveal>
            <div>
                <p class="eyebrow">About Rathinam</p>
                <h2 class="section__title">Education, IT and infrastructure under one roof</h2>
                <p>Rathinam Group of Institutions is one of the Best Colleges in Coimbatore, Tamilnadu. As a top college in Coimbatore, we offer Arts &amp; Science, Engineering, Management, Architecture &amp; Physiotherapy courses.</p>
                <p>Rathinam began its journey more than 40 years ago with a vision to create an educational community with a global outlook. The dream kick-started when K.P.M Matriculation School was established in Eachanari, Coimbatore.</p>
                <a class="link-arrow" href="{{ route('about') }}">Read more <x-icon name="arrow" :size="18"/></a>
            </div>
            <ul class="tick-list">
                <li><x-icon name="check" :size="20"/> Arts &amp; Science, Engineering, Management, Architecture &amp; Physiotherapy</li>
                <li><x-icon name="check" :size="20"/> Campus spread over 70 acres in south Coimbatore on NH 209</li>
                <li><x-icon name="check" :size="20"/> Rathinam Techzone with IT Park and Special Economic Zone (SEZ)</li>
                <li><x-icon name="check" :size="20"/> Learning, Working and Living — life at Rathinam</li>
            </ul>
        </div>
    </div>
</section>

@include('partials.cta')
@endsection
