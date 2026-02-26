<?php
session_start();

// --- CONNEXION BDD DIRECTE (LOCALE) ---
$host = 'localhost'; 
$dbname = 'retraite_db'; 
$user = 'root'; 
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $u = $stmt->fetch();
    
    if (!$u) { header("Location: login.php"); exit(); }
} catch (PDOException $e) { 
    die("Erreur de connexion locale : " . $e->getMessage()); 
}

$date_du_jour = date('d/m/Y');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat_AER_<?php echo $u['id'] + 1000; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1a365d; --secondary: #2563eb; --text: #334155; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; padding: 40px 0; color: var(--text); line-height: 1.6; }
        
        .contract-paper { 
            background: white; max-width: 850px; margin: 0 auto; padding: 80px;
            box-shadow: 0 0 50px rgba(0,0,0,0.1); border-top: 10px solid var(--primary);
        }

        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; }
        .logo-img { height: 70px; }
        .doc-info { text-align: right; font-size: 11px; color: #64748b; font-weight: 600; }

        h1 { font-size: 26px; text-align: center; color: var(--primary); margin: 50px 0; text-transform: uppercase; letter-spacing: 2px; }
        
        .section-title { 
            font-weight: 800; font-size: 14px; color: white; background: var(--primary);
            padding: 8px 15px; margin-top: 30px; margin-bottom: 15px; border-radius: 4px;
        }

        .article-text { font-size: 13px; text-align: justify; margin-bottom: 12px; color: #334155; }
        .article-text b { color: var(--primary); }

        .identity-box { 
            background: #f8fafc; padding: 20px; border-radius: 8px; margin: 20px 0;
            display: grid; grid-template-columns: 1fr 1fr; gap: 15px; border: 1px solid #e2e8f0; 
        }
        .info-label { font-size: 10px; color: #64748b; text-transform: uppercase; font-weight: 800; display: block; }
        .info-value { font-size: 13px; font-weight: 600; color: var(--primary); }

        /* Saut de page pour l'impression */
        .page-break { page-break-before: always; margin-top: 50px; }

        .signature-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; margin-top: 40px; padding-top: 20px; }
        .sig-box { border: 1px solid #cbd5e1; height: 120px; margin-top: 10px; background: #fcfcfc; position: relative; }
        .sig-box::after { content: "CADRE RÉSERVÉ À LA SIGNATURE"; position: absolute; bottom: 5px; width: 100%; text-align: center; font-size: 9px; color: #cbd5e1; }

        .no-print { text-align: center; margin-top: 40px; padding-bottom: 40px; }
        .btn-print { background: var(--secondary); color: white; border: none; padding: 15px 40px; border-radius: 50px; cursor: pointer; font-weight: 800; font-size: 16px; box-shadow: 0 10px 15px rgba(37, 99, 235, 0.2); }

        @media print { 
            .no-print { display: none; } 
            body { background: white; padding: 0; } 
            .contract-paper { box-shadow: none; padding: 40px; width: 100%; border-top: none; }
        }
    </style>
</head>
<body>

<div class="contract-paper">
    <div class="header">
        <img src="img/log.png" class="logo-img" alt="AER Logo">
        <div class="doc-info">
            CONTRAT RÉFÉRENCE : AER-2026-<?php echo $u['id'] + 1000; ?><br>
            DATE D'ÉMISSION : <?php echo $date_du_jour; ?>
        </div>
    </div>

    <h1>CONTRAT D’ÉPARGNE RETRAITE</h1>

    <div class="section-title">ARTICLE 1 : IDENTIFICATION DES PARTIES</div>
    <div class="identity-box">
        <div><span class="info-label">Adhérent Titulaire</span><span class="info-value"><?php echo strtoupper(htmlspecialchars($u['nom'])) . " " . htmlspecialchars($u['prenom']); ?></span></div>
        <div><span class="info-label">Pays de Résidence</span><span class="info-value"><?php echo htmlspecialchars($u['pays']); ?></span></div>
        <div><span class="info-label">Identifiant Client</span><span class="info-value">#<?php echo $u['id'] + 1000; ?></span></div>
        <div><span class="info-label">Email de correspondance</span><span class="info-value"><?php echo htmlspecialchars($u['email']); ?></span></div>
    </div>
    <p class="article-text">Le présent contrat est conclu entre <b>Assurance Épargne Retraite (AER)</b>, ci-après dénommée "L'Assureur", et la personne physique identifiée ci-dessus, ci-après dénommée "Le Titulaire".</p>

    <div class="section-title">ARTICLE 2 : OBJET DU CONTRAT</div>
    <p class="article-text">Le présent contrat a pour objet la constitution d’un capital retraite par capitalisation. AER s'engage à gérer les fonds versés par le Titulaire selon les conditions définies afin de lui reverser, au terme du contrat, un capital ou une rente viagère.</p>

    <div class="section-title">ARTICLE 3 : NATURE DU PLAN ET GESTION</div>
    <p class="article-text">Le plan AERRetraite est un contrat d’épargne à long terme. Les fonds sont investis sur des supports financiers sélectionnés pour leur robustesse. L'adhérent bénéficie d'une gestion pilotée visant à optimiser le rendement tout en sécurisant le capital à l'approche de l'âge de la retraite.</p>

    <div class="section-title">ARTICLE 4 : MODALITÉS DE VERSEMENTS</div>
    <p class="article-text">Le Titulaire peut alimenter son compte via :<br>
    - <b>Versements Libres :</b> Montant flexible selon les capacités de l'adhérent.<br>
    - <b>Versements Programmés :</b> Prélèvements mensuels, trimestriels ou annuels.<br>
    - <b>Versements Exceptionnels :</b> Primes ou bonus ponctuels.</p>

    <div class="section-title">ARTICLE 5 : FRAIS DE GESTION ET COMMISSIONS</div>
    <p class="article-text">La structure de frais est établie comme suit :<br>
    - Frais sur versements : <b>2.0%</b> maximum.<br>
    - Frais de gestion administrative : <b>1.5%</b> par an sur l'encours global.<br>
    - Frais d'arbitrage : Offerts pour les deux premiers changements de profil annuels.</p>

    <div class="page-break"></div>
    <div class="section-title">ARTICLE 6 : PROFIL D’INVESTISSEMENT</div>
    <p class="article-text">Le Titulaire choisit initialement un profil de risque. À défaut de choix explicite, le profil <b>"Équilibré"</b> est appliqué par défaut. Ce profil assure une répartition entre supports sécurisés (fonds euros) et supports de croissance (unités de compte).</p>

    <div class="section-title">ARTICLE 7 : PERFORMANCE ET RISQUES FINANCIERS</div>
    <p class="article-text">AER s'efforce de maximiser les rendements. Toutefois, le Titulaire reconnaît avoir été informé que les investissements sur les marchés financiers présentent un risque de fluctuation. Les performances passées ne préjugent pas des résultats futurs.</p>

    <div class="section-title">ARTICLE 8 : DURÉE DU CONTRAT ET ÉCHÉANCE</div>
    <p class="article-text">Le contrat prend effet à la date de signature. Il arrive à échéance lors de la liquidation des droits à la retraite du Titulaire, conformément à la réglementation en vigueur en <b><?php echo htmlspecialchars($u['pays']); ?></b>.</p>

    <div class="section-title">ARTICLE 9 : CONDITIONS DE RETRAIT ANTICIPÉ</div>
    <p class="article-text">Le rachat total ou partiel avant l'échéance est possible dans les cas suivants :<br>
    - Expiration des droits aux allocations chômage.<br>
    - Invalidité de l'adhérent (catégories 2 ou 3).<br>
    - Surendettement ou force majeure reconnue par les autorités.<br>
    - Acquisition de la résidence principale (selon les options souscrites).</p>

    <div class="section-title">ARTICLE 10 : FISCALITÉ APPLICABLE</div>
    <p class="article-text">Le présent contrat bénéficie du cadre fiscal avantageux de l'épargne retraite. La fiscalité appliquée lors des retraits dépend de la résidence fiscale de l'adhérent (<b><?php echo htmlspecialchars($u['pays']); ?></b>). L'adhérent est seul responsable de ses déclarations fiscales locales.</p>

    <div class="section-title">ARTICLE 11 : OBLIGATIONS DU TITULAIRE</div>
    <p class="article-text">Le Titulaire s'engage à fournir des informations sincères et à mettre à jour son dossier (KYC) annuellement. Toute fausse déclaration entraîne la nullité des garanties et la suspension du contrat sans préavis.</p>

    <div class="section-title">ARTICLE 12 : PROTECTION DES DONNÉES (RGPD)</div>
    <p class="article-text">Les données collectées sont nécessaires à la gestion du contrat. Elles sont traitées de manière confidentielle et ne sont jamais cédées à des tiers à des fins commerciales. Le Titulaire dispose d'un droit d'accès et de rectification via son espace client.</p>

    <div class="page-break"></div>
    <div class="section-title">ARTICLE 13 : CONFIDENTIALITÉ DES ÉCHANGES</div>
    <p class="article-text">L'Assureur s'engage à garantir le secret professionnel le plus strict concernant les avoirs, les transactions et la situation patrimoniale du Titulaire.</p>

    <div class="section-title">ARTICLE 14 : RESPONSABILITÉ DE L'ASSUREUR</div>
    <p class="article-text">La responsabilité d'AER est limitée à l'exécution des ordres de gestion et au respect des clauses du présent contrat. Elle ne saurait être tenue pour responsable d'une évolution défavorable de la conjoncture économique mondiale.</p>

    <div class="section-title">ARTICLE 15 : MODIFICATION ET RÉSILIATION</div>
    <p class="article-text">Le Titulaire peut résilier son adhésion par lettre recommandée avec accusé de réception. Des frais de clôture de dossier peuvent s'appliquer si la résiliation intervient moins de 24 mois après l'ouverture.</p>

    <div class="section-title">ARTICLE 16 : DROIT APPLICABLE ET LITIGES</div>
    <p class="article-text">Le présent contrat est régi par le droit international des assurances. En cas de litige, les parties s’engagent à rechercher une solution amiable avant de saisir les juridictions compétentes.</p>

    <div class="section-title">ARTICLE 17 : ACCEPTATION DES CONDITIONS</div>
    <p class="article-text">En validant ce document, le Titulaire reconnaît avoir pris connaissance de l'intégralité des 17 articles et accepte les conditions générales et particulières du plan AERRetraite.</p>

    <div class="signature-grid">
        <div class="sig-block">
            <span class="info-label">L'ADHÉRENT (TITULAIRE)</span>
            <p style="font-size: 11px; font-style: italic; margin-bottom: 5px;">"Lu et approuvé, bon pour accord"</p>
            <div class="sig-box"></div>
        </div>
        <div class="sig-block" style="text-align: right;">
            <span class="info-label">POUR LA DIRECTION AER</span>
            <img src="https://upload.wikimedia.org/wikipedia/commons/f/f8/Signature_de_Zola.png" width="130" style="margin-top: 15px; filter: contrast(1.5);">
            <p style="font-size: 10px; font-weight: 800; color: var(--secondary); margin-top: 5px;">SCELLÉ NUMÉRIQUEMENT LE <?php echo $date_du_jour; ?></p>
        </div>
    </div>
</div>

<div class="no-print">
    <button class="btn-print" onclick="window.print()">📥 GÉNÉRER MON CONTRAT (PDF)</button>
    <p style="margin-top: 25px;">
        <a href="dashboard.php" style="color: #64748b; text-decoration: none; font-weight: 600;">← Revenir à mon tableau de bord</a>
    </p>
</div>

</body>
</html>