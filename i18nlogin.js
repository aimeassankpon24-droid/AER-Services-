// ============================================================
//  i18nlogin.js — FR / EN / DE / IT / ES (login.php)
//  Usage : <script src="i18nlogin.js"></script> avant </body>
// ============================================================

const translations = {

  fr: {
    login_badge:"ACCÈS SÉCURISÉ", login_title:"Bon retour", login_title_span:"parmi nous",
    label_email:"Email", label_password:"Mot de passe",
    placeholder_email:"votre@email.com",
    btn_login:"Se connecter", separator:"OU",
    btn_register:"S'inscrire maintenant", link_home:"Retourner à l'accueil"
  },

  en: {
    login_badge:"SECURE ACCESS", login_title:"Welcome", login_title_span:"back",
    label_email:"Email", label_password:"Password",
    placeholder_email:"your@email.com",
    btn_login:"Log in", separator:"OR",
    btn_register:"Register now", link_home:"Back to home"
  },

  de: {
    login_badge:"SICHERER ZUGANG", login_title:"Willkommen", login_title_span:"zurück",
    label_email:"E-Mail", label_password:"Passwort",
    placeholder_email:"ihre@email.de",
    btn_login:"Anmelden", separator:"ODER",
    btn_register:"Jetzt registrieren", link_home:"Zurück zur Startseite"
  },

  it: {
    login_badge:"ACCESSO SICURO", login_title:"Bentornato", login_title_span:"tra noi",
    label_email:"E-mail", label_password:"Password",
    placeholder_email:"tua@email.it",
    btn_login:"Accedi", separator:"OPPURE",
    btn_register:"Iscriviti ora", link_home:"Torna alla home"
  },

  es: {
    login_badge:"ACCESO SEGURO", login_title:"Bienvenido", login_title_span:"de nuevo",
    label_email:"Email", label_password:"Contraseña",
    placeholder_email:"tu@email.es",
    btn_login:"Iniciar sesión", separator:"O",
    btn_register:"Registrarse ahora", link_home:"Volver al inicio"
  }
};

function applyTranslations(lang) {
  const dict = translations[lang];
  if (!dict) return;
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (dict[key] !== undefined) el.textContent = dict[key];
  });
  document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
    const key = el.getAttribute('data-i18n-placeholder');
    if (dict[key] !== undefined) el.placeholder = dict[key];
  });
  document.documentElement.lang = lang;
}

function setLang(lang) {
  localStorage.setItem('lang', lang);
  applyTranslations(lang);
  document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.lang === lang);
  });
}

(function init() {
  const saved    = localStorage.getItem('lang');
  const browser  = navigator.language.slice(0, 2);
  const supported = ['fr', 'en', 'de', 'it', 'es'];
  const lang = supported.includes(saved)   ? saved
             : supported.includes(browser) ? browser
             : 'fr';
  setLang(lang);
})();
