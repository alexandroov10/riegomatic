<?php
header("Content-Type: text/html; charset=UTF-8");

$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "riegoautomatic";

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
   * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        body {
            background-color: green;
            color: white;
            font-family: sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            text-align: center;
        }

        .imagen-esquina {
            position: absolute;
            top: 0;
            left: 0;
            width: 100px;
        }

        .imagen-esquina2 {
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: auto;
        }

        .inicia {
            background-color: #004d00;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #000;
            width: 300px;
            text-align: center;
        }
        .inicia h1 {
            margin-bottom: 20px;
        }
        /* Botons */
        .inicia input[type="text"],
        .inicia input[type="text"],
        .inicia input[type="email"],
        .inicia input[type="number"],
        .inicia input[type="date"],
        .inicia input[type="password"]
         {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }

        .inicia input[type="submit"],
        .inicia input[type="button"] {
            background-color: white;
            color: green;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            margin-right: 10px;
        }

        .inicia input[type="submit"]:hover,
        .inicia input[type="button"]:hover {
            background-color: lightgray;
        }

        .titulo {
            margin-bottom: 30px;
        }

        .buttons-container {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
    </style>
    <title>Document</title>
</head>
<body>
    <h1 class="titulo">Registre</h1>
    <img src="Logotip2.png" alt="Logotip2 " class="imagen-esquina">
    <img src="Logotip2.png" alt="Logotip2 " class="imagen-esquina2">
    <div class="inicia">
        <form action="#" method="post">
            <input type="text" name="nom" placeholder="Nom" required><br>
            <input type="text" name="cognom" placeholder="Cognom" required><br>
            <input type="email" name="email" placeholder="Correu electrònic" required><br>
            <input type="text" maxlength="9" name="telefon" placeholder="Telèfon"  required><br>
            <input type="date" name="data_naixement" placeholder="Data de naixement" required><br>
            <input type="password" name="contrasenya" placeholder="Contrasenya" required><br>
            <div class="buttons-container">
                <input type="submit" value="Envia">

            </div>
        </form>
    </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $cognom = $_POST['cognom'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $data_naixement = $_POST['data_naixement'];
    $contrasenya = $_POST['contrasenya'];

    // Insertar en la base de dades
    $sql = "INSERT INTO registre (nom, cognom, email, telefon, data_naixement, contrasenya) VALUES ('$nom', '$cognom', '$email', '$telefon', '$data_naixement', '$contrasenya')";

    if ($conn->query($sql) === TRUE) {
        echo "Registre correcte";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

