<?php
$host = "localhost";
$user = "root";
$password = "";
$data_base = "riegoautomatic";

$conexio = mysqli_connect($host, $user, $password, $data_base);

if (mysqli_connect_errno()) {
    echo "Error de connexió a la base de dades: " . mysqli_connect_error();
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hora = $_POST['hora'];
}
$query = "INSERT INTO horari_reg (hora) VALUES ('$hora')";

if (mysqli_query($conexio, $query)) {
    echo "Hora registrada correctament.";
} else {
    echo "Error: " . mysqli_error($conexio);
}

mysqli_close($conexio);

?>