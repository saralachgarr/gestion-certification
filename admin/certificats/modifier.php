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

// Récupérer les informations du certificat
$stmt = $pdo->prepare("SELECT * FROM certificats WHERE id = :id");
$stmt->execute([':id' => $id]);
$certificat = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$certificat) {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero_certificat = trim($_POST['numero_certificat'] ?? '');
    $type_certificat = trim($_POST['type_certificat'] ?? '');
    $specialite = trim($_POST['specialite'] ?? '');
    $date_obtention = trim($_POST['date_obtention'] ?? '');

    if (empty($numero_certificat) || empty($type_certificat) || empty($specialite) || empty($date_obtention)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        // Mettre à jour le certificat avec les nouvelles données
        $stmt = $pdo->prepare("UPDATE certificats SET numero_certificat = :numero_certificat, type_certificat = :type_certificat, specialite = :specialite, date_obtention = :date_obtention WHERE id = :id");
        $stmt->execute([
            ':numero_certificat' => $numero_certificat,
            ':type_certificat' => $type_certificat,
            ':specialite' => $specialite,
            ':date_obtention' => $date_obtention,
            ':id' => $id,
        ]);
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Certificat | MIAGE Casablanca</title>
    <link rel="icon" type="image/png" href="../../images/logo10.png">

    <style>
        body { font-family: Arial, sans-serif; 
            background: #f9fafb;
             padding: 30px; 
        }
        h1 { text-align: center; 
            color: #1e3a8a; 
        }
        form { background: #fff;
             padding: 20px; 
             border: 1px solid #ddd;
              border-radius: 8px; 
              max-width: 500px;
               margin: 20px auto; 
        }
        label { display: block;
             margin-top: 15px; 
             font-weight: bold;
         }
        input[type="text"], select {
             width: 100%;
            padding: 8px;
             margin-top: 5px; 
             border: 1px solid #ccc; 
             border-radius: 4px; 
        }
        .btn { 
            display: inline-block;
            margin-top: 20px;
             padding: 10px 15px;
              background: #1e3a8a; 
              color: #fff;
               border: none; 
               border-radius: 5px;
                cursor: pointer;
                 text-decoration: none; 
        }
        .btn:hover { background: #163779;
         }
        .error { color: red;
             text-align: center; 
             margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Modifier le Certificat</h1>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="" method="post">
        <label for="user_id">Utilisateur</label>
        <select name="user_id" id="user_id" required>
            <option value="">-- Choisir un utilisateur --</option>
            <?php foreach ($users as $user): ?>
                <option value="<?= htmlspecialchars($user['id']) ?>" <?= ($user['id'] == $certificat['user_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($user['nom']) ?> - <?= htmlspecialchars($user['email']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="numero_certificat">Numéro de Certificat</label>
        <input type="text" name="numero_certificat" id="numero_certificat" value="<?= htmlspecialchars($certificat['numero_certificat']) ?>" required>

        <label for="type_certificat">Type de Certificat</label>
        <input type="text" name="type_certificat" id="type_certificat" value="<?= htmlspecialchars($certificat['type_certificat']) ?>" required>

        <label for="specialite">Spécialité</label>
        <input type="text" name="specialite" id="specialite" value="<?= htmlspecialchars($certificat['specialite']) ?>" required>

        <label for="date_obtention">Date obtention</label>
        <input type="text" name="date_obtention" id="date_obtention" value="<?= htmlspecialchars($certificat['date_obtention']) ?>" required>

      
        <button type="submit" class="btn">Modifier</button>
    </form>
    <p style="text-align: center;"><a href="index.php" class="btn">← Retour à la liste des certificats</a></p>
</body>
</html>
