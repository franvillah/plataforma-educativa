<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "plataforma_educativa_db";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
session_start();
?>