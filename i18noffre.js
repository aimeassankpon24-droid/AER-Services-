// ============================================================
//  i18nsimulateur.js — FR / EN / DE / IT / ES
//  Inclure UNE SEULE FOIS avant </body>
//  Supprimer i18n-persist.js
// ============================================================

const translations = {

  fr: {
    nav_home:"Accueil", nav_how:"Fonctionnement", nav_simulator:"Simulateur",
    nav_contact:"Contact", nav_login:"Connexion",
    sim_badge:"Configuration",
    sim_title:"Simulez votre", sim_title_span:" avenir",
    sim_initial:"Versement initial",
    sim_monthly:"Versement mensuel",
    sim_duration:"Durée du placement",
    sim_years:"ans",
    sim_profile:"Profil de gestion",
    profile_young_short:"Jeune",
    profile_employee_short:"Salarié",
    profile_freelance_short:"Indép.",
    sim_result_label:"Capital projeté à terme",
    sim_invested:"Total versé",
    sim_gains:"Gains générés",
    sim_multiplier_label:"Votre argent a été multiplié par",
    sim_cta:"Ouvrir mon contrat maintenant",
    footer_tagline:"La nouvelle ère de l'épargne retraite : simple, performante et transparente.",
    footer_nav:"Navigation", footer_legal:"Légal",
    footer_mentions:"Mentions légales", footer_privacy:"Confidentialité", footer_cgu:"CGU",
    footer_copy:"© 2026 AER-SERVICES. Les performances passées ne préjugent pas des performances futures.",
    footer_partners:"Partenaires de confiance :",
  },

  en: {
    nav_home:"Home", nav_how:"How it works", nav_simulator:"Simulator",
    nav_contact:"Contact", nav_login:"Login",
    sim_badge:"Configuration",
    sim_title:"Simulate your", sim_title_span:" future",
    sim_initial:"Initial deposit",
    sim_monthly:"Monthly contribution",
    sim_duration:"Investment period",
    sim_years:"years",
    sim_profile:"Management profile",
    profile_young_short:"Young",
    profile_employee_short:"Employee",
    profile_freelance_short:"Self-emp.",
    sim_result_label:"Projected capital at term",
    sim_invested:"Total invested",
    sim_gains:"Generated gains",
    sim_multiplier_label:"Your money was multiplied by",
    sim_cta:"Open my contract now",
    footer_tagline:"The new era of retirement savings: simple, high-performing and transparent.",
    footer_nav:"Navigation", footer_legal:"Legal",
    footer_mentions:"Legal notice", footer_privacy:"Privacy policy", footer_cgu:"Terms of use",
    footer_copy:"© 2026 AER-SERVICES. Past performance is not indicative of future results.",
    footer_partners:"Trusted partners:",
  },

  de: {
    nav_home:"Startseite", nav_how:"So funktioniert es", nav_simulator:"Simulator",
    nav_contact:"Kontakt", nav_login:"Anmelden",
    sim_badge:"Konfiguration",
    sim_title:"Simulieren Sie Ihre", sim_title_span:" Zukunft",
    sim_initial:"Ersteinlage",
    sim_monthly:"Monatliche Einzahlung",
    sim_duration:"Anlagedauer",
    sim_years:"Jahre",
    sim_profile:"Anlageprofil",
    profile_young_short:"Jung",
    profile_employee_short:"Angest.",
    profile_freelance_short:"Selbst.",
    sim_result_label:"Projiziertes Kapital am Ende",
    sim_invested:"Gesamteinlage",
    sim_gains:"Erwirtschaftete Gewinne",
    sim_multiplier_label:"Ihr Geld wurde multipliziert um",
    sim_cta:"Meinen Vertrag jetzt eröffnen",
    footer_tagline:"Die neue Ära der Altersvorsorge: einfach, leistungsstark und transparent.",
    footer_nav:"Navigation", footer_legal:"Rechtliches",
    footer_mentions:"Impressum", footer_privacy:"Datenschutz", footer_cgu:"Nutzungsbedingungen",
    footer_copy:"© 2026 AER-SERVICES. Vergangene Wertentwicklungen sind kein Indikator für zukünftige Ergebnisse.",
    footer_partners:"Vertrauenspartner:",
  },

  it: {
    nav_home:"Home", nav_how:"Come funziona", nav_simulator:"Simulatore",
    nav_contact:"Contatto", nav_login:"Accedi",
    sim_badge:"Configurazione",
    sim_title:"Simula il tuo", sim_title_span:" futuro",
    sim_initial:"Versamento iniziale",
    sim_monthly:"Versamento mensile",
    sim_duration:"Durata del piano",
    sim_years:"anni",
    sim_profile:"Profilo di gestione",
    profile_young_short:"Giovane",
    profile_employee_short:"Dipend.",
    profile_freelance_short:"Autonomo",
    sim_result_label:"Capitale proiettato a termine",
    sim_invested:"Totale versato",
    sim_gains:"Guadagni generati",
    sim_multiplier_label:"Il tuo denaro è stato moltiplicato per",
    sim_cta:"Aprire il mio contratto ora",
    footer_tagline:"La nuova era del risparmio pensionistico: semplice, performante e trasparente.",
    footer_nav:"Navigazione", footer_legal:"Legale",
    footer_mentions:"Note legali", footer_privacy:"Privacy", footer_cgu:"Condizioni d'uso",
    footer_copy:"© 2026 AER-SERVICES. I rendimenti passati non sono indicativi di quelli futuri.",
    footer_partners:"Partner di fiducia:",
  },

  es: {
    nav_home:"Inicio", nav_how:"Cómo funciona", nav_simulator:"Simulador",
    nav_contact:"Contacto", nav_login:"Iniciar sesión",
    sim_badge:"Configuración",
    sim_title:"Simula tu", sim_title_span:" futuro",
    sim_initial:"Aportación inicial",
    sim_monthly:"Aportación mensual",
    sim_duration:"Duración del plan",
    sim_years:"años",
    sim_profile:"Perfil de gestión",
    profile_young_short:"Joven",
    profile_employee_short:"Asalar.",
    profile_freelance_short:"Autón.",
    sim_result_label:"Capital proyectado al vencimiento",
    sim_invested:"Total aportado",
    sim_gains:"Ganancias generadas",
    sim_multiplier_label:"Tu dinero ha sido multiplicado por",
    sim_cta:"Abrir mi contrato ahora",
    footer_tagline:"La nueva era del ahorro para la jubilación: simple, rentable y transparente.",
    footer_nav:"Navegación", footer_legal:"Legal",
    footer_mentions:"Aviso legal", footer_privacy:"Privacidad", footer_cgu:"Condiciones de uso",
    footer_copy:"© 2026 AER-SERVICES. Las rentabilidades pasadas no garantizan las futuras.",
    footer_partners:"Socios de confianza:",
  }
};

function applyTranslations(lang) {
  const dict = translations[lang];
  if (!dict) return;
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (dict[key] !== undefined) el.textContent = dict[key];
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
  const supported = ['fr','en','de','it','es'];
  const saved     = localStorage.getItem('lang');
  const browser   = (navigator.language || 'fr').slice(0,2);
  const lang = supported.includes(saved) ? saved : supported.includes(browser) ? browser : 'fr';
  setLang(lang);
})();
