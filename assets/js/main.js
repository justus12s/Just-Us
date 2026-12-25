/* Just Us — Interactions du site */
(() => {
    'use strict';

    /* ---------- Header au scroll ---------- */
    const header = document.getElementById('site-header');
    const onScroll = () => {
        header.classList.toggle('scrolled', window.scrollY > 20);
        backTop.classList.toggle('show', window.scrollY > 500);
    };
    window.addEventListener('scroll', onScroll, { passive: true });

    /* ---------- Menu mobile ---------- */
    const burger = document.getElementById('burger');
    const nav = document.getElementById('main-nav');

    burger.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        burger.classList.toggle('open', open);
        burger.setAttribute('aria-expanded', open);
    });

    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            nav.classList.remove('open');
            burger.classList.remove('open');
            burger.setAttribute('aria-expanded', 'false');
        });
    });

    /* ---------- Scroll reveal ---------- */
    const revealEls = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => io.observe(el));

    /* ---------- Lien actif dans la navigation ---------- */
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    const navIO = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                navLinks.forEach(link => {
                    link.classList.toggle(
                        'active',
                        link.getAttribute('href') === `#${entry.target.id}`
                    );
                });
            }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    sections.forEach(s => navIO.observe(s));

    /* ---------- Compteurs animés ---------- */
    const statValues = document.querySelectorAll('.stat-value');
    const statIO = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const raw = el.dataset.count || el.textContent;
            const match = raw.match(/^(\d+)(.*)$/);
            if (!match) return;

            const target = parseInt(match[1], 10);
            const suffix = match[2] || '';
            const duration = 1200;
            const start = performance.now();

            const tick = now => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(target * eased) + suffix;
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
            statIO.unobserve(el);
        });
    }, { threshold: 0.5 });
    statValues.forEach(el => statIO.observe(el));

    /* ---------- Bouton retour en haut ---------- */
    const backTop = document.getElementById('back-top');
    backTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ---------- Formulaire de contact ---------- */
    const form = document.getElementById('contact-form');
    const status = document.getElementById('form-status');

    const setError = (field, message) => {
        field.classList.add('invalid');
        status.textContent = message;
        status.className = 'form-status error';
    };

    const clearErrors = () => {
        form.querySelectorAll('.invalid').forEach(el => el.classList.remove('invalid'));
        status.textContent = '';
        status.className = 'form-status';
    };

    form.addEventListener('submit', async e => {
        e.preventDefault();
        clearErrors();

        const nom = form.nom;
        const email = form.email;
        const message = form.message;

        if (nom.value.trim().length < 2) {
            setError(nom, 'Veuillez indiquer votre nom.');
            nom.focus();
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            setError(email, 'Veuillez saisir un email valide.');
            email.focus();
            return;
        }

        if (message.value.trim().length < 10) {
            setError(message, 'Votre message doit contenir au moins 10 caractères.');
            message.focus();
            return;
        }

        const btn = form.querySelector('button[type="submit"]');
        const btnText = btn.querySelector('.btn-text');
        const spinner = btn.querySelector('.btn-spinner');

        btn.disabled = true;
        btnText.textContent = 'Envoi en cours…';
        spinner.hidden = false;

        try {
            const res = await fetch('api/contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    nom: nom.value.trim(),
                    email: email.value.trim(),
                    sujet: form.sujet.value,
                    message: message.value.trim(),
                }),
            });

            const data = await res.json();

            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Une erreur est survenue.');
            }

            status.textContent = 'Merci ! Votre message a bien été envoyé. Nous vous répondrons sous 24h.';
            status.className = 'form-status success';
            form.reset();
        } catch (err) {
            status.textContent = err.message;
            status.className = 'form-status error';
        } finally {
            btn.disabled = false;
            btnText.textContent = 'Envoyer le message';
            spinner.hidden = true;
        }
    });

    /* ---------- Démo hors ligne ---------- */
    const toggle = document.getElementById('net-toggle');
    let offline = false, queue = 0;
    const render = text => {
        document.getElementById('net-queue').textContent = queue;
        document.getElementById('net-sync').textContent = queue === 0;
        document.getElementById('net-state').textContent = text;
        document.querySelector('.hero-card').classList.toggle('offline', offline);
        toggle.textContent = offline ? 'Rétablir le réseau' : 'Couper le réseau';
    };
    toggle.addEventListener('click', () => {
        offline = !offline;
        const sent = queue;
        if (!offline) queue = 0;
        render(offline ? 'Hors ligne. Enregistrez des patients, rien ne sera perdu.'
                       : `De retour en ligne. Fiches envoyées : ${sent}.`);
    });
    document.getElementById('net-add').addEventListener('click', () => {
        if (offline) queue++;
        render(offline ? `Fiche gardée sur l’appareil. En attente : ${queue}.` : 'Fiche envoyée directement.');
    });

    /* ---------- Année dynamique dans le pied de page ---------- */
    const yearSpan = document.querySelector('.footer-bottom p');
    if (yearSpan) {
        yearSpan.innerHTML = yearSpan.innerHTML.replace(
            /©\s*\d{4}/,
            `© ${new Date().getFullYear()}`
        );
    }
})();