<?php
require 'conexion.php';
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Cifrado obligatorio

    try {
        $sql = "INSERT INTO usuarios (nombre_completo, usuario_correo, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $correo, $pass]);
        $mensaje = "Estudiante registrado con éxito. <a href='login.php'>Ir al Login</a>";
    } catch (PDOException $e) {
        $mensaje = "Error: El correo ya está registrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head><title>Registro de Estudiantes</title></head>
<body>
    <h2>Crear Cuenta de Estudiante</h2>
    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre Completo" required><br><br>
        <input type="email" name="correo" placeholder="Correo Institucional" required><br><br>
        <input type="password" name="password" placeholder="Contraseña" required><br><br>
        <button type="submit">Registrar</button>
    </form>
    <p><?php echo $mensaje; ?></p>
</body>
</html>
