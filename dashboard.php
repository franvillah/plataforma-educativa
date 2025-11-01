<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");  
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['user_name']; ?>!</h1>
    <p>Contenido exclusivo para usuarios registrados.</p>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>