/* ═══════════════════════════════════════════════
   accueil.js — AER Services
   ═══════════════════════════════════════════════ */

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


/* ── 2. REVEAL AU SCROLL ── */
const reveals = document.querySelectorAll('.reveal');
reveals.forEach(el => el.classList.add('hidden'));

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.remove('hidden');
            entry.target.classList.add('active');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

reveals.forEach(el => observer.observe(el));


/* ── 3. FAQ ACCORDION ── */
document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
        const item = q.parentElement;
        const isOpen = item.classList.contains('active');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
        if (!isOpen) item.classList.add('active');
    });
});


/* ── 4. EFFET TYPING HERO ── */
const typingEl = document.getElementById('typing');
if (typingEl) {
    const words = ['demain', 'sereinement', 'en confiance', "avec l'avenir"];
    let wi = 0, ci = 0, deleting = false;

    function type() {
        const word = words[wi];
        typingEl.textContent = deleting ? word.slice(0, ci--) : word.slice(0, ci++);

        let delay = deleting ? 60 : 100;
        if (!deleting && ci > word.length)  { delay = 1800; deleting = true; }
        if  (deleting && ci < 0)            { deleting = false; wi = (wi + 1) % words.length; ci = 0; delay = 400; }

        setTimeout(type, delay);
    }
    type();
}


/* ── 5. FORMULAIRE AVIS ── */
const form = document.querySelector('.styled-form');
if (form) {
    form.addEventListener('submit', e => {
        e.preventDefault();
        const name = document.getElementById('name')?.value.trim();
        const msg  = document.getElementById('message')?.value.trim();
        const rating = form.querySelector('input[name="rating"]:checked')?.value;

        if (!name || !msg) return alert('Merci de remplir tous les champs.');

        const stars = '⭐'.repeat(parseInt(rating || 5));
        const rail  = document.querySelector('.vertical-rail');
        if (rail) {
            const card = document.createElement('div');
            card.className = 'review-card';
            card.innerHTML = `<div class="stars">${stars}</div><p>${msg}</p><span class="user">— ${name}</span>`;
            rail.prepend(card);
        }
        form.reset();
    });
}
