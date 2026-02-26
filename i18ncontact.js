// ============================================================
//  i18ncontact.js — FR / EN / DE / IT / ES (contact.html)
//  Usage : <script src="i18ncontact.js"></script> avant </body>
// ============================================================

const translations = {

  fr: {
    nav_home:"Accueil", nav_how:"Fonctionnement", nav_simulator:"Simulateur", nav_contact:"Contact", nav_login:"Connexion",
    contact_badge:"Contact", contact_title:"Parlons de votre avenir",
    contact_subtitle:"Nos experts sont à votre disposition pour une étude personnalisée et confidentielle de votre dossier.",
    contact_offices:"Bureaux", contact_phone:"Téléphone",
    label_nom:"Nom", label_prenom:"Prénom", label_email:"Email", label_sujet:"Sujet", label_message:"Message",
    placeholder_nom:"Votre nom", placeholder_prenom:"Votre prénom", placeholder_email:"nom@exemple.com", placeholder_message:"Comment pouvons-nous vous aider ?",
    option_info:"Demande d'informations", option_support:"Support technique", option_rdv:"Prendre rendez-vous",
    btn_send:"Envoyer le message",
    footer_tagline:"La nouvelle ère de l'épargne retraite : simple, performante et transparente.",
    footer_nav:"Navigation", footer_legal:"Légal", footer_mentions:"Mentions légales", footer_privacy:"Confidentialité", footer_cgu:"CGU",
    footer_copy:"© 2026 RetraiteDigitale. Les performances passées ne préjugent pas des performances futures.",
    footer_partners:"Partenaires de confiance :"
  },

  en: {
    nav_home:"Home", nav_how:"How it works", nav_simulator:"Simulator", nav_contact:"Contact", nav_login:"Login",
    contact_badge:"Contact", contact_title:"Let's talk about your future",
    contact_subtitle:"Our experts are available for a personalized and confidential review of your file.",
    contact_offices:"Offices", contact_phone:"Phone",
    label_nom:"Last name", label_prenom:"First name", label_email:"Email", label_sujet:"Subject", label_message:"Message",
    placeholder_nom:"Your last name", placeholder_prenom:"Your first name", placeholder_email:"name@example.com", placeholder_message:"How can we help you?",
    option_info:"Information request", option_support:"Technical support", option_rdv:"Book an appointment",
    btn_send:"Send message",
    footer_tagline:"The new era of retirement savings: simple, efficient and transparent.",
    footer_nav:"Navigation", footer_legal:"Legal", footer_mentions:"Legal notice", footer_privacy:"Privacy policy", footer_cgu:"Terms of use",
    footer_copy:"© 2026 RetraiteDigitale. Past performance is not indicative of future results.",
    footer_partners:"Trusted partners:"
  },

  de: {
    nav_home:"Startseite", nav_how:"Funktionsweise", nav_simulator:"Simulator", nav_contact:"Kontakt", nav_login:"Anmelden",
    contact_badge:"Kontakt", contact_title:"Sprechen wir über Ihre Zukunft",
    contact_subtitle:"Unsere Experten stehen für eine persönliche und vertrauliche Prüfung Ihrer Unterlagen zur Verfügung.",
    contact_offices:"Büros", contact_phone:"Telefon",
    label_nom:"Nachname", label_prenom:"Vorname", label_email:"E-Mail", label_sujet:"Betreff", label_message:"Nachricht",
    placeholder_nom:"Ihr Nachname", placeholder_prenom:"Ihr Vorname", placeholder_email:"name@beispiel.de", placeholder_message:"Wie können wir Ihnen helfen?",
    option_info:"Informationsanfrage", option_support:"Technischer Support", option_rdv:"Termin vereinbaren",
    btn_send:"Nachricht senden",
    footer_tagline:"Die neue Ära der Altersvorsorge: einfach, leistungsstark und transparent.",
    footer_nav:"Navigation", footer_legal:"Rechtliches", footer_mentions:"Impressum", footer_privacy:"Datenschutz", footer_cgu:"Nutzungsbedingungen",
    footer_copy:"© 2026 RetraiteDigitale. Vergangene Leistungen sind kein Indikator für zukünftige Ergebnisse.",
    footer_partners:"Vertrauenspartner:"
  },

  it: {
    nav_home:"Home", nav_how:"Come funziona", nav_simulator:"Simulatore", nav_contact:"Contatto", nav_login:"Accedi",
    contact_badge:"Contatto", contact_title:"Parliamo del tuo futuro",
    contact_subtitle:"I nostri esperti sono a vostra disposizione per uno studio personalizzato e riservato del vostro dossier.",
    contact_offices:"Uffici", contact_phone:"Telefono",
    label_nom:"Cognome", label_prenom:"Nome", label_email:"E-mail", label_sujet:"Oggetto", label_message:"Messaggio",
    placeholder_nom:"Il tuo cognome", placeholder_prenom:"Il tuo nome", placeholder_email:"nome@esempio.it", placeholder_message:"Come possiamo aiutarti?",
    option_info:"Richiesta di informazioni", option_support:"Supporto tecnico", option_rdv:"Fissare un appuntamento",
    btn_send:"Invia il messaggio",
    footer_tagline:"La nuova era del risparmio pensionistico: semplice, performante e trasparente.",
    footer_nav:"Navigazione", footer_legal:"Legale", footer_mentions:"Note legali", footer_privacy:"Privacy", footer_cgu:"Termini di utilizzo",
    footer_copy:"© 2026 RetraiteDigitale. I rendimenti passati non sono indicativi di quelli futuri.",
    footer_partners:"Partner di fiducia:"
  },

  es: {
    nav_home:"Inicio", nav_how:"Cómo funciona", nav_simulator:"Simulador", nav_contact:"Contacto", nav_login:"Acceder",
    contact_badge:"Contacto", contact_title:"Hablemos de tu futuro",
    contact_subtitle:"Nuestros expertos están a tu disposición para un estudio personalizado y confidencial de tu expediente.",
    contact_offices:"Oficinas", contact_phone:"Teléfono",
    label_nom:"Apellido", label_prenom:"Nombre", label_email:"Email", label_sujet:"Asunto", label_message:"Mensaje",
    placeholder_nom:"Tu apellido", placeholder_prenom:"Tu nombre", placeholder_email:"nombre@ejemplo.es", placeholder_message:"¿Cómo podemos ayudarte?",
    option_info:"Solicitud de información", option_support:"Soporte técnico", option_rdv:"Concertar una cita",
    btn_send:"Enviar el mensaje",
    footer_tagline:"La nueva era del ahorro para la jubilación: simple, eficiente y transparente.",
    footer_nav:"Navegación", footer_legal:"Legal", footer_mentions:"Aviso legal", footer_privacy:"Privacidad", footer_cgu:"Términos de uso",
    footer_copy:"© 2026 RetraiteDigitale. Los rendimientos pasados no son indicativos de resultados futuros.",
    footer_partners:"Socios de confianza:"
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
  document.querySelectorAll('[data-i18n-option]').forEach(el => {
    const key = el.getAttribute('data-i18n-option');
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
  const saved    = localStorage.getItem('lang');
  const browser  = navigator.language.slice(0, 2);
  const supported = ['fr', 'en', 'de', 'it', 'es'];
  const lang = supported.includes(saved)   ? saved
             : supported.includes(browser) ? browser
             : 'fr';
  setLang(lang);
})();
