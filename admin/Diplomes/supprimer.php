<?php
require_once '../../db.php';
session_start();

$id = $_GET['id'] ?? null;

if ($id) {
    // Supprimer l'utilisateur
    $stmt = $pdo->prepare("DELETE FROM diplome WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Diplôme | MIAGE Casablanca</title>
<link rel="icon" type="image/png" href="../../images/logo10.png">

</head>
<body>
    
</body>
</html>