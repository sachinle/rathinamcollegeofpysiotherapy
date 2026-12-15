<button type="button" class="enquiry-tab" aria-haspopup="dialog" aria-controls="enquiry-dialog" data-enquiry-open>
    Enquire Now
</button>

<details class="contact-tools">
    <summary class="contact-tools__button" aria-label="Contact admissions" title="Contact admissions">
        <x-icon name="chat"/>
    </summary>
    <ul class="contact-tools__list" aria-label="Admissions contact options">
        <li><a class="contact-tools__button contact-tools__button--whatsapp" href="https://wa.me/{{ ltrim(config('rcp.phone_href'), '+') }}?text=Hi%2C%20I%20would%20like%20to%20connect%20with%20you" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" title="Chat on WhatsApp"><x-icon name="whatsapp"/></a></li>
        <li><a class="contact-tools__button" href="tel:{{ config('rcp.phone_href') }}" aria-label="Call admissions" title="Call {{ config('rcp.phone') }}"><x-icon name="phone"/></a></li>
        <li><a class="contact-tools__button" href="mailto:{{ config('rcp.email') }}" aria-label="Email admissions" title="Email admissions"><x-icon name="mail"/></a></li>
        <li><a class="contact-tools__button" href="{{ config('rcp.campus_tour') }}" aria-label="360° campus tour" title="360° campus tour"><x-icon name="tour"/></a></li>
    </ul>
</details>

<dialog class="enquiry-dialog" id="enquiry-dialog" aria-labelledby="enquiry-title">
    <form method="dialog">
        <button class="enquiry-dialog__close" type="submit" aria-label="Close enquiry form" autofocus><x-icon name="close"/></button>
    </form>
    <h2 id="enquiry-title">Enquire Now</h2>
    <p>Talk to our admissions team about the B.P.T programme.</p>
    <div class="npf_wgts" data-height="560px" data-w="{{ config('rcp.enquiry_widget') }}"></div>
    <a class="link-arrow" href="{{ config('rcp.admissions') }}#apply">Open the admissions page <x-icon name="arrow" :size="18"/></a>
</dialog>
