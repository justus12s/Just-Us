<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Autoriser uniquement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// Lire les données JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Données invalides.']);
    exit;
}

$nom     = trim($data['nom'] ?? '');
$email   = trim($data['email'] ?? '');
$sujet   = trim($data['sujet'] ?? 'Information');
$message = trim($data['message'] ?? '');

// Validation serveur
$errors = [];
if (mb_strlen($nom) < 2) $errors[] = 'Nom invalide.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
if (mb_strlen($message) < 10) $errors[] = 'Message trop court.';

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Sanitisation
$nom     = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
$email   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$sujet   = htmlspecialchars($sujet, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Journalisation (dossier logs/ à créer, protégé par .htaccess)
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

$entry = [
    'date'    => date('c'),
    'ip'      => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'nom'     => $nom,
    'email'   => $email,
    'sujet'   => $sujet,
    'message' => $message,
];

file_put_contents(
    $logDir . '/contacts.log',
    json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);

// Tentative d'envoi par mail (optionnel : nécessite un serveur SMTP configuré)
$destinataire = 'justusbonou@gmail.com';
$mailSubject  = "[Just Us] {$sujet} — {$nom}";
$mailBody     = "Nom : {$nom}\nEmail : {$email}\nSujet : {$sujet}\n\nMessage :\n{$message}";
$headers      = "From: {$email}\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";

@mail($destinataire, $mailSubject, $mailBody, $headers);

// Réponse succès
echo json_encode([
    'success' => true,
    'message' => 'Message envoyé avec succès.',
]);