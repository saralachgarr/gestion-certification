<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../../db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// On récupère le certificat avec le JOIN pour avoir le nom de l'utilisateur
$stmt = $pdo->prepare("
    SELECT c.*, u.nom, u.email 
    FROM certificats c 
    INNER JOIN users u ON c.user_id = u.id 
    WHERE c.id = :id
");
$stmt->execute([':id' => $id]);
$certificat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$certificat) {
    echo "Certificat non trouvé.";
    exit();
}

// Ici, pour simplifier, nous générons un contenu texte simulant un PDF.
// Pour une vraie génération de PDF, utiliser une librairie dédiée.
$content = "Certificat de Réussite\n";
$content .= "----------------------------\n";
$content .= "Nom: " . $certificat['nom'] . "\n";
$content .= "Email: " . $certificat['email'] . "\n";
$content .= "Type de Certificat: " . $certificat['type_certificat'] . "\n";
$content .= "Spécialité: " . $certificat['specialite'] . "\n";
$content .= "Mention: " . $certificat['mention'] . "\n";

// Forcer le téléchargement du fichier
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="certificat_' . $certificat['numero_certificat'] . '.txt"');
header('Content-Length: ' . strlen($content));

echo $content;
exit();
