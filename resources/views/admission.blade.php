@extends('layouts.app')
@section('title', 'Admission')
@section('content')
@include('partials.page-hero', ['title' => 'Admission 2027-28', 'breadcrumbTitle' => 'Admission'])
<section class="section" id="scope">
    <div class="container-site">
        <div class="split" data-reveal>
            <div class="prose">
                <p class="eyebrow">Scope of Physiotherapy</p>
                <h2 class="section__title">Bachelor of Physiotherapy (B.P.T)</h2>
                <ul class="tick-list">
                    <li><x-icon name="check" :size="20"/> The Bachelor degree in Physiotherapy (B.P.T) is a four years full time academic programme with non-semester pattern of examination.</li>
                    <li><x-icon name="check" :size="20"/> After passing the 4th year of education, the student undergoes Clinical Internship for a period of 6 months in various departments.</li>
                    <li><x-icon name="check" :size="20"/> The student should score a minimum of 50% marks in the examinations held, after which he/she is eligible to apply for the convocation.</li>
                </ul>
                <p style="margin-top:1.5rem"><a class="button button--primary" href="{{ config('rcp.admissions') }}">Apply Now <x-icon name="arrow" :size="18"/></a></p>
            </div>
            <figure class="media-frame" style="margin:0"><img src="{{ asset('images/anatomy-classroom.jpg') }}" alt="Physiotherapy students studying a skeleton model in class" loading="lazy"></figure>
        </div>
    </div>
</section>

<section class="section section--tint" id="eligibility">
    <div class="container-site">
        <div class="section__head" data-reveal><p class="eyebrow">Admission</p><h2 class="section__title">Eligibility Criteria</h2></div>
        <div class="split" data-reveal>
            <ul class="tick-list">
                <li><x-icon name="check" :size="20"/> A pass in the higher secondary examination (HSC) with the following subjects: Physics, Chemistry, Biology/Botany and Zoology.</li>
                <li><x-icon name="check" :size="20"/> Candidates studied abroad and passed an equivalent examination with the subjects: Physics, Chemistry, Biology (Botany/Zoology) and English.</li>
                <li><x-icon name="check" :size="20"/> A pass in the senior secondary school examination of National open school with a minimum of 5 subjects with any of the following subjects:<br>1) English, Physics, Chemistry, Botany, Zoology.<br>2) English, Physics, Chemistry, Biology and any other language.</li>
            </ul>
            <div class="callout">
                <p><strong>Age limit for admission</strong></p>
                <p style="margin:0">A candidate should have completed the age of 17 years at the time of admission or would complete the age on or before 31st December on the year of admission.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="procedure">
    <div class="container-site">
        <div class="split" data-reveal>
            <figure class="media-frame" style="margin:0"><img src="{{ asset('images/physiotherapy-students.jpg') }}" alt="Five Rathinam physiotherapy students giving a thumbs-up" loading="lazy"></figure>
            <div class="prose">
                <p class="eyebrow">Admission</p>
                <h2 class="section__title">Admission Procedure</h2>
                <p>The following original certificates must be produced during admission:</p>
                {{-- NOTE: the live site shows this sentence but its certificate list is empty. Add the list here once supplied. --}}
                <div class="callout"><strong>Need help?</strong> Call <a href="tel:{{ config('rcp.phone_href') }}">{{ config('rcp.phone') }}</a> or write to <a href="mailto:{{ config('rcp.email') }}">{{ config('rcp.email') }}</a> for the complete list of documents.</div>
            </div>
        </div>
    </div>
</section>
@include('partials.cta')
@endsection
