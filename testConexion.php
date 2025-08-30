<?php
$host = "fdb1028.awardspace.net";
$user = "4553822_spidb1056";   
$pass = "dtSgVGN@3cP7Zx?}";       
$dbname = "academiaejercicio";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
} else {
    echo "✅ Conexión exitosa a la base de datos!";
}
?>