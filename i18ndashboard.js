// ============================================================
//  i18ndashboard.js — FR / EN / DE / IT / ES
//  Inclure UNE SEULE FOIS avant </body> dans dashboard.php
//  Supprimer i18n-persist.js — tout est géré ici
// ============================================================

const translations = {

  /* ══════════════ FRANÇAIS ══════════════ */
  fr: {
    // Navigation
    dash_nav_overview : "📊 Vue d'ensemble",
    dash_nav_kyc      : "📂 Dossier KYC",
    dash_nav_settings : "⚙️ Paramètres",

    // Header
    dash_subtitle : "Espace personnel sécurisé",
    dash_logout   : "Déconnexion",

    // Cartes info
    dash_age       : "Âge",
    dash_years     : "ans",
    dash_residence : "Résidence",
    dash_gender    : "Sexe",
    dash_status    : "Statut",

    // Contrat
    dash_contract_title    : "Votre contrat AER est prêt",
    dash_contract_subtitle : "Téléchargez votre certificat d'adhésion officiel au format PDF.",
    dash_contract_btn      : "📄 Voir mon contrat",

    // Graphique
    dash_chart_title : "PROJECTION DE VOTRE ÉPARGNE RETRAITE",

    // KYC — onglet
    kyc_title    : "📁 Dossier de conformité KYC",
    kyc_subtitle : "Envoyez les 4 documents pour activer votre compte.",

    // KYC — documents
    kyc_id           : "🪪 Pièce d'Identité",
    kyc_id_hint      : "CNI, Passeport ou Titre de séjour",
    kyc_id_btn       : "Envoyer l'ID",

    kyc_address      : "🏠 Justificatif de Domicile",
    kyc_address_hint : "Facture de moins de 3 mois",
    kyc_address_btn  : "Envoyer le justificatif",

    kyc_income       : "💰 Justificatif de Revenus",
    kyc_income_hint  : "Fiche de paie ou Avis d'imposition",
    kyc_income_btn   : "Envoyer les revenus",

    kyc_other        : "📎 Autres pièces",
    kyc_other_hint   : "Documents complémentaires",
    kyc_other_btn    : "Envoyer le document",

    // Paramètres
    params_email : "Email :",
    params_date  : "Date d'adhésion :",
  },

  /* ══════════════ ENGLISH ══════════════ */
  en: {
    dash_nav_overview : "📊 Overview",
    dash_nav_kyc      : "📂 KYC File",
    dash_nav_settings : "⚙️ Settings",

    dash_subtitle : "Secure personal space",
    dash_logout   : "Logout",

    dash_age       : "Age",
    dash_years     : "years",
    dash_residence : "Residence",
    dash_gender    : "Gender",
    dash_status    : "Status",

    dash_contract_title    : "Your AER contract is ready",
    dash_contract_subtitle : "Download your official membership certificate in PDF format.",
    dash_contract_btn      : "📄 View my contract",

    dash_chart_title : "YOUR RETIREMENT SAVINGS PROJECTION",

    kyc_title    : "📁 KYC Compliance File",
    kyc_subtitle : "Upload all 4 documents to activate your account.",

    kyc_id           : "🪪 Identity Document",
    kyc_id_hint      : "National ID, Passport or Residence permit",
    kyc_id_btn       : "Send ID",

    kyc_address      : "🏠 Proof of Address",
    kyc_address_hint : "Bill less than 3 months old",
    kyc_address_btn  : "Send address proof",

    kyc_income       : "💰 Proof of Income",
    kyc_income_hint  : "Payslip or Tax assessment",
    kyc_income_btn   : "Send income proof",

    kyc_other        : "📎 Other documents",
    kyc_other_hint   : "Additional supporting documents",
    kyc_other_btn    : "Send document",

    params_email : "Email:",
    params_date  : "Membership date:",
  },

  /* ══════════════ DEUTSCH ══════════════ */
  de: {
    dash_nav_overview : "📊 Übersicht",
    dash_nav_kyc      : "📂 KYC-Akte",
    dash_nav_settings : "⚙️ Einstellungen",

    dash_subtitle : "Persönlicher sicherer Bereich",
    dash_logout   : "Abmelden",

    dash_age       : "Alter",
    dash_years     : "Jahre",
    dash_residence : "Wohnsitz",
    dash_gender    : "Geschlecht",
    dash_status    : "Status",

    dash_contract_title    : "Ihr AER-Vertrag ist bereit",
    dash_contract_subtitle : "Laden Sie Ihr offizielles Mitgliedszertifikat im PDF-Format herunter.",
    dash_contract_btn      : "📄 Meinen Vertrag ansehen",

    dash_chart_title : "PROJEKTION IHRER ALTERSVORSORGE",

    kyc_title    : "📁 KYC-Compliance-Akte",
    kyc_subtitle : "Laden Sie alle 4 Dokumente hoch, um Ihr Konto zu aktivieren.",

    kyc_id           : "🪪 Ausweisdokument",
    kyc_id_hint      : "Personalausweis, Reisepass oder Aufenthaltstitel",
    kyc_id_btn       : "Ausweis senden",

    kyc_address      : "🏠 Wohnsitznachweis",
    kyc_address_hint : "Rechnung nicht älter als 3 Monate",
    kyc_address_btn  : "Adressnachweis senden",

    kyc_income       : "💰 Einkommensnachweis",
    kyc_income_hint  : "Gehaltsabrechnung oder Steuerbescheid",
    kyc_income_btn   : "Einkommensnachweis senden",

    kyc_other        : "📎 Weitere Dokumente",
    kyc_other_hint   : "Ergänzende Unterlagen",
    kyc_other_btn    : "Dokument senden",

    params_email : "E-Mail:",
    params_date  : "Beitrittsdatum:",
  },

  /* ══════════════ ITALIANO ══════════════ */
  it: {
    dash_nav_overview : "📊 Panoramica",
    dash_nav_kyc      : "📂 Fascicolo KYC",
    dash_nav_settings : "⚙️ Impostazioni",

    dash_subtitle : "Spazio personale sicuro",
    dash_logout   : "Disconnettersi",

    dash_age       : "Età",
    dash_years     : "anni",
    dash_residence : "Residenza",
    dash_gender    : "Sesso",
    dash_status    : "Stato",

    dash_contract_title    : "Il tuo contratto AER è pronto",
    dash_contract_subtitle : "Scarica il certificato di adesione ufficiale in formato PDF.",
    dash_contract_btn      : "📄 Vedere il mio contratto",

    dash_chart_title : "PROIEZIONE DEL TUO RISPARMIO PENSIONISTICO",

    kyc_title    : "📁 Fascicolo di conformità KYC",
    kyc_subtitle : "Carica tutti i 4 documenti per attivare il tuo account.",

    kyc_id           : "🪪 Documento d'identità",
    kyc_id_hint      : "Carta d'identità, Passaporto o Permesso di soggiorno",
    kyc_id_btn       : "Invia documento d'identità",

    kyc_address      : "🏠 Prova di residenza",
    kyc_address_hint : "Bolletta di meno di 3 mesi",
    kyc_address_btn  : "Invia prova di residenza",

    kyc_income       : "💰 Prova di reddito",
    kyc_income_hint  : "Busta paga o Avviso di accertamento fiscale",
    kyc_income_btn   : "Invia prova di reddito",

    kyc_other        : "📎 Altri documenti",
    kyc_other_hint   : "Documenti aggiuntivi",
    kyc_other_btn    : "Invia documento",

    params_email : "E-mail:",
    params_date  : "Data di adesione:",
  },

  /* ══════════════ ESPAÑOL ══════════════ */
  es: {
    dash_nav_overview : "📊 Resumen",
    dash_nav_kyc      : "📂 Expediente KYC",
    dash_nav_settings : "⚙️ Ajustes",

    dash_subtitle : "Espacio personal seguro",
    dash_logout   : "Cerrar sesión",

    dash_age       : "Edad",
    dash_years     : "años",
    dash_residence : "Residencia",
    dash_gender    : "Sexo",
    dash_status    : "Estado",

    dash_contract_title    : "Tu contrato AER está listo",
    dash_contract_subtitle : "Descarga tu certificado de adhesión oficial en formato PDF.",
    dash_contract_btn      : "📄 Ver mi contrato",

    dash_chart_title : "PROYECCIÓN DE TU AHORRO PARA LA JUBILACIÓN",

    kyc_title    : "📁 Expediente de conformidad KYC",
    kyc_subtitle : "Sube los 4 documentos para activar tu cuenta.",

    kyc_id           : "🪪 Documento de identidad",
    kyc_id_hint      : "DNI, Pasaporte o Permiso de residencia",
    kyc_id_btn       : "Enviar documento de identidad",

    kyc_address      : "🏠 Justificante de domicilio",
    kyc_address_hint : "Factura de menos de 3 meses",
    kyc_address_btn  : "Enviar justificante de domicilio",

    kyc_income       : "💰 Justificante de ingresos",
    kyc_income_hint  : "Nómina o Declaración de la renta",
    kyc_income_btn   : "Enviar justificante de ingresos",

    kyc_other        : "📎 Otros documentos",
    kyc_other_hint   : "Documentos adicionales",
    kyc_other_btn    : "Enviar documento",

    params_email : "Email:",
    params_date  : "Fecha de adhesión:",
  }

};

/* ─────────────────────────────────────────
   Applique les traductions dans le DOM
───────────────────────────────────────── */
function applyTranslations(lang) {
  const dict = translations[lang];
  if (!dict) return;

  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (dict[key] !== undefined) el.textContent = dict[key];
  });

  document.documentElement.lang = lang;
}

/* ─────────────────────────────────────────
   Change la langue + sauvegarde
───────────────────────────────────────── */
function setLang(lang) {
  localStorage.setItem('lang', lang);
  applyTranslations(lang);

  document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.lang === lang);
  });
}

/* ─────────────────────────────────────────
   Initialisation au chargement de la page
───────────────────────────────────────── */
(function init() {
  const supported = ['fr', 'en', 'de', 'it', 'es'];
  const saved     = localStorage.getItem('lang');
  const browser   = (navigator.language || navigator.userLanguage || 'fr').slice(0, 2);

  const lang = supported.includes(saved)   ? saved
             : supported.includes(browser) ? browser
             : 'fr';

  setLang(lang);
})();
