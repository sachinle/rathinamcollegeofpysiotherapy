<section class="admissions-cta" aria-labelledby="cta-title">
    <div class="admissions-cta__panel">
        <p class="eyebrow eyebrow--light">Admissions Open</p>
        <h2 class="admissions-cta__title" id="cta-title">What would you like to do?</h2>
        <p class="admissions-cta__text">Take the next step towards a career in physiotherapy with Rathinam College of Physiotherapy.</p>
        <div class="admissions-cta__actions">
            <a class="button button--white" href="{{ config('rcp.admissions') }}">Apply Now <x-icon name="arrow" :size="18"/></a>
            <a class="button button--ghost" href="{{ config('rcp.brochure') }}">Brochure</a>
        </div>
        <ul class="admissions-cta__links">
            <li><a href="tel:{{ config('rcp.phone_href') }}"><span class="icon-badge"><x-icon name="phone" :size="16"/></span>Contact Admissions · {{ config('rcp.phone') }}</a></li>
            <li><a href="mailto:{{ config('rcp.email') }}"><span class="icon-badge"><x-icon name="mail" :size="16"/></span>{{ config('rcp.email') }}</a></li>
        </ul>
    </div>
</section>
