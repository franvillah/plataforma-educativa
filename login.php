<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    // Consulta para verificar usuario
    $sql = "SELECT id, nombre, password FROM usuarios WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Login exitoso: guarda en sesión
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['nombre'];
            header("Location: dashboard.php"); 
            exit();
        } else {
            echo "Contraseña incorrecta. <a href='login.html'>Intentar de nuevo</a>";
        }
    } else {
        echo "Usuario no encontrado. <a href='registro.html'>Regístrate</a>";
    }
}
$conn->close();
?>