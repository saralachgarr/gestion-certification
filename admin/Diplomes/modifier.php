<?php
require_once '../../db.php';
session_start();

// Vérifier si un ID est fourni
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit();
}

// Récupérer le diplôme
$stmt = $pdo->prepare("SELECT * FROM diplome WHERE id = ?");
$stmt->execute([$id]);
$diplome = $stmt->fetch();

if (!$diplome) {
    echo "Diplôme non trouvé.";
    exit();
}

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim(htmlspecialchars($_POST['nom']));
    $numero_diplome = trim(htmlspecialchars($_POST['numero_diplome']));
    $specialite = trim(htmlspecialchars($_POST['specialite']));
    $date_visa = trim(htmlspecialchars($_POST['date_visa']));
    $visa = trim(htmlspecialchars($_POST['visa']));

    // Mise à jour du diplôme
    $stmt = $pdo->prepare("UPDATE diplome SET nom=?, numero_diplome=?, specialite=?, date_visa=?, visa=?  WHERE id=?");
    $stmt->execute([$nom, $numero_diplome, $specialite, $date_visa, $visa, $id]);

    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Diplôme | MIAGE Casablanca</title>
<link rel="icon" type="image/png" href="../../images/logo10.png">

    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: #f0f2f5;
    color: #333;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    flex-direction: column;
}

h2 {
    color: #0a3a69;
    margin-bottom: 20px;
    font-weight: 600;
}

form {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    width: 320px;
}

input[type="text"],
input[type="date"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: border 0.3s ease-in-out;
}

input:focus {
    border-color: #0c4d8e;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    background: #0c4d8e;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    font-size: 16px;
    transition: background 0.3s, transform 0.2s;
}

button:hover {
    background: #083b6e;
    transform: scale(1.05);
}

a {
    display: inline-block;
    margin-top: 15px;
    color: #0c4d8e;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

a:hover {
    text-decoration: underline;
    color: #083b6e;
}

    </style>
</head>
<body>

<h2>Modifier un diplôme</h2>
<form method="POST">
    <input type="text" name="nom" value="<?= htmlspecialchars($diplome['nom']) ?>" required><br>
    <input type="text" name="numero_diplome" value="<?= htmlspecialchars($diplome['numero_diplome']) ?>" required><br>
    <input type="text" name="specialite" value="<?= htmlspecialchars($diplome['specialite']) ?>" required><br>
    <input type="date" name="date_visa" value="<?= htmlspecialchars($diplome['date_visa']) ?>" required><br>
    <input type="text" name="visa" value="<?= htmlspecialchars($diplome['visa']) ?>" required><br>
    <button type="submit">Modifier</button>
</form>
<a href="index.php">← Retour</a>

</body>
</html>
