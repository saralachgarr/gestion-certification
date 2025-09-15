<?php
require_once '../../db.php';
session_start();

$error = "";

// Vérifier si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim(htmlspecialchars($_POST['nom']));
    $numero_certificat = trim(htmlspecialchars($_POST['numero_certificat']));
    $type_certificat = trim(htmlspecialchars($_POST['type_certificat']));
    $specialite = trim(htmlspecialchars($_POST['specialite']));
    $date_obtention = trim(htmlspecialchars($_POST['date_obtention']));

    // Insérer les données dans la table 'certificats'
    $stmt = $pdo->prepare("INSERT INTO certificats (nom, numero_certificat, type_certificat, specialite, date_obtention) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $numero_certificat, $type_certificat, $specialite, $date_obtention]);

    header('Location: index.php');
    exit();
}

// Si on veut modifier un certificat existant
if (isset($_GET['id'])) {
    $certificatStmt = $pdo->prepare("SELECT * FROM certificats WHERE id = ?");
    $certificatStmt->execute([$_GET['id']]);
    $certificat = $certificatStmt->fetch();

    if (!$certificat) {
        $error = "Certificat introuvable.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter ou Modifier un Certificat | MIAGE Casablanca</title>
    <link rel="icon" type="image/png" href="../../images/logo10.png">

    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; padding: 30px; }
        h1 { text-align: center; color: #1e3a8a; }
        form { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px; max-width: 500px; margin: 20px auto; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input[type="text"], input[type="date"] {
            width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 15px; background: #1e3a8a; color: #fff; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #163779; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h1><?= isset($certificat) ? 'Modifier' : 'Ajouter' ?> un Certificat</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <label for="nom">Nom de l'utilisateur</label>
        <input type="text" name="nom" id="nom" value="<?= isset($certificat) ? htmlspecialchars($certificat['nom']) : '' ?>" placeholder="Entrez le nom complet de l'utilisateur" required>

        <label for="numero_certificat">Numéro de Certificat</label>
        <input type="text" name="numero_certificat" id="numero_certificat" value="<?= isset($certificat) ? htmlspecialchars($certificat['numero_certificat']) : '' ?>" required>

        <label for="type_certificat">Type de Certificat</label>
        <input type="text" name="type_certificat" id="type_certificat" value="<?= isset($certificat) ? htmlspecialchars($certificat['type_certificat']) : '' ?>" required>

        <label for="specialite">Spécialité</label>
        <input type="text" name="specialite" id="specialite" value="<?= isset($certificat) ? htmlspecialchars($certificat['specialite']) : '' ?>" required>

        <label for="date_obtention">Date d'obtention</label>
        <input type="date" name="date_obtention" id="date_obtention" value="<?= isset($certificat) ? htmlspecialchars($certificat['date_obtention']) : '' ?>" required>

        <button type="submit" class="btn"><?= isset($certificat) ? 'Modifier' : 'Ajouter' ?></button>
    </form>

    <p style="text-align: center;">
        <a href="index.php" class="btn">← Retour à la liste des certificats</a>
    </p>

</body>
</html>
