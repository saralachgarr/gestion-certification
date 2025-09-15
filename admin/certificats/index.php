<?php
session_start();

// Vérification de session admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

require_once '../../db.php'; // Assurez-vous que ce chemin est correct

try {
    // Exemple : sélection de colonnes spécifiques
    $stmt = $pdo->prepare("
        SELECT id, nom, numero_certificat, type_certificat, specialite, date_obtention 
        FROM certificats
        ORDER BY date_obtention DESC
    ");
    $stmt->execute();
    $certificats = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur lors de la récupération des certificats : " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des Certificats | MIAGE Casablanca</title>
    <link rel="icon" type="image/png" href="../../images/logo10.png">

    <style>
     @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

:root {
    --bg-color: #f0f2f5;
    --primary-color: #0c4d8e;
    --secondary-color: #083b6e;
    --card-bg: #fff;
    --hover-bg: #e8f1fc;
    --action-success: #0a8f47;
    --action-danger: #d63031;
    --text-color: #333;
    --shadow-color: rgba(0, 0, 0, 0.1);
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg-color);
    color: var(--text-color);
    margin: 0;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

h1 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 30px;
    font-weight: 600;
}

a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

a:hover {
    text-decoration: underline;
    color: var(--secondary-color);
}

table {
    width: 90%;
    border-collapse: collapse;
    background: var(--card-bg);
    box-shadow: 0 4px 10px var(--shadow-color);
    margin-bottom: 20px;
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 15px;
    text-align: left;
}

th {
    background: var(--primary-color);
    color: #fff;
    font-weight: 600;
}

tr:nth-child(even) {
    background: var(--hover-bg);
}

tr:hover {
    background: #d0e4fb;
    transition: background 0.3s ease;
}

.actions a {
    display: inline-block;
    margin-right: 10px;
    padding: 6px 12px;
    border-radius: 5px;
    transition: background 0.3s ease, transform 0.2s ease;
    font-weight: 500;
}

.actions a:first-child {
    background: var(--action-success);
    color: white;
}

.actions a:last-child {
    background: var(--action-danger);
    color: white;
}

.actions a:first-child:hover {
    background: #087038;
    transform: translateY(-2px);
}

.actions a:last-child:hover {
    background: #b02424;
    transform: translateY(-2px);
}

.btn {
    display: inline-block;
    background: var(--primary-color);
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s, transform 0.2s;
    margin: 15px 0;
    font-weight: 600;
}

.btn:hover {
    background: var(--secondary-color);
    transform: scale(1.05);
}

/* Responsive Design */
@media (max-width: 768px) {
    table {
        width: 100%;
    }

    th, td {
        padding: 10px;
        font-size: 14px;
    }

    .btn {
        padding: 10px 15px;
        font-size: 14px;
    }
}


    </style>
</head>

<body>

    <h1>Gestion des Certificats</h1>

    <a href="ajouter.php" class="btn">+ Ajouter un certificat</a>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                
                <th>Numéro Certificat</th>
                <th>Type</th>
           
                <th>Spécialité</th>
                <th>Date d'obtention</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    <?php foreach($certificats as $cert): ?>
    <tr>
        <td><?= htmlspecialchars($cert['nom']) ?></td>
     
        <td><?= htmlspecialchars($cert['numero_certificat']) ?></td>
        <td><?= htmlspecialchars($cert['type_certificat']) ?></td>
        <td><?= htmlspecialchars($cert['specialite']) ?></td>
        <td><?= htmlspecialchars($cert['date_obtention']) ?></td>
        <td class="actions">
            <a href="modifier.php?id=<?= $cert['id'] ?>">Modifier</a> | 

            <a href="supprimer.php?id=<?= $cert['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>

    </table>

</body>

</html>
