<?php
// Fichier modèle : renommer en connexion.php et renseigner vos identifiants

// 1. Connexion MySQL (Render en prod ou Docker en local)
$host     = getenv('DB_HOST') ?: 'mysql';
$port     = getenv('DB_PORT') ?: '3306';
$dbname   = getenv('DB_NAME') ?: 'ma_base';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: 'root_password';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    error_log("Erreur de connexion MySQL : " . $e->getMessage());
    die("Une erreur technique est survenue. Veuillez réessayer plus tard.");
}

// ==========================================================================
// 2. CONNEXION À LA BASE NOSQL MONGODB (JOURNALISATION / AUDIT)
// ==========================================================================
$collectionLogs = null;
$mongoUri       = getenv('MONGO_URI') ?: 'mongodb://mongodb:27017';
$mongoDbName    = getenv('MONGO_DB') ?: 'au_service_de_vos_besoins';
$mongoUser      = getenv('MONGO_USER') ?: '';
$mongoPass      = getenv('MONGO_PASS') ?: '';

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $mongoOptions = [];
        if ($mongoUser !== '') {
            $mongoOptions['username']   = $mongoUser;
            $mongoOptions['password']   = $mongoPass;
            $mongoOptions['authSource'] = $mongoDbName;
        }
        $mongoClient    = new MongoDB\Client($mongoUri, $mongoOptions);
        $collectionLogs = $mongoClient->$mongoDbName->logs_audit;
    } catch (Exception $e) {
        error_log("Erreur de connexion MongoDB : " . $e->getMessage());
    }
}

function enregistrerLogMongo(?object $collection, string $utilisateur, string $action, array $details = []): void {
    if ($collection === null) return;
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

// 3. Configuration SMTP (PHPMailer)
$smtp_host = 'https://gmail.com';
$smtp_port = 587;
$smtp_user = getenv('SMTP_USER') ?: 'bazogecorentin@gmail.com';
$smtp_pass = getenv('SMTP_PASS') ?: '';
?>