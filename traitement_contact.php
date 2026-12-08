<?php
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'connexion.php';
require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// Récupération et nettoyage des données
$nom       = trim($_POST['nom'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$email     = trim($_POST['email'] ?? '');
$message   = trim($_POST['message'] ?? '');
$rgpd      = isset($_POST['rgpd']);

// Contrôles de validation côté serveur
if (empty($nom) || strlen($nom) < 2) {
    echo json_encode(['success' => false, 'message' => '⚠️ Veuillez renseigner votre nom ou entreprise (2 caractères minimum).']);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => '⚠️ L\'adresse email saisie n\'est pas valide.']);
    exit;
}

if (!empty($telephone) && !preg_match('/^[0-9\s\.\-\+]{10,20}$/', $telephone)) {
    echo json_encode(['success' => false, 'message' => '⚠️ Le numéro de téléphone n\'est pas valide.']);
    exit;
}

if (empty($message) || strlen($message) < 10) {
    echo json_encode(['success' => false, 'message' => '⚠️ Veuillez détailler votre besoin (10 caractères minimum).']);
    exit;
}

if (!$rgpd) {
    echo json_encode(['success' => false, 'message' => '⚠️ Veuillez accepter la politique de confidentialité (RGPD).']);
    exit;
}

try {
    // 1. Insertion sécurisée dans MySQL via requête préparée PDO
    $sql = "INSERT INTO demandes_contact (nom, telephone, email, message) 
            VALUES (:nom, :telephone, :email, :message)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom'       => $nom,
        ':telephone' => $telephone,
        ':email'     => $email,
        ':message'   => $message
    ]);

    // 2. Notification par e-mail via PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $smtp_host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtp_user;
        $mail->Password   = $smtp_pass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $smtp_port;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($smtp_user, 'Site Web - Au Service de Vos Besoins');
        $mail->addAddress($smtp_user);
        $mail->addReplyTo($email, $nom);

        $mail->isHTML(false);
        $mail->Subject = "Nouvelle demande de contact de $nom";
        $mail->Body    = "Nouvelle demande reçue depuis le site :\n\n"
                       . "Nom / Entreprise : $nom\n"
                       . "Téléphone : " . ($telephone ?: 'Non renseigné') . "\n"
                       . "Email : $email\n\n"
                       . "Message :\n$message";

        $mail->send();
    } catch (Exception $e) {
        error_log("Erreur PHPMailer : " . $mail->ErrorInfo);
    }

    echo json_encode([
        'success' => true,
        'message' => '✅ Votre demande a bien été envoyée ! Je vous recontacterai rapidement.'
    ]);

} catch (PDOException $e) {
    error_log("Erreur PDO : " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '❌ Une erreur technique est survenue lors de l\'enregistrement. Veuillez réessayer.'
    ]);
}