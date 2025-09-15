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

$stmt = $pdo->prepare("DELETE FROM certificats WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: index.php");
exit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un Certificat | MIAGE Casablanca</title>
    <link rel="icon" type="image/png" href="../../images/logo10.png">

</head>
<body>
    
</body>
</html>