<footer class="site-footer" id="contact">
    <div class="site-footer__inner container-site">
        <div class="site-footer__main">
            <div class="site-footer__brand">
                <a class="site-footer__logo" href="{{ route('home') }}" aria-label="Rathinam College of Physiotherapy home">
                    <img src="{{ asset('images/rcp-logo.png') }}" alt="Rathinam College of Physiotherapy" width="3500" height="600" loading="lazy">
                </a>
                <p class="site-footer__description">
                    Rathinam College of Physiotherapy, Coimbatore — shaping youth into professionals through quality physiotherapy education and extensive clinical training.
                </p>
                <ul class="site-footer__contact">
                    <li><span class="icon-badge"><x-icon name="pin" :size="16"/></span><address>{{ config('rcp.address') }}</address></li>
                    <li><span class="icon-badge"><x-icon name="phone" :size="16"/></span><a href="tel:{{ config('rcp.phone_href') }}">{{ config('rcp.phone') }}</a></li>
                    <li><span class="icon-badge"><x-icon name="mail" :size="16"/></span><a href="mailto:{{ config('rcp.email') }}">{{ config('rcp.email') }}</a></li>
                </ul>
                <ul class="footer-social" aria-label="Social media">
                    @foreach (config('rcp.social') as $s)
                        <li><a class="footer-social__link" href="{{ $s['url'] }}" aria-label="{{ $s['label'] }}" target="_blank" rel="noopener"><x-icon :name="$s['icon']" :size="18"/></a></li>
                    @endforeach
                </ul>
                <a class="button button--primary" href="{{ config('rcp.admissions') }}">Apply Now</a>
            </div>

            <div class="site-footer__columns">
                <nav class="site-footer__column" aria-label="Quick Links">
                    <p class="site-footer__heading">Quick Links</p>
                    <ul class="site-footer__links">
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('academics') }}">Academics</a></li>
                        <li><a href="{{ route('infrastructure') }}">Infrastructure</a></li>
                        <li><a href="{{ route('careers') }}">Careers</a></li>
                        <li><a href="{{ route('admission') }}">Admission</a></li>
                        <li><a href="{{ route('events') }}">Events</a></li>
                        <li><a href="{{ route('achievements') }}">Achievements</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </nav>
                <nav class="site-footer__column" aria-label="Academics">
                    <p class="site-footer__heading">Academics</p>
                    <ul class="site-footer__links">
                        <li><a href="{{ route('academics') }}#about-rcp">About RCP</a></li>
                        <li><a href="{{ route('academics') }}#chairman">Chairman's Message</a></li>
                        <li><a href="{{ route('academics') }}#principal">Principal's Message</a></li>
                        <li><a href="{{ route('admission') }}#eligibility">Eligibility Criteria</a></li>
                        <li><a href="{{ route('home') }}#clinical">Clinical Training</a></li>
                    </ul>
                </nav>
                <nav class="site-footer__column" aria-label="Our Institutions">
                    <p class="site-footer__heading">Our Institutions</p>
                    <ul class="site-footer__links">
                        @foreach (config('rcp.institutions') as $inst)
                            <li><a href="{{ $inst['url'] }}" target="_blank" rel="noopener">{{ $inst['name'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>&copy; Copyright {{ date('Y') }} Rathinam College of Physiotherapy | All Rights Reserved.</p>
            <p>Powered by <a href="{{ config('rcp.developer.url') }}" target="_blank" rel="noopener">{{ config('rcp.developer.name') }}</a></p>
        </div>
    </div>
</footer>
