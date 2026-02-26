<?php
session_start();
$host = 'localhost'; $dbname = 'retraite_db'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch();

    // ── Vérifier les documents KYC envoyés ──
    $stmtDocs = $pdo->prepare("SELECT DISTINCT type_doc FROM documents_kyc WHERE user_id = ?");
    $stmtDocs->execute([$_SESSION['user_id']]);
    $docsEnvoyes = $stmtDocs->fetchAll(PDO::FETCH_COLUMN);

    $typesRequis = ['IDENTITE', 'DOMICILE', 'REVENUS', 'AUTRE'];
    $docsComplets = count(array_intersect($typesRequis, $docsEnvoyes)) === 4;

    // ── Si tous les docs sont là ET statut encore "En attente" → mettre à jour ──
    if ($docsComplets && ($u['statut'] === 'En attente' || empty($u['statut']))) {
        $pdo->prepare("UPDATE utilisateurs SET statut = 'Membre Actif ✅' WHERE id = ?")
            ->execute([$_SESSION['user_id']]);
        $u['statut'] = 'Membre Actif ✅';
    }

    // Compter combien de docs ont été envoyés
    $nbDocs = count($docsEnvoyes);

} catch (PDOException $e) { die("Erreur : " . $e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client | AER</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; display: flex; color: #0f172a; }

        .sidebar { width: 280px; background: #0f172a; color: white; min-height: 100vh; padding: 40px; position: fixed; }
        .nav-item { padding: 15px; border-radius: 12px; cursor: pointer; color: #94a3b8; margin-bottom: 10px; font-weight: 600; transition: 0.3s; }
        .nav-item.active { background: #2563eb; color: white; }

        .lang-switcher { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 30px; }
        .lang-btn { background: none; border: 1.5px solid rgba(255,255,255,0.2); color: #94a3b8; padding: 4px 8px; border-radius: 50px; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; transition: all 0.2s; }
        .lang-btn:hover { border-color: #2563eb; color: white; }
        .lang-btn.active { background: #2563eb; border-color: #2563eb; color: white; }

        .main-content { margin-left: 280px; flex: 1; padding: 40px; position: relative; }
        .user-ids { position: absolute; top: 15px; right: 40px; font-size: 0.75rem; color: #94a3b8; }

        .card { background: white; padding: 25px; border-radius: 24px; border: 1px solid #e2e8f0; margin-bottom: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }

        .content-section { display: none; }
        .content-section.active { display: block; animation: fadeIn 0.4s ease; }

        /* ── STATUT BADGE ── */
        .statut-attente  { color: #f59e0b; font-weight: 800; }
        .statut-actif    { color: #16a34a; font-weight: 800; font-size: 1.1rem; }

        /* ── BARRE DE PROGRESSION KYC ── */
        .kyc-progress-card {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            border: 1.5px solid #bfdbfe;
            border-radius: 20px;
            padding: 20px 25px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .kyc-progress-card.complete {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border-color: #86efac;
        }
        .kyc-circle {
            width: 64px; height: 64px; border-radius: 50%;
            background: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .kyc-info h4 { font-size: 1rem; font-weight: 800; margin-bottom: 6px; }
        .kyc-info p  { font-size: 0.85rem; color: #64748b; margin-bottom: 10px; }
        .progress-track { height: 8px; background: #e2e8f0; border-radius: 99px; overflow: hidden; width: 100%; max-width: 300px; }
        .progress-fill  { height: 100%; border-radius: 99px; background: linear-gradient(90deg, #2563eb, #60a5fa); transition: width 0.8s ease; }
        .kyc-progress-card.complete .progress-fill { background: linear-gradient(90deg, #16a34a, #4ade80); }
        .kyc-steps { display: flex; gap: 8px; margin-top: 8px; }
        .kyc-step { width: 28px; height: 28px; border-radius: 50%; border: 2px solid #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: #94a3b8; background: white; }
        .kyc-step.done { border-color: #16a34a; background: #16a34a; color: white; }

        /* ── UPLOAD BOX ── */
        .kyc-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .upload-box { border: 2px dashed #e2e8f0; padding: 15px; border-radius: 15px; text-align: center; transition: 0.3s; }
        .upload-box:hover { border-color: #2563eb; background: #f0f7ff; }
        .upload-box.sent { border-color: #16a34a; background: #f0fdf4; }
        .upload-box.sent .doc-status { display: block; }
        .doc-status { display: none; color: #16a34a; font-weight: 700; font-size: 0.85rem; margin-top: 6px; }

        .btn-primary { background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; width: 100%; margin-top: 10px; font-family: inherit; font-size: 0.9rem; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="user-ids">
    ID Client: #<?php echo 1000 + $u['id']; ?> | Session: <?php echo session_id(); ?>
</div>

<aside class="sidebar">
    <h2 style="margin-bottom: 40px;">AER<span style="color:#2563eb">Services</span></h2>
    <div class="nav-item active" onclick="showTab('vue', this)" data-i18n="dash_nav_overview">📊 Vue d'ensemble</div>
    <div class="nav-item" onclick="showTab('kyc', this)" data-i18n="dash_nav_kyc">📂 Dossier KYC</div>
    <div class="nav-item" onclick="showTab('params', this)" data-i18n="dash_nav_settings">⚙️ Paramètres</div>
    <div class="lang-switcher">
        <button class="lang-btn" data-lang="fr" onclick="setLang('fr')">🇫🇷 FR</button>
        <button class="lang-btn" data-lang="en" onclick="setLang('en')">🇬🇧 EN</button>
        <button class="lang-btn" data-lang="de" onclick="setLang('de')">🇩🇪 DE</button>
        <button class="lang-btn" data-lang="it" onclick="setLang('it')">🇮🇹 IT</button>
        <button class="lang-btn" data-lang="es" onclick="setLang('es')">🇪🇸 ES</button>
    </div>
</aside>

<main class="main-content">
    <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1>Bonjour, <?php echo htmlspecialchars($u['prenom'] ?? 'Client'); ?> 👋</h1>
            <p style="color: #64748b;" data-i18n="dash_subtitle">Espace personnel sécurisé</p>
        </div>
        <a href="logout.php" style="text-decoration: none; background: #fee2e2; color: #ef4444; padding: 10px 20px; border-radius: 12px; font-weight: 700;" data-i18n="dash_logout">Déconnexion</a>
    </header>

    <!-- VUE D'ENSEMBLE -->
    <section id="vue" class="content-section active">

        <!-- Bannière KYC si incomplet -->
        <?php if (!$docsComplets): ?>
        <div class="kyc-progress-card" style="cursor:pointer;" onclick="showTab('kyc', document.querySelector('[onclick*=kyc]'))">
            <div class="kyc-circle">📋</div>
            <div class="kyc-info" style="flex:1;">
                <h4>Complétez votre dossier KYC</h4>
                <p><?php echo $nbDocs; ?>/4 documents envoyés — votre compte sera activé après validation</p>
                <div class="progress-track">
                    <div class="progress-fill" style="width:<?php echo ($nbDocs/4)*100; ?>%"></div>
                </div>
                <div class="kyc-steps" style="margin-top:10px;">
                    <div class="kyc-step <?php echo in_array('IDENTITE',$docsEnvoyes)?'done':''; ?>">ID</div>
                    <div class="kyc-step <?php echo in_array('DOMICILE',$docsEnvoyes)?'done':''; ?>">🏠</div>
                    <div class="kyc-step <?php echo in_array('REVENUS',$docsEnvoyes)?'done':''; ?>">💰</div>
                    <div class="kyc-step <?php echo in_array('AUTRE',$docsEnvoyes)?'done':''; ?>">📎</div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="kyc-progress-card complete">
            <div class="kyc-circle">🎉</div>
            <div class="kyc-info">
                <h4 style="color:#16a34a;">Dossier KYC complet !</h4>
                <p>Tous vos documents ont été reçus. Votre compte est désormais <strong>actif</strong>.</p>
                <div class="progress-track">
                    <div class="progress-fill" style="width:100%"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid-4">
            <div class="card">
                <h3 data-i18n="dash_age">Âge</h3>
                <p style="font-size:1.8rem; font-weight:800;"><?php echo (int)$u['age']; ?> <span data-i18n="dash_years">ans</span></p>
            </div>
            <div class="card">
                <h3 data-i18n="dash_residence">Résidence</h3>
                <p style="font-size:1.4rem; font-weight:800;"><?php echo htmlspecialchars($u['pays'] ?? 'N/A'); ?></p>
            </div>
            <div class="card">
                <h3 data-i18n="dash_gender">Sexe</h3>
                <p style="font-size:1.8rem; font-weight:800;"><?php echo htmlspecialchars($u['sexe'] ?? 'N/A'); ?></p>
            </div>
            <div class="card">
                <h3 data-i18n="dash_status">Statut</h3>
                <p class="<?php echo $docsComplets ? 'statut-actif' : 'statut-attente'; ?>">
                    <?php echo htmlspecialchars($u['statut'] ?? 'En attente'); ?>
                </p>
            </div>
        </div>

        <div class="card" style="display: flex; justify-content: space-between; align-items: center; border-left: 5px solid #2563eb;">
            <div>
                <h3 style="color: #0f172a;" data-i18n="dash_contract_title">Votre contrat AER est prêt</h3>
                <p style="color: #64748b; font-size: 0.9rem;" data-i18n="dash_contract_subtitle">Téléchargez votre certificat d'adhésion officiel au format PDF.</p>
            </div>
            <a href="page_du_contrat.php" target="_blank" class="btn-primary" style="width: auto; padding: 12px 25px; text-decoration: none; display: flex; align-items: center; gap: 10px;" data-i18n="dash_contract_btn">📄 Voir mon contrat</a>
        </div>

        <div class="card">
            <h3 style="margin-bottom: 20px; color: #64748b;" data-i18n="dash_chart_title">PROJECTION DE VOTRE ÉPARGNE RETRAITE</h3>
            <div style="height: 350px; position: relative;">
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </section>

    <!-- KYC -->
    <section id="kyc" class="content-section">
        <div class="card">
            <h2 data-i18n="kyc_title">📁 Dossier de conformité KYC</h2>
            <p style="color: #64748b;" data-i18n="kyc_subtitle">Envoyez les 4 documents pour activer votre compte.</p>

            <!-- Barre de progression dans l'onglet KYC -->
            <div style="margin: 20px 0; background: #f8fafc; border-radius: 14px; padding: 16px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-weight:700; font-size:0.9rem;">Progression</span>
                    <span style="font-weight:800; color:#2563eb;"><?php echo $nbDocs; ?> / 4 documents</span>
                </div>
                <div class="progress-track" style="max-width:100%;">
                    <div class="progress-fill" style="width:<?php echo ($nbDocs/4)*100; ?>%; <?php echo $docsComplets?'background:linear-gradient(90deg,#16a34a,#4ade80)':''; ?>"></div>
                </div>
            </div>

            <div class="kyc-row">
                <div class="upload-box <?php echo in_array('IDENTITE',$docsEnvoyes)?'sent':''; ?>">
                    <form action="upload_kyc.php" method="POST" enctype="multipart/form-data">
                        <strong data-i18n="kyc_id">🪪 Pièce d'Identité</strong>
                        <p style="font-size: 0.8rem; color:#94a3b8; margin: 5px 0;" data-i18n="kyc_id_hint">CNI, Passeport ou Séjour</p>
                        <span class="doc-status">✅ Document reçu</span>
                        <input type="hidden" name="type_doc" value="IDENTITE">
                        <?php if(!in_array('IDENTITE',$docsEnvoyes)): ?>
                        <input type="file" name="kyc_file" required style="font-size: 0.8rem;">
                        <button type="submit" class="btn-primary" data-i18n="kyc_id_btn">Envoyer l'ID</button>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="upload-box <?php echo in_array('DOMICILE',$docsEnvoyes)?'sent':''; ?>">
                    <form action="upload_kyc.php" method="POST" enctype="multipart/form-data">
                        <strong data-i18n="kyc_address">🏠 Justificatif de Domicile</strong>
                        <p style="font-size: 0.8rem; color:#94a3b8; margin: 5px 0;" data-i18n="kyc_address_hint">Facture &lt; 3 mois</p>
                        <span class="doc-status">✅ Document reçu</span>
                        <input type="hidden" name="type_doc" value="DOMICILE">
                        <?php if(!in_array('DOMICILE',$docsEnvoyes)): ?>
                        <input type="file" name="kyc_file" required style="font-size: 0.8rem;">
                        <button type="submit" class="btn-primary" style="background:#10b981" data-i18n="kyc_address_btn">Envoyer Domicile</button>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="upload-box <?php echo in_array('REVENUS',$docsEnvoyes)?'sent':''; ?>">
                    <form action="upload_kyc.php" method="POST" enctype="multipart/form-data">
                        <strong data-i18n="kyc_income">💰 Justificatif de Revenus</strong>
                        <p style="font-size: 0.8rem; color:#94a3b8; margin: 5px 0;" data-i18n="kyc_income_hint">Fiche de paie ou Avis</p>
                        <span class="doc-status">✅ Document reçu</span>
                        <input type="hidden" name="type_doc" value="REVENUS">
                        <?php if(!in_array('REVENUS',$docsEnvoyes)): ?>
                        <input type="file" name="kyc_file" required style="font-size: 0.8rem;">
                        <button type="submit" class="btn-primary" style="background:#f59e0b" data-i18n="kyc_income_btn">Envoyer Revenus</button>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="upload-box <?php echo in_array('AUTRE',$docsEnvoyes)?'sent':''; ?>">
                    <form action="upload_kyc.php" method="POST" enctype="multipart/form-data">
                        <strong data-i18n="kyc_other">📎 Autres pièces</strong>
                        <p style="font-size: 0.8rem; color:#94a3b8; margin: 5px 0;" data-i18n="kyc_other_hint">Documents complémentaires</p>
                        <span class="doc-status">✅ Document reçu</span>
                        <input type="hidden" name="type_doc" value="AUTRE">
                        <?php if(!in_array('AUTRE',$docsEnvoyes)): ?>
                        <input type="file" name="kyc_file" required style="font-size: 0.8rem;">
                        <button type="submit" class="btn-primary" style="background:#64748b" data-i18n="kyc_other_btn">Envoyer Autre</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- PARAMÈTRES -->
    <section id="params" class="content-section">
        <div class="card">
            <h2 data-i18n="dash_nav_settings">⚙️ Paramètres</h2>
            <div style="margin-top:20px; display:flex; flex-direction:column; gap:12px;">
                <p><strong data-i18n="params_email">Email :</strong> <?php echo htmlspecialchars($u['email']); ?></p>
                <p><strong data-i18n="params_date">Date d'adhésion :</strong> <?php echo $u['date_creation']; ?></p>
                <p><strong>Statut :</strong>
                    <span class="<?php echo $docsComplets ? 'statut-actif' : 'statut-attente'; ?>">
                        <?php echo htmlspecialchars($u['statut'] ?? 'En attente'); ?>
                    </span>
                </p>
            </div>
            <a href="logout.php" style="display:inline-block; margin-top:20px; color:#ef4444; font-weight:700;" data-i18n="dash_logout">Déconnexion du compte</a>
        </div>
    </section>
</main>

<script>
    function showTab(id, el) {
        document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        if (el) el.classList.add('active');
    }
    window.onload = function() {
        const ctx = document.getElementById('myChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['2026', '2031', '2036', '2041', '2046', '2051'],
                    datasets: [{ label: 'Projection Capital (€)', data: [5000, 22000, 58000, 120000, 260000, 500000], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.1)', fill: true, tension: 0.4, borderWidth: 3 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }
    };
</script>
<script src="i18n-persist.js"></script>
<script src="i18ndashboard.js"></script>
</body>
</html>
