@extends('layouts.app')
@section('title', 'Careers')
@section('content')
@include('partials.page-hero', ['title' => 'Careers'])
<section class="section">
    <div class="container-site">
        <div class="section__head section__head--center" data-reveal>
            <p class="eyebrow">Join Us</p>
            <h2 class="section__title">Current Openings</h2>
            <p class="section__lead">Explore open positions at Rathinam College of Physiotherapy and apply online.</p>
        </div>
        {{-- Zimyo job listing (org id 7381). Embedded directly so it does not depend on jobwidget.js loading. --}}
        <div class="job-widget">
            <div id="job-listing">
                <iframe id="zimyo-jobs" src="https://zimyo.work/recruit/careerJoblist/NzM4MQ==" title="Job Openings" style="width:100%;border:0;display:block;min-height:500px;height:900px;"></iframe>
            </div>
        </div>
        <script>
            // Auto-resize: the Zimyo page posts its height to the parent window.
            window.addEventListener('message', function (e) {
                if (e.data && e.data.type === 'ZIMYO_WIDGET_HEIGHT' && e.data.height > 0) {
                    document.getElementById('zimyo-jobs').style.height = e.data.height + 'px';
                }
            });
        </script>
        <p class="job-widget__note">Can't see the openings? <a href="https://zimyo.work/recruit/careerJoblist/NzM4MQ==" target="_blank" rel="noopener">Open the job list in a new tab</a>.</p>
        <p class="job-widget__note">For career enquiries write to <a href="mailto:{{ config('rcp.email') }}">{{ config('rcp.email') }}</a>.</p>
    </div>
</section>
@include('partials.cta')
@endsection
