<?php
// Conexión a MySQL (XAMPP)
$servername = "localhost";
$username = "root";
$password = "";
$database = "MercaditoFloresDB";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode([
        "exito" => false,
        "mensaje" => "❌ Error de conexión: " . $conn->connect_error
    ]));
}

// Establecer charset
$conn->set_charset("utf8mb4");
?>
