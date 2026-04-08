<?php
$host = 'localhost';
$db   = 'sistema_estudiantes'; // Verifica que no tenga espacios
$user = 'root';
$pass = ''; // En XAMPP por defecto va vacío

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
