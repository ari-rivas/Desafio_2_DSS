<?php
session_start();
// Seguridad: Bloqueo si no hay sesión
if (!isset($_SESSION['nombre_estudiante'])) {
    header("Location: login.php");
    exit();
}

// Simulamos las materias inscritas (Información adicional que pide la rúbrica)
$materias = ["Desarrollo Web con Software Interpretado", "Bases de Datos II", "Ingeniería de Software", "Redes de Computadoras"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Estudiante - UDB</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .card { border: 1px solid #0056b3; padding: 20px; border-radius: 8px; background-color: #f9f9f9; }
        h1 { color: #0056b3; }
        ul { list-style-type: square; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Bienvenido(a), <?php echo htmlspecialchars($_SESSION['nombre_estudiante']); ?></h1>
        <p><strong>Último acceso:</strong> <?php echo $_SESSION['ultimo_acceso']; ?></p>
        <hr>
        <h3>Mis Materias Inscritas (Ciclo 01-2024):</h3>
        <ul>
            <?php foreach ($materias as $materia): ?>
                <li><?php echo $materia; ?></li>
            <?php endforeach; ?>
        </ul>
        <br>
        <a href="logout.php" style="color: red; font-weight: bold;">Cerrar Sesión Segura</a>
    </div>
</body>
</html>
