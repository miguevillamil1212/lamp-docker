<?php
$servername = "db";
$username   = "appuser";
$password   = "User@123";
$database   = "appdb";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión exitosa a la base de datos '$database' con el usuario '$username'.";

$sql = "CREATE TABLE IF NOT EXISTS test_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
)";
if ($conn->query($sql) === TRUE) {
    echo "<br>Tabla 'test_table' lista.";
} else {
    echo "<br>Error creando tabla: " . $conn->error;
}

$conn->close();
?>
