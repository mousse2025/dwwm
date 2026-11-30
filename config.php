<?php
// En local sur XAMPP :
$host = '127.0.0.1';
$db   = 'taches_db';
$user = 'root';
$pass = ''; // Vide par defaut sous XAMPP

// Sur vos deux VMs Vagrant, remplacez par :
// $host = '192.168.56.11';
// $db   = 'taches_db';
// $user = 'admin_remote';
// $pass = 'MotDePasseFort123!';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Erreur de connexion MySQL : ' . htmlspecialchars($e->getMessage()));
}