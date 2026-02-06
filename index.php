<?php
$host = "db";
$user = "usuario";
$pass = "password";
$db   = "ejemplo_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Conexión exitosa a MariaDB 🎉</h1>";

$result = $conn->query("SELECT NOW() AS fecha");
$row = $result->fetch_assoc();

echo "<p>Fecha desde la BD: " . $row["fecha"] . "</p>";

$conn->close();
?>
