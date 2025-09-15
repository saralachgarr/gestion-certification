<?php
session_start();
require_once '../../db.php';

// Récupérer les diplômes
$stmt = $pdo->query("SELECT * FROM diplome");
$diplomes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <title>Liste des Diplômes | MIAGE Casablanca</title>
<link rel="icon" type="image/png" href="../../images/logo10.png">

    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: #f0f2f5;
    color: #333;
    margin: 0;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

h1 {
    text-align: center;
    color: #0a3a69;
    margin-bottom: 30px;
    font-weight: 600;
}

a {
    color: #0c4d8e;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

a:hover {
    text-decoration: underline;
    color: #083b6e;
}

table {
    width: 90%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 15px;
    text-align: left;
}

th {
    background: #0c4d8e;
    color: #fff;
    font-weight: 600;
}

tr:nth-child(even) {
    background: #e8f1fc;
}

tr:hover {
    background: #d0e4fb;
    transition: background 0.3s ease;
}

/* Bouton principal */
.btn {
    display: inline-block;
    background: #0c4d8e;
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s, transform 0.2s;
    margin: 15px 0;
    font-weight: 600;
}

.btn:hover {
    background: #083b6e;
    transform: scale(1.05);
}

/* Actions */
.actions a {
    display: inline-block;
    margin-right: 10px;
    padding: 6px 12px;
    border-radius: 5px;
    transition: background 0.3s ease, transform 0.2s ease;
    font-weight: 500;
}

.actions a:first-child {
    background: #0a8f47;
    color: white;
}

.actions a:last-child {
    background: #d63031;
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

/* Responsive */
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

<h1>Liste des Diplômes</h1>

<a href="ajouter.php" class="btn">+ Ajouter un diplôme</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Numéro du Diplôme</th>
            <th>Spécialité</th>
            <th>Date visa</th>
            <th>visa</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($diplomes as $diplome): ?>
        <tr>
            <td><?= htmlspecialchars($diplome['id']) ?></td>
            <td><?= htmlspecialchars($diplome['nom']) ?></td>
            <td><?= htmlspecialchars($diplome['numero_diplome']) ?></td>
            <td><?= htmlspecialchars($diplome['specialite']) ?></td>
            <td><?= htmlspecialchars($diplome['date_visa']) ?></td>
            <td><?= htmlspecialchars($diplome['visa']) ?></td>
            <td class="actions">
                <a href="modifier.php?id=<?= $diplome['id'] ?>">Modifier</a> |
                <a href="supprimer.php?id=<?= $diplome['id'] ?>" onclick="return confirm('Supprimer ce diplôme ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="../dashboard.php" class="btn">← Retour au Dashboard</a>

</body>
</html>
