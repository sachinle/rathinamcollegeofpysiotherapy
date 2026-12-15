@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
@include('partials.page-hero', ['title' => 'Contact Us'])

@php
    $phone = 'tel:' . config('rcp.phone_href');
    $email = 'mailto:' . config('rcp.email');
    $whatsapp = 'https://wa.me/' . ltrim(config('rcp.phone_href'), '+');
@endphp

<section class="section" aria-labelledby="contact-intro">
    <div class="container-site">
        <div class="section__head section__head--center">
            <h2 class="section__title" id="contact-intro">Talk to us about admissions and campus visits</h2>
            <p class="section__lead">Call, message or visit us in Eachanari, Coimbatore. Our admissions team can answer your questions about the Bachelor of Physiotherapy programme and help you plan a visit.</p>
        </div>
        <div class="contact-actions">
            <a class="button button--primary" href="{{ $phone }}"><x-icon name="phone"/> Call {{ config('rcp.phone') }}</a>
            <a class="button button--outline" href="{{ $whatsapp }}" target="_blank" rel="noopener"><x-icon name="whatsapp"/> Chat on WhatsApp</a>
            <button class="button button--outline" type="button" aria-haspopup="dialog" aria-controls="enquiry-dialog" data-enquiry-open>Enquire Now</button>
        </div>
    </div>
</section>

<section class="section section--tint" aria-labelledby="campus-contact">
    <div class="container-site split contact-campus">
        <div>
            <h2 class="section__title" id="campus-contact">Reach the campus</h2>
            <dl class="contact-details">
                <div>
                    <dt><x-icon name="pin"/> Campus address</dt>
                    <dd><address>{{ config('rcp.name') }}<br>Rathinam Techzone Campus, Pollachi Road,<br>Eachanari, Coimbatore, Tamil Nadu 641021</address></dd>
                    <dd><a class="link-arrow" href="https://www.google.com/maps/dir/?api=1&amp;destination=Rathinam+Global+University+Coimbatore" target="_blank" rel="noopener">Get directions <x-icon name="arrow" :size="18"/></a></dd>
                </div>
                <div><dt><x-icon name="phone"/> Admissions helpline</dt><dd><a href="{{ $phone }}">{{ config('rcp.phone') }}</a></dd></div>
                <div><dt><x-icon name="mail"/> Email</dt><dd><a href="{{ $email }}">{{ config('rcp.email') }}</a></dd></div>
                <div><dt><x-icon name="whatsapp"/> WhatsApp</dt><dd><a href="{{ $whatsapp }}" target="_blank" rel="noopener">Message the admissions team</a></dd></div>
            </dl>
        </div>
        <div class="media-frame">
            <iframe class="contact-map" title="Google Maps showing Rathinam Techzone Campus in Eachanari, Coimbatore" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4034.697474168922!2d76.976104210686!3d10.934633456210422!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba839d134a9407f%3A0x7738f23838219623!2sRathinam+Global+University!5e1!3m2!1sen!2sin!4v1795234407163!5m2!1sen!2sin"></iframe>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="contact-offices">
    <div class="container-site">
        <div class="section__head">
            <p class="eyebrow">Offices</p>
            <h2 class="section__title" id="contact-offices">Find the right team</h2>
        </div>
        <div class="contact-offices">
            <article class="contact-office">
                <h3>Admissions Office</h3>
                <p>Ask about B.P.T. eligibility, programme fees, scholarships or visiting campus.</p>
                <ul>
                    <li><a href="{{ $phone }}">{{ config('rcp.phone') }}</a></li>
                    <li><a href="{{ $email }}">{{ config('rcp.email') }}</a></li>
                </ul>
            </article>
            <article class="contact-office">
                <h3>Office of Global Affairs</h3>
                <p>Contact Rathinam Global for international applications, visa guidance and exchange opportunities.</p>
                <ul>
                    <li><a href="mailto:director.globalaffairs@rathinam.in">director.globalaffairs@rathinam.in</a></li>
                    <li><a class="link-arrow" href="https://rathinamglobal.edu.in/global-affairs">Visit Global Affairs <x-icon name="arrow" :size="18"/></a></li>
                </ul>
            </article>
            <article class="contact-office">
                <h3>Registrar</h3>
                <p>Contact the Rathinam Global registrar about certificates, records and document verification.</p>
                <ul>
                    <li><a href="mailto:Registrar@rathinam.in">Registrar@rathinam.in</a></li>
                    <li><a class="link-arrow" href="https://rathinamglobal.edu.in/research/registrar">Registrar’s office <x-icon name="arrow" :size="18"/></a></li>
                </ul>
            </article>
        </div>
    </div>
</section>
@endsection
