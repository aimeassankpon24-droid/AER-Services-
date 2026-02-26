// ============================================================
//  i18nsignup.js — FR / EN / DE / IT / ES (signup.php)
//  Usage : <script src="i18nsignup.js"></script> avant </body>
// ============================================================

const translations = {

  fr: {
    signup_title:"Créer un", signup_title_span:"Compte AER",
    label_nom:"Nom", label_prenom:"Prénom", label_email:"Email professionnel",
    label_sexe:"Sexe", label_age:"Âge", label_pays:"Pays de résidence",
    label_password:"Mot de passe", label_confirm:"Confirmer mot de passe",
    opt_sexe:"Choisir...", opt_age:"Âge...", opt_pays:"Sélectionnez votre pays",
    rule_len:"8 caractères", rule_upp:"1 Majuscule", rule_num:"1 Chiffre", rule_spe:"1 Symbole",
    btn_submit:"Créer mon compte",
    alert_weak:"Mot de passe trop faible !", alert_mismatch:"Mots de passe différents !"
  },

  en: {
    signup_title:"Create an", signup_title_span:"AER Account",
    label_nom:"Last name", label_prenom:"First name", label_email:"Professional email",
    label_sexe:"Gender", label_age:"Age", label_pays:"Country of residence",
    label_password:"Password", label_confirm:"Confirm password",
    opt_sexe:"Choose...", opt_age:"Age...", opt_pays:"Select your country",
    rule_len:"8 characters", rule_upp:"1 Uppercase", rule_num:"1 Number", rule_spe:"1 Symbol",
    btn_submit:"Create my account",
    alert_weak:"Password too weak!", alert_mismatch:"Passwords do not match!"
  },

  de: {
    signup_title:"Konto", signup_title_span:"AER erstellen",
    label_nom:"Nachname", label_prenom:"Vorname", label_email:"Geschäftliche E-Mail",
    label_sexe:"Geschlecht", label_age:"Alter", label_pays:"Wohnsitzland",
    label_password:"Passwort", label_confirm:"Passwort bestätigen",
    opt_sexe:"Wählen...", opt_age:"Alter...", opt_pays:"Land auswählen",
    rule_len:"8 Zeichen", rule_upp:"1 Großbuchstabe", rule_num:"1 Zahl", rule_spe:"1 Symbol",
    btn_submit:"Mein Konto erstellen",
    alert_weak:"Passwort zu schwach!", alert_mismatch:"Passwörter stimmen nicht überein!"
  },

  it: {
    signup_title:"Crea un", signup_title_span:"Account AER",
    label_nom:"Cognome", label_prenom:"Nome", label_email:"Email professionale",
    label_sexe:"Sesso", label_age:"Età", label_pays:"Paese di residenza",
    label_password:"Password", label_confirm:"Conferma password",
    opt_sexe:"Scegli...", opt_age:"Età...", opt_pays:"Seleziona il tuo paese",
    rule_len:"8 caratteri", rule_upp:"1 Maiuscola", rule_num:"1 Numero", rule_spe:"1 Simbolo",
    btn_submit:"Crea il mio account",
    alert_weak:"Password troppo debole!", alert_mismatch:"Le password non corrispondono!"
  },

  es: {
    signup_title:"Crear una", signup_title_span:"Cuenta AER",
    label_nom:"Apellido", label_prenom:"Nombre", label_email:"Email profesional",
    label_sexe:"Sexo", label_age:"Edad", label_pays:"País de residencia",
    label_password:"Contraseña", label_confirm:"Confirmar contraseña",
    opt_sexe:"Elegir...", opt_age:"Edad...", opt_pays:"Selecciona tu país",
    rule_len:"8 caracteres", rule_upp:"1 Mayúscula", rule_num:"1 Número", rule_spe:"1 Símbolo",
    btn_submit:"Crear mi cuenta",
    alert_weak:"¡Contraseña demasiado débil!", alert_mismatch:"¡Las contraseñas no coinciden!"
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
  window._lang = lang;
}

function setLang(lang) {
  localStorage.setItem('lang', lang);
  applyTranslations(lang);
  document.querySelectorAll('.lang-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.lang === lang);
  });
}

function t(key) {
  const lang = window._lang || 'fr';
  return (translations[lang] && translations[lang][key]) || key;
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
