<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nombre) || empty($email) || empty($password)) {
        echo "Error: Todos los campos son obligatorios.";
        $conn->close();
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: El email no es válido.";
        $conn->close();
        exit();
    }
    if (strlen($password) < 6) {
        echo "Error: La contraseña debe tener al menos 6 caracteres.";
        $conn->close();
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $hashed_password);

    if ($stmt->execute()) {
        header("Location: login.html");
        exit();  
    } else {
        echo "Error al registrar usuario: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Acceso no autorizado. <a href='index.html'>Volver al inicio</a>";
}

$conn->close();
?>
