@php
    $navMenus = [
        [
            'label' => 'About RCP',
            'url' => route('about'),
            'active' => request()->routeIs('about', 'careers'),
            'title' => 'About RCP',
            'text' => 'Who we are, our leadership, and the Rathinam Group legacy in Coimbatore.',
            'columns' => [
                [
                    'heading' => 'College',
                    'links' => [
                        ['label' => 'About Rathinam Group', 'url' => route('about')],
                        ['label' => 'About RCP', 'url' => route('academics') . '#about-rcp'],
                        ['label' => 'Vision, Mission & Motto', 'url' => route('home') . '#vision'],
                        ['label' => 'Who We Are', 'url' => route('home') . '#who'],
                    ],
                ],
                [
                    'heading' => 'Leadership & Careers',
                    'links' => [
                        ['label' => "Chairman's Message", 'url' => route('academics') . '#chairman'],
                        ['label' => "Principal's Message", 'url' => route('academics') . '#principal'],
                        ['label' => 'Careers', 'url' => route('careers')],
                        ['label' => 'Contact Us', 'url' => route('contact')],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'campus.jpeg',
                'title' => 'Rathinam Techzone Campus',
                'text' => '70-acre integrated campus in Eachanari, Coimbatore.',
                'cta' => 'Explore About Us',
                'url' => route('about'),
            ],
        ],
        [
            'label' => 'Academics',
            'url' => route('academics'),
            'active' => request()->routeIs('academics', 'achievements'),
            'title' => 'Academics',
            'text' => 'Four-year full-time Bachelor of Physiotherapy (B.P.T) with six months of hospital clinical internship.',
            'columns' => [
                [
                    'heading' => 'Programme',
                    'links' => [
                        ['label' => 'Academic Details', 'url' => route('academics')],
                        ['label' => 'Bachelor of Physiotherapy (B.P.T)', 'url' => route('home') . '#programme'],
                        ['label' => 'Scope of Physiotherapy', 'url' => route('admission') . '#scope'],
                    ],
                ],
                [
                    'heading' => 'Clinical & Excellence',
                    'links' => [
                        ['label' => 'Clinical Training', 'url' => route('home') . '#clinical'],
                        ['label' => 'Achievements', 'url' => route('achievements')],
                        ['label' => 'Download Brochure', 'url' => config('rcp.brochure'), 'external' => true],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'Cli_Visit-1.fa17d500a11064305ef5.webp',
                'title' => 'Clinical Training',
                'text' => 'Real hospital exposure across multi-speciality departments.',
                'cta' => 'Explore Academics',
                'url' => route('academics'),
            ],
        ],
        [
            'label' => 'Admissions',
            'url' => route('admission'),
            'active' => request()->routeIs('admission'),
            'title' => 'Admissions',
            'text' => 'Everything you need to apply for B.P.T. Admissions 2027–2028.',
            'columns' => [
                [
                    'heading' => 'Apply',
                    'links' => [
                        ['label' => 'Admission Overview', 'url' => route('admission')],
                        ['label' => 'Apply Online', 'url' => config('rcp.admissions')],
                        ['label' => 'Enquire Now', 'enquiry' => true],
                        ['label' => 'Register - RGUSAT', 'url' => config('rcp.rgusat'), 'external' => true],
                    ],
                ],
                [
                    'heading' => 'Plan Your Journey',
                    'links' => [
                        ['label' => 'Eligibility Criteria', 'url' => route('admission') . '#eligibility'],
                        ['label' => 'Admission Procedure', 'url' => route('admission') . '#procedure'],
                        ['label' => 'Download Brochure', 'url' => config('rcp.brochure'), 'external' => true],
                        ['label' => 'Contact Admissions', 'url' => route('contact')],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'anatomy-classroom.jpg',
                'title' => 'Admissions 2027–2028',
                'text' => 'Applications are open for the Bachelor of Physiotherapy (B.P.T) programme.',
                'cta' => 'Explore Admissions',
                'url' => route('admission'),
            ],
        ],
        [
            'label' => 'Infrastructure',
            'url' => route('infrastructure'),
            'active' => request()->routeIs('infrastructure'),
            'title' => 'Infrastructure',
            'text' => 'Hi-tech labs, smart classrooms, PT OP department and an all-inclusive residential campus.',
            'columns' => [
                [
                    'heading' => 'Academic Facilities',
                    'links' => [
                        ['label' => 'All Facilities', 'url' => route('infrastructure')],
                        ['label' => 'Hi-tech Labs & Smart Classes', 'url' => route('infrastructure')],
                        ['label' => 'PT OP & Hospital Tie-ups', 'url' => route('home') . '#clinical'],
                    ],
                ],
                [
                    'heading' => 'Campus Amenities',
                    'links' => [
                        ['label' => 'Hostel, Transport & Food Court', 'url' => route('infrastructure')],
                        ['label' => 'Sports, Gym & Swimming Pool', 'url' => route('infrastructure')],
                        ['label' => '360° Campus Tour', 'url' => config('rcp.campus_tour'), 'external' => true],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'Clinic-Inauguration-1024x476.jpg',
                'title' => 'State-of-the-Art Facilities',
                'text' => 'Dedicated physiotherapy laboratories, auditorium, library and residential amenities.',
                'cta' => 'View Infrastructure',
                'url' => route('infrastructure'),
            ],
        ],
        [
            'label' => 'Campus Life',
            'url' => route('events'),
            'active' => request()->routeIs('events', 'gallery'),
            'title' => 'Campus Life',
            'text' => 'Events, student galleries, celebrations and vibrant everyday life at RCP.',
            'columns' => [
                [
                    'heading' => 'Student Life',
                    'links' => [
                        ['label' => 'Events', 'url' => route('events')],
                        ['label' => 'Gallery', 'url' => route('gallery')],
                        ['label' => 'Achievements', 'url' => route('achievements')],
                    ],
                ],
                [
                    'heading' => 'Community',
                    'links' => [
                        ['label' => 'Life at Campus', 'url' => route('home') . '#campus'],
                        ['label' => 'Careers', 'url' => route('careers')],
                        ['label' => 'Blog', 'url' => config('rcp.blog'), 'external' => true],
                    ],
                ],
            ],
            'feature' => [
                'image' => 'cel_visit-1.338a44586c99a583e091.webp',
                'title' => 'Life at RCP',
                'text' => 'A lively residential campus to learn, live, play, dine and grow.',
                'cta' => 'Explore Gallery',
                'url' => route('gallery'),
            ],
        ],
        [
            'label' => 'Rathinam Group Institutions',
            'active' => false,
            'title' => 'Rathinam Group Institutions',
            'text' => 'Institutions of the Rathinam Group, each affiliated to its own university.',
            'cards' => config('rcp.institutions'),
        ],
    ];
@endphp

<header class="site-header site-header--sticky" id="site-header">
    <div class="site-header__top">
        <div class="site-header__top-inner site-header__container">
            <nav class="utility-nav" aria-label="Quick links">
                <ul class="utility-nav__list">
                    <li>
                        <a class="utility-nav__link" href="{{ config('rcp.blog') }}" target="_blank" rel="noopener">Blog</a>
                    </li>
                    <li>
                        <a class="utility-nav__link" href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
                    </li>
                    <li>
                        <a class="utility-nav__link" href="{{ config('rcp.brochure') }}" target="_blank" rel="noopener">
                            <x-icon name="download" :size="14"/>
                            <span>Brochure</span>
                        </a>
                    </li>
                </ul>

                <a class="utility-nav__phone" href="tel:{{ config('rcp.phone_href') }}">
                    <x-icon name="phone" :size="14"/>
                    <span>{{ config('rcp.phone') }}</span>
                </a>

                <div class="site-header__actions">
                    <button class="top-button top-button--outline" type="button" aria-haspopup="dialog" aria-controls="enquiry-dialog" data-enquiry-open>
                        Enquire Now
                    </button>
                    <a class="top-button top-button--outline site-header__rgusat" href="{{ config('rcp.rgusat') }}" target="_blank" rel="noopener">
                        Register - RGUSAT
                    </a>
                    <a class="top-button top-button--outline site-header__off-campus" href="{{ config('rcp.bangalore_campus') }}" target="_blank" rel="noopener">
                        <span>Bangalore Off Campus</span>
                        <x-icon name="arrow-up-right" :size="13"/>
                    </a>
                    <a class="top-button top-button--solid" href="{{ config('rcp.admissions') }}">
                        <span>Apply Now</span>
                        <x-icon name="arrow" :size="14"/>
                    </a>
                </div>
            </nav>
        </div>
    </div>

    <div class="site-header__nav-row">
        <div class="site-header__nav-inner site-header__container">
            <a class="site-logo" href="{{ route('home') }}" aria-label="Rathinam College of Physiotherapy home">
                <img class="site-logo__image" src="{{ asset('images/rcp-logo.png') }}" alt="Rathinam College of Physiotherapy" width="3500" height="600">
            </a>

            <nav class="main-nav" id="main-nav" aria-label="Main">
                <ul class="main-nav__list">
                    <li class="main-nav__item {{ request()->routeIs('home') ? 'is-current' : '' }}">
                        <a class="main-nav__trigger main-nav__trigger--link" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>
                            <span>Home</span>
                        </a>
                    </li>
                    @foreach ($navMenus as $index => $menu)
                        <li class="main-nav__item {{ $menu['active'] ? 'is-current' : '' }}">
                            @if (!empty($menu['url']))
                                <a
                                    class="main-nav__trigger"
                                    href="{{ $menu['url'] }}"
                                    aria-expanded="false"
                                    aria-controls="mega-{{ $index }}"
                                    data-mega-trigger
                                    @if ($menu['active']) aria-current="page" @endif
                                >
                                    <span>{{ $menu['label'] }}</span>
                                    <x-icon name="down" class="main-nav__chevron" :size="12"/>
                                </a>
                            @else
                                <button
                                    class="main-nav__trigger"
                                    type="button"
                                    aria-expanded="false"
                                    aria-controls="mega-{{ $index }}"
                                    data-mega-trigger
                                >
                                    <span>{{ $menu['label'] }}</span>
                                    <x-icon name="down" class="main-nav__chevron" :size="12"/>
                                </button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="site-header__mobile-actions">
                <button
                    class="mobile-menu-toggle"
                    type="button"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    data-mobile-menu-open
                >
                    <x-icon name="menu" :size="22"/>
                </button>
            </div>
        </div>
    </div>

    @foreach ($navMenus as $index => $menu)
        <div class="mega-menu" id="mega-{{ $index }}" data-mega-panel hidden>
            <div class="mega-menu__panel container-site {{ !empty($menu['cards']) ? 'mega-menu__panel--cards' : '' }}">
                <button class="mega-menu__close" type="button" aria-label="Close {{ $menu['label'] }} menu" data-mega-close>
                    <x-icon name="close" :size="16"/>
                </button>

                <div class="mega-menu__intro">
                    <p class="mega-menu__title">{{ $menu['title'] }}</p>
                    <p class="mega-menu__text">{{ $menu['text'] }}</p>
                </div>

                @if (!empty($menu['cards']))
                    <ul class="mega-menu__cards">
                        @foreach ($menu['cards'] as $card)
                            <li>
                                <a class="institution-card mega-menu__card" href="{{ $card['url'] }}" target="_blank" rel="noopener">
                                    <img class="institution-card__image" src="{{ asset('images/' . $card['image']) }}" alt="{{ $card['name'] }}" loading="lazy">
                                    <div class="institution-card__body">
                                        <span class="institution-card__category">{{ $card['category'] }}</span>
                                        <span class="institution-card__name">{{ $card['name'] }}</span>
                                        <span class="institution-card__note">
                                            <x-icon name="cap" :size="13"/>
                                            <span>{{ $card['note'] }}</span>
                                        </span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    @foreach ($menu['columns'] as $column)
                        <div class="mega-menu__column">
                            <p class="mega-menu__heading">{{ $column['heading'] }}</p>
                            <ul class="mega-menu__links">
                                @foreach ($column['links'] as $link)
                                    <li>
                                        @if (!empty($link['enquiry']))
                                            <button class="mega-menu__link mega-menu__link--button" type="button" aria-haspopup="dialog" aria-controls="enquiry-dialog" data-enquiry-open>
                                                <span>{{ $link['label'] }}</span>
                                                <x-icon name="chev" class="mega-menu__link-icon" :size="14"/>
                                            </button>
                                        @else
                                            <a
                                                class="mega-menu__link"
                                                href="{{ $link['url'] }}"
                                                @if (!empty($link['external'])) target="_blank" rel="noopener" @endif
                                            >
                                                <span>{{ $link['label'] }}</span>
                                                <x-icon name="chev" class="mega-menu__link-icon" :size="14"/>
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    @if (!empty($menu['feature']))
                        <a class="mega-menu__feature" href="{{ $menu['feature']['url'] }}">
                            <div class="mega-menu__feature-media">
                                <img src="{{ asset('images/' . $menu['feature']['image']) }}" alt="{{ $menu['feature']['title'] }}" loading="lazy">
                            </div>
                            <p class="mega-menu__feature-title">{{ $menu['feature']['title'] }}</p>
                            <p class="mega-menu__feature-text">{{ $menu['feature']['text'] }}</p>
                            <span class="mega-menu__feature-link">
                                <span>{{ $menu['feature']['cta'] }}</span>
                                <x-icon name="arrow" :size="15"/>
                            </span>
                        </a>
                    @endif
                @endif
            </div>
        </div>
    @endforeach
</header>

<div class="mobile-menu" id="mobile-menu" data-mobile-menu hidden>
    <div class="mobile-menu__backdrop" data-mobile-menu-close></div>
    <div class="mobile-menu__drawer" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="mobile-menu__header">
            <a class="mobile-menu__logo" href="{{ route('home') }}" aria-label="Rathinam College of Physiotherapy home">
                <img src="{{ asset('images/rcp-logo.png') }}" alt="Rathinam College of Physiotherapy" width="3500" height="600">
            </a>
            <button class="mobile-menu__close" type="button" aria-label="Close menu" data-mobile-menu-close>
                <x-icon name="close" :size="20"/>
            </button>
        </div>

        <nav class="mobile-menu__nav" aria-label="Mobile">
            <a class="mobile-menu__home {{ request()->routeIs('home') ? 'is-current' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>

            @foreach ($navMenus as $menu)
                <details class="mobile-menu__group" @if ($menu['active']) open @endif>
                    <summary class="mobile-menu__summary">
                        <span>{{ $menu['label'] }}</span>
                        <x-icon name="down" class="mobile-menu__chevron" :size="16"/>
                    </summary>
                    <ul class="mobile-menu__links">
                        @if (!empty($menu['cards']))
                            @foreach ($menu['cards'] as $card)
                                <li>
                                    <a class="mobile-menu__link" href="{{ $card['url'] }}" target="_blank" rel="noopener">
                                        {{ $card['name'] }}
                                    </a>
                                </li>
                            @endforeach
                        @else
                            @foreach ($menu['columns'] as $column)
                                @foreach ($column['links'] as $link)
                                    <li>
                                        @if (!empty($link['enquiry']))
                                            <button class="mobile-menu__link mobile-menu__link--button" type="button" aria-haspopup="dialog" aria-controls="enquiry-dialog" data-enquiry-open>
                                                {{ $link['label'] }}
                                            </button>
                                        @else
                                            <a
                                                class="mobile-menu__link"
                                                href="{{ $link['url'] }}"
                                                @if (!empty($link['external'])) target="_blank" rel="noopener" @endif
                                            >
                                                {{ $link['label'] }}
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            @endforeach
                        @endif
                    </ul>
                </details>
            @endforeach

            <ul class="mobile-menu__utility" aria-label="Quick links">
                <li><a href="{{ route('careers') }}">Careers</a></li>
                <li><a href="{{ route('achievements') }}">Achievements</a></li>
                <li><a href="{{ config('rcp.blog') }}" target="_blank" rel="noopener">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>

        <div class="mobile-menu__actions">
            <a class="button button--primary mobile-menu__action" href="{{ config('rcp.admissions') }}">
                <span>Apply Now</span>
                <x-icon name="arrow" :size="16"/>
            </a>
            <button class="button button--outline mobile-menu__action" type="button" aria-haspopup="dialog" aria-controls="enquiry-dialog" data-enquiry-open>
                Enquire Now
            </button>
            <a class="mobile-menu__ghost mobile-menu__action" href="{{ config('rcp.rgusat') }}" target="_blank" rel="noopener">
                Register - RGUSAT
            </a>
            <a class="mobile-menu__ghost mobile-menu__action" href="{{ config('rcp.bangalore_campus') }}" target="_blank" rel="noopener">
                <span>Bangalore Off Campus</span>
                <x-icon name="arrow-up-right" :size="15"/>
            </a>
            <a class="mobile-menu__ghost mobile-menu__action" href="{{ config('rcp.brochure') }}" target="_blank" rel="noopener">
                <x-icon name="download" :size="16"/>
                <span>Download Brochure</span>
            </a>
            <a class="mobile-menu__phone" href="tel:{{ config('rcp.phone_href') }}">
                <x-icon name="phone" :size="15"/>
                <span>{{ config('rcp.phone') }}</span>
            </a>
        </div>
    </div>
</div>
