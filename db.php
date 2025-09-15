<?php
$servername = "localhost";  // Use this instead of localhost
$username = "root";
$password = "";
$database = "gestion"; // Make sure it matches your created database

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
try {
    $pdo = new PDO('mysql:host=localhost;dbname=gestion', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
// Check connection
?>
