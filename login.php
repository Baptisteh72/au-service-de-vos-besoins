<?php
/* ==========================================================================
   1. INITIALISATION DE LA SESSION & CONNEXION BDD
   ========================================================================== */
session_start();
require_once 'connexion.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$erreur = "";

/* ==========================================================================
   2. TRAITEMENT DU FORMULAIRE DE CONNEXION
   ========================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant  = trim($_POST['identifiant'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (empty($identifiant) || empty($mot_de_passe)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT id, identifiant, mot_de_passe FROM utilisateurs WHERE identifiant = :identifiant");
        $stmt->execute([':identifiant' => $identifiant]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            session_regenerate_id(true);
            
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_nom']  = $user['identifiant'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            // Log NoSQL : Connexion réussie
            enregistrerLogMongo($collectionLogs, $user['identifiant'], 'CONNEXION_REUSSIE');

            header('Location: admin.php');
            exit;
        } else {
            // Log NoSQL : Tentative de connexion échouée (sécurité)
            enregistrerLogMongo($collectionLogs, $identifiant, 'ECHEC_CONNEXION');
            $erreur = "Identifiant ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - SARL Corentin Bazoge</title>
    <link rel="stylesheet" href="asset/css/styles.css">
    <!-- Favicons -->
<link rel="icon" type="image/png" href="img/favicon-96x96.png" sizes="96x96">
<link rel="icon" type="image/svg+xml" href="img/favicon.svg">
<link rel="shortcut icon" href="img/favicon.ico">
<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
<link rel="manifest" href="img/site.webmanifest">
</head>
<body>
    <main class="container" style="max-width: 450px; margin: 5rem auto;">
        <form method="post" class="contact-form">
            <h1 style="text-align: center; color: var(--primary-color); margin-bottom: 1.5rem;">🔒 Espace Admin</h1>
            
            <?php if ($erreur): ?>
                <p style="color: #dc2626; font-weight: 600; margin-bottom: 1rem; text-align: center;">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php endif; ?>

            <div class="form-group">
                <label for="identifiant">Identifiant :</label>
                <input type="text" id="identifiant" name="identifiant" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn-primary btn-submit">Se connecter</button>
            
            <p style="text-align: center; margin-top: 1rem;">
                <a href="index.php" style="color: var(--gray-color); font-size: 0.9rem;">← Retour au site</a>
            </p>
        </form>
    </main>
</body>
</html>