<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | AER Retraite</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --primary: #2563eb; --success: #22c55e; --text-muted: #94a3b8; --bg: #f8fafc; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; padding: 20px; }
        .card { background: white; width: 100%; max-width: 600px; padding: 40px; border-radius: 32px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin: auto; }

        .lang-switcher { display: flex; justify-content: flex-end; gap: 6px; margin-bottom: 20px; }
        .lang-btn { background: none; border: 1.5px solid #e2e8f0; color: #64748b; padding: 4px 8px; border-radius: 50px; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; transition: all 0.2s; }
        .lang-btn:hover { border-color: var(--primary); color: var(--primary); }
        .lang-btn.active { background: var(--primary); border-color: var(--primary); color: white; }

        h1 { text-align: center; margin-bottom: 30px; font-weight: 800; font-size: 1.8rem; }
        h1 span { color: var(--primary); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }
        label { display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 8px; color: #475569; margin-left: 5px; }
        input, select { width: 100%; padding: 14px; border: 1.5px solid #e2e8f0; border-radius: 14px; font-size: 0.95rem; background: #fdfdfe; transition: 0.3s; font-family: inherit; }
        input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(37,99,235,0.1); }
        .pass-group { position: relative; display: flex; align-items: center; }
        .btn-eye { position: absolute; right: 15px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; }
        .strength-meter { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 10px; padding: 10px; background: #f1f5f9; border-radius: 10px; }
        .rule { font-size: 0.75rem; color: var(--text-muted); display: flex; align-items: center; gap: 5px; }
        .rule.valid { color: var(--success); font-weight: 600; }
        .btn-submit { width: 100%; padding: 18px; background: var(--primary); color: white; border: none; border-radius: 16px; font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        .btn-submit:hover { background: #1d4ed8; transform: translateY(-2px); }
    </style>
</head>
<body>
<div class="card">

    <div class="lang-switcher">
        <button class="lang-btn" data-lang="fr" onclick="setLang('fr')">🇫🇷 FR</button>
        <button class="lang-btn" data-lang="en" onclick="setLang('en')">🇬🇧 EN</button>
        <button class="lang-btn" data-lang="de" onclick="setLang('de')">🇩🇪 DE</button>
        <button class="lang-btn" data-lang="it" onclick="setLang('it')">🇮🇹 IT</button>
        <button class="lang-btn" data-lang="es" onclick="setLang('es')">🇪🇸 ES</button>
    </div>

    <h1>
        <span data-i18n="signup_title">Créer un</span>
        <span data-i18n="signup_title_span"> Compte AER</span>
    </h1>

    <form action="signup_process.php" method="POST" id="regForm">
        <div class="form-grid">

            <div>
                <label data-i18n="label_nom">Nom</label>
                <input type="text" name="nom" placeholder="Ex: DOE" required>
            </div>
            <div>
                <label data-i18n="label_prenom">Prénom</label>
                <input type="text" name="prenom" placeholder="Ex: Jean" required>
            </div>

            <div class="full-width">
                <label data-i18n="label_email">Email professionnel</label>
                <input type="email" name="email" placeholder="jean@exemple.com" required>
            </div>

            <div>
                <label data-i18n="label_sexe">Sexe</label>
                <select name="sexe" required>
                    <option value="" disabled selected data-i18n-option="opt_sexe">Choisir...</option>
                    <option value="Homme">Homme / Male / Mann / Uomo / Hombre</option>
                    <option value="Femme">Femme / Female / Frau / Donna / Mujer</option>
                </select>
            </div>

            <div>
                <label data-i18n="label_age">Âge</label>
                <select name="age" required>
                    <option value="" disabled selected data-i18n-option="opt_age">Âge...</option>
                    <?php for($i=18; $i<=80; $i++) echo "<option value='$i'>$i</option>"; ?>
                </select>
            </div>

            <div class="full-width">
                <label data-i18n="label_pays">Pays de résidence</label>
                <select name="pays" required>
                    <option value="" disabled selected data-i18n-option="opt_pays">Sélectionnez votre pays</option>
                    <?php
                    $pays = ["Afghanistan","Afrique du Sud","Albanie","Algérie","Allemagne","Andorre","Angola","Antigua-et-Barbuda","Arabie Saoudite","Argentine","Arménie","Australie","Autriche","Azerbaïdjan","Bahamas","Bahreïn","Bangladesh","Barbade","Belgique","Belize","Bénin","Bhoutan","Biélorussie","Birmanie","Bolivie","Bosnie-Herzégovine","Botswana","Brésil","Brunei","Bulgarie","Burkina Faso","Burundi","Cambodge","Cameroun","Canada","Cap-Vert","Chili","Chine","Chypre","Colombie","Comores","Congo","Corée du Nord","Corée du Sud","Costa Rica","Côte d'Ivoire","Croatie","Cuba","Danemark","Djibouti","Dominique","Égypte","Émirats Arabes Unis","Équateur","Érythrée","Espagne","Estonie","États-Unis","Éthiopie","Fidji","Finlande","France","Gabon","Gambie","Géorgie","Ghana","Grèce","Grenade","Guatemala","Guinée","Guinée équatoriale","Guinée-Bissau","Guyana","Haïti","Honduras","Hongrie","Inde","Indonésie","Irak","Iran","Irlande","Islande","Israël","Italie","Jamaïque","Japon","Jordanie","Kazakhstan","Kenya","Kirghizistan","Kiribati","Koweït","Laos","Lesotho","Lettonie","Liban","Libéria","Libye","Liechtenstein","Lituanie","Luxembourg","Madagascar","Malaisie","Malawi","Maldives","Mali","Malte","Maroc","Maurice","Mauritanie","Mexique","Moldavie","Monaco","Mongolie","Monténégro","Mozambique","Namibie","Népal","Nicaragua","Niger","Nigeria","Norvège","Nouvelle-Zélande","Oman","Ouganda","Ouzbékistan","Pakistan","Panama","Papouasie-Nouvelle-Guinée","Paraguay","Pays-Bas","Pérou","Philippines","Pologne","Portugal","Qatar","République Centrafricaine","République Démocratique du Congo","République Dominicaine","République Tchèque","Roumanie","Royaume-Uni","Russie","Rwanda","Sénégal","Serbie","Seychelles","Sierra Leone","Singapour","Slovaquie","Slovénie","Somalie","Soudan","Soudan du Sud","Sri Lanka","Suède","Suisse","Suriname","Syrie","Tanzanie","Tchad","Thaïlande","Togo","Tunisie","Turquie","Ukraine","Uruguay","Vanuatu","Vatican","Venezuela","Viêt Nam","Yémen","Zambie","Zimbabwe"];
                    foreach($pays as $p) echo "<option value='$p'>$p</option>";
                    ?>
                </select>
            </div>

            <div class="full-width">
                <label data-i18n="label_password">Mot de passe</label>
                <div class="pass-group">
                    <input type="password" name="password" id="p1" onkeyup="checkStrength()" required>
                    <button type="button" class="btn-eye" onclick="toggle('p1', this)"><i data-lucide="eye"></i></button>
                </div>
                <div class="strength-meter">
                    <div id="len" class="rule">○ <span data-i18n="rule_len">8 caractères</span></div>
                    <div id="upp" class="rule">○ <span data-i18n="rule_upp">1 Majuscule</span></div>
                    <div id="num" class="rule">○ <span data-i18n="rule_num">1 Chiffre</span></div>
                    <div id="spe" class="rule">○ <span data-i18n="rule_spe">1 Symbole</span></div>
                </div>
            </div>

            <div class="full-width">
                <label data-i18n="label_confirm">Confirmer mot de passe</label>
                <div class="pass-group">
                    <input type="password" name="confirm_password" id="p2" required>
                    <button type="button" class="btn-eye" onclick="toggle('p2', this)"><i data-lucide="eye"></i></button>
                </div>
            </div>

        </div>
        <button type="submit" class="btn-submit" data-i18n="btn_submit">Créer mon compte</button>
    </form>
</div>

<script>
    lucide.createIcons();

    function toggle(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.setAttribute('data-lucide', input.type === 'password' ? 'eye' : 'eye-off');
        lucide.createIcons();
    }

    function checkStrength() {
        const val = document.getElementById('p1').value;
        const rules = { len: val.length >= 8, upp: /[A-Z]/.test(val), num: /[0-9]/.test(val), spe: /[^A-Za-z0-9]/.test(val) };
        for (const [id, ok] of Object.entries(rules)) {
            const el = document.getElementById(id);
            el.className = ok ? 'rule valid' : 'rule';
            el.childNodes[0].textContent = ok ? '● ' : '○ ';
        }
        return Object.values(rules).every(v => v);
    }

    document.getElementById('regForm').onsubmit = function() {
        if (!checkStrength()) { alert(t('alert_weak')); return false; }
        if (document.getElementById('p1').value !== document.getElementById('p2').value) { alert(t('alert_mismatch')); return false; }
    };
</script>
<script src="i18n-persist.js"></script>
<script src="i18nsignup.js"></script>
</body>
</html>
