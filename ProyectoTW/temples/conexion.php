<?php
// Configuración de la base de datos
$host = "localhost";
$db   = "bd_chamba_ya";
$user = "root";
$pass = "";
$charset = 'utf8mb4';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $conn = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (\PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>