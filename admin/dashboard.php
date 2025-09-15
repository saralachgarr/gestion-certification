<?php
require_once '../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Statistiques globales
$totalDiplomes = $pdo->query("SELECT COUNT(*) as total FROM diplome")->fetch(PDO::FETCH_ASSOC)['total'];
$totalCertificats = $pdo->query("SELECT COUNT(*) as total FROM certificats")->fetch(PDO::FETCH_ASSOC)['total'];

// Statistiques par spécialité pour graphiques
$specialitesDiplomes = $pdo->query("SELECT specialite, COUNT(*) as total FROM diplome GROUP BY specialite")->fetchAll(PDO::FETCH_ASSOC);
$specialitesCertificats = $pdo->query("SELECT specialite, COUNT(*) as total FROM certificats GROUP BY specialite")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | MIAGE Casablanca</title>
<link rel="icon" type="image/png" href="../images/logo10.png">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    
    <!-- Lien CDN de Font Awesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <!-- Styles CSS -->
    <style>
/* Importation de Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap');

:root {
    --bg-color: #0a192f;
    --text-color: #f8fafc;
    --primary-color: #3b82f6;
    --secondary-color: #1e40af;
    --card-bg: #112240;
    --sidebar-bg: #172a45;
    --hover-color: #2563eb;
    --shadow: rgba(0, 0, 0, 0.3);
}

body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
    background: var(--bg-color);
    color: var(--text-color);
    display: flex;
    height: 100vh;
}
.logo img {
    height: 65px;
    margin-left: 50px; /* Adjust this value to move it further right */
}
.logo {
    float: right; /* Moves the logo container to the right */
}

.sidebar {
    width: 260px;
    background: var(--sidebar-bg);
    padding: 20px;
    height: 100vh;
    position: fixed;
    transition: 0.3s;
    box-shadow: 4px 0 10px var(--shadow);
}

.sidebar:hover {
    width: 280px;
}

.sidebar h2 {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}

.sidebar a {
    display: flex;
    align-items: center;
    padding: 12px;
    color: white;
    text-decoration: none;
    margin: 8px 0;
    border-radius: 6px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: var(--hover-color);
}

.sidebar a i {
    margin-right: 10px;
}

.main {
    margin-left: 280px;
    padding: 30px;
    width: calc(100% - 280px);
    transition: 0.3s;
}

h1 {
    font-size: 28px;
    font-weight: 600;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: var(--card-bg);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 8px var(--shadow);
    transition: 0.3s;
    transform: scale(1);
}

.card:hover {
    transform: scale(1.05);
}

.card h3 {
    margin: 0;
    font-size: 20px;
    color: var(--primary-color);
}

.card p {
    font-size: 24px;
    font-weight: bold;
    margin-top: 10px;
}

.charts {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 30px;
}

canvas {
    width: 380px !important;
    height: 250px !important;
    background: var(--card-bg);
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 6px var(--shadow);
}

    </style>
</head>

<body>

<div class="sidebar">
<div class="logo">
                <img src="../images/logo10.png" alt="Logo">
            </div>
        <h2>Admin</h2>
        <a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="../user/index.php"><i class="fas fa-home"></i> Accueil</a> <!-- New link added here -->
        <a href="/gestion-certification/admin/diplomes/index.php"><i class="fas fa-graduation-cap"></i> Diplômes</a>
        <a href="/gestion-certification/admin/certificats/index.php"><i class="fas fa-certificate"></i> Certificats</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
   
    </div>
    <!-- Main Content -->
    <div class="main">
        <h1>Tableau de bord</h1>

        <!-- Cartes Statistiques -->
        <div class="cards">
            <div class="card">
                <h3>Total Diplômes</h3>
                <p><?= $totalDiplomes ?></p>
            </div>
            <div class="card">
                <h3>Total Certificats</h3>
                <p><?= $totalCertificats ?></p>
            </div>
           
        </div>

        <!-- Graphiques -->
        <div class="charts">
            <canvas id="diplomesChart"></canvas>
            <canvas id="certificatsChart"></canvas>
        </div>
    </div>

    <!-- Graphiques JS -->
    <script>
        const diplomesData = {
            labels: <?= json_encode(array_column($specialitesDiplomes, 'specialite')) ?>,
            datasets: [{
                label: 'Diplômes par Spécialité',
                data: <?= json_encode(array_column($specialitesDiplomes, 'total')) ?>,
                backgroundColor: ['#1e40af', '#60a5fa', '#2563eb', '#3b82f6', '#93c5fd', '#60a5fa', '#1d4ed8']
            }]
        };

        const certificatsData = {
            labels: <?= json_encode(array_column($specialitesCertificats, 'specialite')) ?>,
            datasets: [{
                label: 'Certificats par Spécialité',
                data: <?= json_encode(array_column($specialitesCertificats, 'total')) ?>,
                backgroundColor: ['#16a34a', '#4ade80', '#22c55e', '#86efac', '#15803d', '#34d399', '#10b981']
            }]
        };

        new Chart(document.getElementById('diplomesChart'), {
            type: 'bar',
            data: diplomesData,
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        new Chart(document.getElementById('certificatsChart'), {
            type: 'bar',
            data: certificatsData,
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>

</body>
</html>
