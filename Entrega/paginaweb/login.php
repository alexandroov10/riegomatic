<?php
session_start();

# Base de dades
$host = "localhost";
$usuari = "root";
$contrasenya = "";
$base_dades = "riegoautomatic";

# Conexio base de dades
$conexio = mysqli_connect($host, $usuari, $contrasenya, $base_dades);

if (mysqli_connect_errno()) {
    echo "Error de connexió a la base de dades: " . mysqli_connect_error();
    exit();
}
// Si el formulari s'ha enviat
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["username"];
    $password = $_POST["password"];

    // Comprovar si l'usuari existeix
    $sql = "SELECT * FROM registre WHERE email = '$email'";
    $resultat = mysqli_query($conexio, $sql);

    if (mysqli_num_rows($resultat)== 1) {
        $usuari = mysqli_fetch_assoc($resultat);

        if ($password == $usuari["contrasenya"]) {
            $_SESSION["email"] = $email;
            $_SESSION["nom"] = $usuari["nom"];
            header("Location: control_remot.php");
            exit();
        } else {
            echo "Contrasenya incorrecta";
        }
    } else {
        echo "L'usuari no existeix";
    }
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
        
        .inicia input[type="email"],
        .inicia input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }

        .inicia input[type="submit"],
        .inicia input[type="button"],
        .inicia .registre-btn {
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
        .inicia input[type="button"]:hover,
        .inicia .registre-btn:hover {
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
    
    <img src="Logotip2.png" alt="Logotip2 " class="imagen-esquina">
    <img src="Logotip2.png" alt="Logotip2 " class="imagen-esquina2">
    <div class="inicia">
        <form action="#" method="post">
            <input type="email" name="username" placeholder="Correu electrònic" required><br>
            <input type="password" name="password" placeholder="Contrasenya" required><br>
            <div class="buttons-container">
                <input type="submit" value="Entrar">
                <a href="registre.php">
                    <button type="button" class="registre-btn">Registre</button>
                </a>
            </div>
        </form>
    </div>
</body>
</html>
