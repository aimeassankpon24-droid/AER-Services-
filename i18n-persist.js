/* ═══════════════════════════════════════════════════
   i18n-persist.js — Persistance de la langue
   À inclure sur TOUTES les pages, AVANT le i18n
   spécifique à chaque page.
   ═══════════════════════════════════════════════════ */

(function () {

    const STORAGE_KEY = 'lang'; // ← même clé que dans i18ndashboard.js et tous vos fichiers i18n

    /* ── 1. Au chargement : appliquer la langue sauvegardée ── */
    document.addEventListener('DOMContentLoaded', function () {
        const savedLang = localStorage.getItem(STORAGE_KEY);
        if (savedLang && typeof setLang === 'function') {
            setLang(savedLang);
        }
    });

    /* ── 2. Intercepte les clics sur tous les boutons de langue ── */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-lang]');
        if (!btn) return;

        const lang = btn.getAttribute('data-lang');
        if (!lang) return;

        localStorage.setItem(STORAGE_KEY, lang); // 💾 Sauvegarde
        if (typeof setLang === 'function') {
            setLang(lang);
        }
    });

})();
