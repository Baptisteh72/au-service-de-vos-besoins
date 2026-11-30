<?php
// Fichier modèle : renommer en connexion.php et renseigner vos identifiants

/* ==========================================================================
   1. CONNEXION MYSQL (PDO)
   ========================================================================== */
$host     = 'mysql'; // Ou 'localhost' hors Docker
$dbname   = 'ma_base';
$username = 'root';
$password = 'root_password';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    error_log("Erreur de connexion MySQL : " . $e->getMessage());
    die("Une erreur technique est survenue. Veuillez réessayer plus tard.");
}

/* ==========================================================================
   2. CONNEXION MONGODB (JOURNALISATION / AUDIT)
   ========================================================================== */
$collectionLogs = null;

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $mongoClient    = new MongoDB\Client("mongodb://mongodb:27017");
        $collectionLogs = $mongoClient->au_service_de_vos_besoins->logs_audit;
    } catch (Exception $e) {
        error_log("Erreur de connexion MongoDB : " . $e->getMessage());
    }
}

function enregistrerLogMongo(?object $collection, string $utilisateur, string $action, array $details = []): void {
    if ($collection === null) {
        return;
    }
    try {
        $collection->insertOne([
            'utilisateur' => $utilisateur,
            'action'      => $action,
            'details'     => $details,
            'ip'          => $_SERVER['REMOTE_ADDR'] ?? 'inconnue',
            'date'        => new MongoDB\BSON\UTCDateTime()
        ]);
    } catch (Exception $e) {
        error_log("Erreur d'écriture MongoDB : " . $e->getMessage());
    }
}

/* ==========================================================================
   3. CONFIGURATION SMTP (PHPMAILER)
   ========================================================================== */
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587;
$smtp_user = 'votre-email@exemple.com';
$smtp_pass = 'xxxx xxxx xxxx xxxx'; // Mot de passe d'application
?>