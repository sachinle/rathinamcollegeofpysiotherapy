(function () {
    'use strict';
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* Header scroll shadow ------------------------------------------------ */
    var header = $('#site-header');
    if (header) {
        var syncHeaderScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        syncHeaderScroll();
        window.addEventListener('scroll', syncHeaderScroll, { passive: true });
    }

    /* Desktop mega-menus (hover + click + keyboard) ----------------------- */
    var megaTriggers = $$('[data-mega-trigger]');
    var megaPanels = $$('[data-mega-panel]');
    var activeTrigger = null;
    var activePanel = null;
    var openTimer = null;
    var closeTimer = null;
    var openedByHoverAt = 0;

    var clearMegaTimers = function () {
        if (openTimer) { clearTimeout(openTimer); openTimer = null; }
        if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }
    };

    var closeMega = function (returnFocus) {
        clearMegaTimers();
        if (!activePanel || !activeTrigger) return;
        var prevTrigger = activeTrigger;
        activePanel.hidden = true;
        prevTrigger.setAttribute('aria-expanded', 'false');
        activeTrigger = null;
        activePanel = null;
        openedByHoverAt = 0;
        if (returnFocus) prevTrigger.focus();
    };

    var openMega = function (trigger, viaHover) {
        var panelId = trigger.getAttribute('aria-controls');
        var panel = panelId ? document.getElementById(panelId) : null;
        if (!panel) return;
        if (activeTrigger === trigger && activePanel === panel) return;
        closeMega(false);
        panel.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        activeTrigger = trigger;
        activePanel = panel;
        openedByHoverAt = viaHover ? Date.now() : 0;
    };

    var scheduleCloseMega = function () {
        clearMegaTimers();
        closeTimer = setTimeout(function () { closeMega(false); }, 220);
    };

    megaTriggers.forEach(function (trigger) {
        var lastPointerType = 'mouse';
        var isLinkTrigger = trigger.tagName === 'A';

        trigger.addEventListener('pointerdown', function (e) {
            lastPointerType = e.pointerType || 'mouse';
        });
        trigger.addEventListener('pointerenter', function (e) {
            if (e.pointerType !== 'mouse') return;
            clearMegaTimers();
            if (activeTrigger === trigger) return;
            var delay = activePanel ? 0 : 80;
            openTimer = setTimeout(function () { openMega(trigger, true); }, delay);
        });
        trigger.addEventListener('pointerleave', function (e) {
            if (e.pointerType !== 'mouse') return;
            scheduleCloseMega();
        });
        trigger.addEventListener('click', function (e) {
            clearMegaTimers();
            if (isLinkTrigger) {
                if ((lastPointerType === 'touch' || lastPointerType === 'pen') && activeTrigger !== trigger) {
                    e.preventDefault();
                    openMega(trigger, false);
                }
                return;
            }
            if (activeTrigger === trigger) {
                if (openedByHoverAt && (Date.now() - openedByHoverAt) < 600) {
                    openedByHoverAt = 0;
                    return;
                }
                closeMega(false);
            } else {
                openMega(trigger, false);
            }
        });
        if (isLinkTrigger) {
            trigger.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    openMega(trigger, false);
                }
            });
        }
    });

    $$('.main-nav__trigger--link').forEach(function (link) {
        link.addEventListener('pointerenter', function (e) {
            if (e.pointerType === 'mouse' && activePanel) closeMega(false);
        });
    });

    megaPanels.forEach(function (panel) {
        panel.addEventListener('pointerenter', function (e) {
            if (e.pointerType !== 'mouse') return;
            clearMegaTimers();
        });
        panel.addEventListener('pointerleave', function (e) {
            if (e.pointerType !== 'mouse') return;
            scheduleCloseMega();
        });
        var closeBtn = $('[data-mega-close]', panel);
        if (closeBtn) {
            closeBtn.addEventListener('click', function () { closeMega(true); });
        }
        panel.addEventListener('click', function (e) {
            if (e.target.closest('a[href], [data-enquiry-open]')) closeMega(false);
        });
    });

    document.addEventListener('click', function (e) {
        if (activePanel && header && !header.contains(e.target)) closeMega(false);
    });

    /* Mobile slide-over drawer -------------------------------------------- */
    var mobileMenu = $('[data-mobile-menu]');
    var mobileOpenBtn = $('[data-mobile-menu-open]');
    var closeMobileMenu = function (returnFocus) {
        if (!mobileMenu || mobileMenu.hidden) return;
        mobileMenu.hidden = true;
        if (mobileOpenBtn) mobileOpenBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        if (returnFocus && mobileOpenBtn) mobileOpenBtn.focus();
    };
    if (mobileMenu && mobileOpenBtn) {
        var drawerCloseBtn = $('.mobile-menu__close', mobileMenu);
        mobileOpenBtn.addEventListener('click', function () {
            closeMega(false);
            mobileMenu.hidden = false;
            mobileOpenBtn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            if (drawerCloseBtn) drawerCloseBtn.focus();
        });
        $$('[data-mobile-menu-close]', mobileMenu).forEach(function (el) {
            el.addEventListener('click', function () { closeMobileMenu(true); });
        });
        mobileMenu.addEventListener('click', function (e) {
            if (e.target.closest('a[href]')) closeMobileMenu(false);
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (mobileMenu && !mobileMenu.hidden) {
            closeMobileMenu(true);
            return;
        }
        if (activePanel) closeMega(true);
    });

    window.addEventListener('resize', function () {
        if (window.matchMedia('(max-width: 1199px)').matches && activePanel) closeMega(false);
        if (window.matchMedia('(min-width: 1200px)').matches && mobileMenu && !mobileMenu.hidden) closeMobileMenu(false);
    });

    /* Hero slider --------------------------------------------------------- */
    var hero = $('[data-hero]');
    if (hero) {
        var slides = $$('[data-hero-slide]', hero);
        var dots = $$('.hero__dot', hero);
        var count = $('[data-hero-current]', hero);
        var playback = $('[data-hero-toggle]', hero);
        var pauseIcon = $('[data-hero-pause-icon]', playback);
        var playIcon = $('[data-hero-play-icon]', playback);
        var paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var hovering = false;
        var index = 0, timer = null;
        var show = function (i) {
            index = (i + slides.length) % slides.length;
            slides.forEach(function (s, n) {
                s.classList.toggle('is-active', n === index);
                s.setAttribute('aria-hidden', n === index ? 'false' : 'true');
            });
            dots.forEach(function (d, n) { d.classList.toggle('is-active', n === index); });
            if (count) count.textContent = String(index + 1).padStart(2, '0');
        };
        var play = function () {
            clearInterval(timer);
            if (!paused && !hovering) timer = setInterval(function () { show(index + 1); }, 6500);
            playback.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
            pauseIcon.hidden = paused;
            playIcon.hidden = !paused;
        };
        var prev = $('[data-hero-prev]', hero), next = $('[data-hero-next]', hero);
        if (prev) prev.addEventListener('click', function () { show(index - 1); play(); });
        if (next) next.addEventListener('click', function () { show(index + 1); play(); });
        dots.forEach(function (d, n) { d.addEventListener('click', function () { show(n); play(); }); });
        playback.addEventListener('click', function () { paused = !paused; hovering = false; play(); });
        hero.addEventListener('mouseenter', function () { hovering = true; play(); });
        hero.addEventListener('mouseleave', function () { hovering = false; play(); });
        show(0); play();
    }

    /* Enquire widget ------------------------------------------------------ */
    var enquiry = $('#enquiry-dialog');
    if (enquiry) {
        var enquiryScript;
        $$('[data-enquiry-open]').forEach(function (button) {
            button.addEventListener('click', function () {
                closeMega(false);
                closeMobileMenu(false);
                enquiry.showModal();
                if (enquiryScript) return;

                enquiryScript = document.createElement('script');
                enquiryScript.src = 'https://widgets.nopaperforms.com/emwgts.js';
                enquiryScript.async = true;
                enquiryScript.addEventListener('error', function () {
                    enquiryScript.remove();
                    enquiryScript = null;
                });
                document.body.append(enquiryScript);
            });
        });
        enquiry.addEventListener('click', function (event) {
            if (event.target === enquiry) {
                var bounds = enquiry.getBoundingClientRect();
                if (event.clientX < bounds.left || event.clientX > bounds.right ||
                    event.clientY < bounds.top || event.clientY > bounds.bottom) enquiry.close();
            }
        });
    }

    var contactTools = $('.contact-tools');
    if (contactTools) {
        document.addEventListener('click', function (event) {
            if (!contactTools.contains(event.target)) contactTools.open = false;
        });
        contactTools.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && contactTools.open) {
                contactTools.open = false;
                $('summary', contactTools).focus();
            }
        });
    }

    /* Horizontal rail ----------------------------------------------------- */
    $$('[data-rail]').forEach(function (wrap) {
        var track = $('[data-rail-track]', wrap);
        var step = function (dir) { track.scrollBy({ left: dir * Math.min(track.clientWidth * .8, 380), behavior: 'smooth' }); };
        var p = $('[data-rail-prev]', wrap), n = $('[data-rail-next]', wrap);
        if (p) p.addEventListener('click', function () { step(-1); });
        if (n) n.addEventListener('click', function () { step(1); });
    });

    /* Gallery filter ------------------------------------------------------ */
    var filters = $$('[data-filter]');
    if (filters.length) {
        var blocks = $$('[data-cat]');
        var apply = function (cat) {
            filters.forEach(function (f) { f.classList.toggle('is-active', f.getAttribute('data-filter') === cat); });
            blocks.forEach(function (b) { b.hidden = !(cat === 'all' || b.getAttribute('data-cat') === cat); });
        };
        filters.forEach(function (f) { f.addEventListener('click', function () { apply(f.getAttribute('data-filter')); }); });
    }

    /* Lightbox ------------------------------------------------------------ */
    var box = $('[data-lightbox]');
    if (box) {
        var big = $('img', box);
        $$('[data-zoom]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                e.preventDefault();
                big.src = a.getAttribute('href');
                box.classList.add('is-open');
            });
        });
        var close = function () { box.classList.remove('is-open'); big.removeAttribute('src'); };
        box.addEventListener('click', close);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    }

    /* Reveal on scroll ---------------------------------------------------- */
    var items = $$('[data-reveal]');
    if ('IntersectionObserver' in window && items.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); } });
        }, { threshold: .12 });
        items.forEach(function (i) { io.observe(i); });
    } else {
        items.forEach(function (i) { i.classList.add('is-visible'); });
    }
})();
