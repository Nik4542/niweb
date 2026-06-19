document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const header = document.querySelector('[data-header]');
    const nav = document.querySelector('[data-nav]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const setupHeroVideo = () => {
        const video = document.querySelector('.hero-bg-video');

        if (!video) {
            return;
        }

        video.defaultMuted = true;
        video.muted = true;
        video.loop = true;
        video.playsInline = true;

        const ensurePlayback = () => {
            if (!video.paused) {
                return;
            }

            video.play().catch(() => {});
        };

        video.addEventListener('loadeddata', ensurePlayback);
        video.addEventListener('canplay', ensurePlayback);
        window.addEventListener('pageshow', ensurePlayback);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                ensurePlayback();
            }
        });

        ensurePlayback();
    };

    const setHeaderState = () => {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        }
    };

    const closeMenu = () => {
        body.classList.remove('nav-open');

        if (navToggle) {
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', 'Menü öffnen');
        }
    };

    setupHeroVideo();
    setHeaderState();
    window.addEventListener('scroll', setHeaderState, { passive: true });

    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const isOpen = body.classList.toggle('nav-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
            navToggle.setAttribute('aria-label', isOpen ? 'Menü schließen' : 'Menü öffnen');
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        document.addEventListener('click', (event) => {
            const clickTarget = event.target;

            if (!body.classList.contains('nav-open')) {
                return;
            }

            if (nav.contains(clickTarget) || navToggle.contains(clickTarget)) {
                return;
            }

            closeMenu();
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');

            if (!href || href === '#') {
                return;
            }

            const target = document.querySelector(href);

            if (!target) {
                return;
            }

            event.preventDefault();
            closeMenu();

            const headerOffset = header ? header.offsetHeight : 0;
            const top = target.getBoundingClientRect().top + window.scrollY - headerOffset - 14;

            window.scrollTo({
                top,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    });

    const revealItems = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.16,
            rootMargin: '0px 0px -8% 0px',
        });

        revealItems.forEach((item) => revealObserver.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const form = document.querySelector('[data-contact-form]');

    if (!form) {
        return;
    }

    const status = form.querySelector('[data-form-status]');
    const submitButton = form.querySelector('button[type="submit"]');
    const initialSubmitText = submitButton ? submitButton.textContent : '';
    const isPreviewForm = form.hasAttribute('data-preview-form');

    const fields = {
        name: {
            minLength: 2,
            message: 'Bitte geben Sie Ihren Namen ein.',
        },
        contact_method: {
            minLength: 3,
            message: 'Bitte geben Sie eine E-Mail-Adresse oder einen Telegram-Namen an.',
        },
        service_type: {
            minLength: 1,
            message: 'Bitte wählen Sie eine gewünschte Leistung aus.',
        },
        message: {
            minLength: 10,
            message: 'Bitte beschreiben Sie Ihr Projekt in mindestens 10 Zeichen.',
        },
    };

    const setStatus = (message, state = '') => {
        if (!status) {
            return;
        }

        status.textContent = message;
        status.classList.remove('is-success', 'is-error');

        if (state) {
            status.classList.add(`is-${state}`);
        }
    };

    const setFieldError = (field, message) => {
        const input = form.elements[field];
        const error = form.querySelector(`[data-error-for="${field}"]`);

        if (!input) {
            return;
        }

        input.classList.toggle('is-invalid', Boolean(message));
        input.setAttribute('aria-invalid', message ? 'true' : 'false');

        if (error) {
            error.textContent = message;
        }
    };

    const validateField = (field) => {
        const rule = fields[field];
        const input = form.elements[field];

        if (!rule || !input) {
            return true;
        }

        const value = String(input.value || '').trim();

        if (value.length < rule.minLength) {
            setFieldError(field, rule.message);
            return false;
        }

        setFieldError(field, '');
        return true;
    };

    Object.keys(fields).forEach((field) => {
        const input = form.elements[field];

        if (!input) {
            return;
        }

        input.addEventListener('input', () => validateField(field));
        input.addEventListener('change', () => validateField(field));
    });

    document.querySelectorAll('[data-contact-channel]').forEach((button) => {
        button.addEventListener('click', () => {
            const contactInput = form.elements.contact_method;
            const channel = button.dataset.contactChannel;

            if (!contactInput || !channel) {
                return;
            }

            contactInput.value = channel === 'E-Mail' ? '' : `${channel}: `;
            contactInput.placeholder = channel === 'E-Mail'
                ? 'name@beispiel.de'
                : `${channel}-Kontakt eintragen`;
            contactInput.focus();
            contactInput.scrollIntoView({
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
                block: 'center',
            });
        });
    });

    document.querySelectorAll('[data-legal-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            const footerNotice = document.querySelector('[data-footer-notice]');
            const label = link.dataset.legalLink;

            if (footerNotice && label) {
                footerNotice.textContent = `${label}: Die vollständigen Angaben werden vor der Veröffentlichung ergänzt.`;
            }
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        setStatus('');

        const isValid = Object.keys(fields).map(validateField).every(Boolean);

        if (!isValid) {
            const firstInvalid = form.querySelector('.is-invalid');
            setStatus('Bitte prüfen Sie die markierten Felder.', 'error');

            if (firstInvalid) {
                firstInvalid.focus();
            }

            return;
        }

        if (isPreviewForm) {
            form.reset();
            setStatus(
                'Vielen Dank! Dies ist eine Vorschau. Die echte Anfragefunktion wird später auf dem PHP-Hosting aktiviert.',
                'success'
            );
            return;
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Wird gesendet...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                },
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok || !result.ok) {
                if (result.errors) {
                    Object.keys(result.errors).forEach((field) => {
                        setFieldError(field, result.errors[field]);
                    });
                }

                throw new Error(result.message || 'Die Anfrage konnte nicht gesendet werden.');
            }

            form.reset();
            setStatus(result.message || 'Vielen Dank. Ihre Anfrage wurde vorbereitet.', 'success');
        } catch (error) {
            setStatus(error.message || 'Die Übermittlung ist derzeit noch nicht verfügbar.', 'error');
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = initialSubmitText;
            }
        }
    });
});
