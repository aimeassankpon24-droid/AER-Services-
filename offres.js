// ═══════════════════════════════════════════════════
//  offres.js — AER Services
//  - Hamburger menu mobile
//  - Reveal au scroll
//  - Animation des chiffres (.amount)
// ═══════════════════════════════════════════════════

document.addEventListener('DOMContentLoaded', () => {

    /* ── 1. HAMBURGER MENU ── */
    (function () {
        const navContainer = document.querySelector('.nav-container');
        const navLinks     = document.querySelector('.nav-links');
        if (!navContainer || !navLinks) return;

        const btn = document.createElement('button');
        btn.className = 'hamburger';
        btn.setAttribute('aria-label', 'Menu');
        btn.innerHTML = '<span></span><span></span><span></span>';

        const logo = navContainer.querySelector('.logo');
        if (logo) logo.after(btn);
        else navContainer.prepend(btn);

        btn.addEventListener('click', () => {
            const open = navLinks.classList.toggle('open');
            btn.classList.toggle('open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        });

        navLinks.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                navLinks.classList.remove('open');
                btn.classList.remove('open');
                document.body.style.overflow = '';
            });
        });

        document.addEventListener('click', e => {
            if (!navContainer.contains(e.target) && navLinks.classList.contains('open')) {
                navLinks.classList.remove('open');
                btn.classList.remove('open');
                document.body.style.overflow = '';
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                navLinks.classList.remove('open');
                btn.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    })();


    /* ── 2. REVEAL + ANIMATION NOMBRES ── */
    function animateNumbers() {
        document.querySelectorAll('.amount').forEach(amount => {
            if (amount.classList.contains('animated')) return;
            const target = parseFloat(amount.getAttribute('data-target'));
            if (isNaN(target)) return;
            if (target === 0) {
                amount.innerText = "0%";
                amount.classList.add('animated');
                return;
            }
            let count = 0;
            const totalFrames = 1500 / 20;
            const increment = target / totalFrames;
            const update = () => {
                count += increment;
                if (count < target) {
                    amount.innerText = count.toFixed(1) + "%";
                    setTimeout(update, 20);
                } else {
                    amount.innerText = target.toFixed(1) + "%";
                    amount.classList.add('animated');
                }
            };
            update();
        });
    }

    const reveal = () => {
        document.querySelectorAll('.reveal').forEach(el => {
            const top = el.getBoundingClientRect().top;
            if (top < window.innerHeight - 50) {
                el.classList.add('active');
                if (el.querySelector('.amount')) animateNumbers();
            }
        });
    };

    window.addEventListener('scroll', reveal, { passive: true });
    reveal(); // Lancement immédiat — fix affichage initial
});
