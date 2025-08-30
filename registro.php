<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "fdb1028.awardspace.net";
$user = "4553822_spidb1056";   
$pass = "dtSgVGN@3cP7Zx?}";       
$dbname = "academiaejercicio";


$conn = new mysqli($host, $user, $pass, $dbname);


if ($conn->connect_error) {
    die(" Conexión fallida: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST['correo']) && !empty($_POST['contrasena'])) {

        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];


        $hash = password_hash($contrasena, PASSWORD_DEFAULT);


        $sql = "INSERT INTO usuarios (correo, contrasena) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die(" Error al preparar la consulta: " . $conn->error);
        }

        $stmt->bind_param("ss", $correo, $hash);

        if ($stmt->execute()) {

            header("Location: indexAcademia.html");
            exit();
        } else {

            die(" Error al registrar usuario: " . $stmt->error);
        }

        $stmt->close();
    } else {
        die(" Debes llenar todos los campos.");
    }
} else {
    die(" Acceso inválido. Solo se permite POST.");
}

$conn->close();
?>