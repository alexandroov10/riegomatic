<?php

// Dades de la base de dades
$host = "localhost";
$usuari = "root";
$contrasenya = "";
$base_dades = "riegoautomatic";

// Conexió a la base de dades
$conexio = mysqli_connect($host, $usuari, $contrasenya, $base_dades);

// Si la connexió falla, mostra un missatge d'error
if (!$conexio) {
    die("Error de connexió: " . mysqli_connect_error());
}

$missatge = "";

// Accio per controlar el reg manualment
// Si s'ha pressionat un botó per controlar el reg manualment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["accio_manual"])) {
    // Obtenim l'acció seleccionada del formulari
    $accio = $_POST["accio_manual"];
    // Executar el script Python per controlar el reg
    $scriptPath = "C:\\Projecte final sintesi\\scriptcontrolreg.py";
    $comando = "python \"$scriptPath\" $accio";
    // L'script s'executar al cmd
    shell_exec($comando);
    $missatge = "Comanda enviada: $accio";
}

// Configuracio de programació del reg
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["accio_programar"])) {
    $hora = $_POST["hora"];
    $dia = $_POST["dia"];
    // Si s'ha enviat la hora i el dia, inserim a la base de dades
    if ($hora && $dia) {
        // S'insereix la programació a la base de dades
        $sql = "INSERT INTO horari_reg (hora, dia) VALUES (?, ?)";
        //!Revisar
        // Preparar la consulta per evitar injeccions SQL
        $stmt = mysqli_prepare($conexio, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $hora, $dia);

        // Si l'execució de la consulta és correcta, mostrem un missatge d'èxit
        if (mysqli_stmt_execute($stmt)) {
            $missatge = "Hora programada correctament: $hora - $dia";
        }
        // Si hi ha un error, mostrem un missatge d'error 
        else {
            $missatge = "Error al guardar: " . mysqli_error($conexio);
        }
        // Tancar la declaració preparada
        mysqli_stmt_close($stmt);
    } else {
        $missatge = "Falten dades per programar.";
    }
}
// Tanca la connexió a la base de dades
mysqli_close($conexio);
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <link rel="stylesheet" href="regar.css">
    <meta charset="UTF-8">
    <title>Control de Reg</title>
  
</head>
<body>
    
    <h1>Panell de control 🌱</h1>

    <div class="control-manual">
        <h2>Control Manual</h2>
        <form method="post">
            <!-- Botons per controlar el reg manualment -->
            <button class="boto-encendre" type="submit"  name="accio_manual" value="encendre">Encendre Reg ✅</button>
            <button class="boto-apagar" type="submit" name="accio_manual" value="apagar">Apagar Reg 🛑</button>
            <button class="boto-automatic" type="submit" name="accio_manual" value="auto">Mode Automàtic 🤖</button>
        </form>
    </div>

    <!-- Programar reg -->
    <div class="programar-reg">
        <h2>Programar Reg Automàtic</h2>
        <!-- Formulari per programar el reg -->
        <form method="post">
            <label for="hora">A quina hora vols regar?</label>
            <input type="time" name="hora" id="hora" required>
            <label for="dia">Que dia vols:</label>
            <input type="date" name="dia" id="dia" placeholder="2025-05-25 o tots" required>

            <button class="boto-guradar" type="submit" name="accio_programar" value="programar">Guardar Programació</button>
        </form>
        <!-- Taula que mostra les programacions de reg -->
        <h2>Proxmims regs programats 📅</h2>
        <table class="taula-programacio">
            <tr>
                <th>Dia</th>
                <th>Hora</th>
                <th>Acció</th>
            </tr>
            <?php
            // Conexió a la base de dades
            $conexio = mysqli_connect($host, $usuari, $contrasenya, $base_dades);
            if (!$conexio) {
                die("Error de connexió: " . mysqli_connect_error());
            }
            // Configuracio del boto eliminar
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
                $id = $_POST["id"];
                // Eliminar la programació de la base de dades
                $sql = "DELETE FROM horari_reg WHERE id = ?";
                // Preparar la consulta per evitar injeccions SQL
                $stmt = mysqli_prepare($conexio, $sql);
                $stmt->bind_param("i", $id);
                $stmt->execute();
            }
            // Selecciona les últimes 5 programacions de reg
            $sql = "SELECT id, hora, dia FROM horari_reg ORDER BY id DESC LIMIT 5";
            $resultat = $conexio->query($sql);
            // Si hi ha mes de 0 resultats, mostrem les programacions
            if ($resultat->num_rows > 0) {
                while ($fila = $resultat->fetch_assoc()) {
                    // Mostra les programacions en una taula
                    echo "<tr>";
                    echo "<td>" . $fila["dia"] . "</td>";
                    echo "<td>" . $fila["hora"] . "</td>";
                    echo "<td>
                        <form method='post'>
                            <input type='hidden' name='id' value='" . $fila["id"] . "'>
                            <button type='submit' name='eliminar' class='eliminar'>Eliminar</button>
                        </form>
                        </td>";
                    echo "</tr>";
                }
              // Si no hi ha programacions, mostrem un missatge  
            } else {
                echo "<tr><td colspan='2'>No hi ha programacions disponibles.</td></tr>";
            }
            ?>
        </table>
    </div>



    <div class="estadistiques">
        <h2>Estadistiques 📊</h2>
        <?php
        // Conexió a la base de dades
        $conexio = mysqli_connect($host, $usuari, $contrasenya, $base_dades);

        //Verifiquem la connexió
        if ($conexio->connect_error) {
            echo "Error de connexió: " . $conexio->connect_error;
        }
        else {
            //Consulta per obtenir l'última humitat i data
            $sql = "SELECT humetat, data FROM humetat ORDER BY id_lectura DESC LIMIT 1";
            $resultat = $conexio->query($sql);

            // Si hi ha resultats, mostrem l'última humitat i la data
            if ($resultat->num_rows > 0) {
                // Obtenim la fila de resultats
                $fila = $resultat->fetch_assoc();
                // Mostrem l'última humitat i la data
                echo "<h2 class='ultima-humitat'>Última humitat registrada: " . $fila["humetat"] . "%</h2>";
                echo "<h2 class='ultim-registre'>Data del últim registre: " . $fila["data"] . "</h2>";
            }
            else {
                echo "<h2>No hi ha dades de humitat disponibles.</h2>";
            }
            //Tancament de la connexió
            mysqli_close($conexio);
        }
        ?>
        <table class="taula-humetat">
            <tr>
                <th>Data</th>
                <th>Humetat (%)</th>
            </tr>
            <?php
            // Conexió a la base de dades
            $conexio = mysqli_connect($host, $usuari, $contrasenya, $base_dades);
            // Conexió a la base de dades
            $sql = "SELECT data, humetat FROM humetat ORDER BY id_lectura DESC LIMIT 10";
            $resultat = $conexio->query($sql);

            // Mentre hi hagi resultats, mostrem les dades de humetat
            while ($fila = $resultat->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $fila["data"] . "</td>";
                echo "<td>" . $fila["humetat"] . "%</td>";
                echo "</tr>";
            }
            // Tancament de la connexió
            mysqli_close($conexio);
            ?>
        </table>
        <h3>Informacio sobre el reg</h3>
        <table class="historial-reg"> 
            <tr>
                <th>Data d'inici</th>
                <th>Data fi</th>
                <th>Duració</th>
                <?php
                    $conexio = mysqli_connect($host, $usuari, $contrasenya, $base_dades);
                    // Selecciona les últimes 10 entrades del historial de reg
                    $sql = "SELECT data_inici, data_fi, duracio FROM reg ORDER BY id_reg DESC LIMIT 10";
                    $resultat = $conexio->query($sql);
                    // Mentre hi hagi resultats, mostrem les dades del historial de reg
                    while ($fila = $resultat->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $fila["data_inici"] . "</td>";
                        echo "<td>" . $fila["data_fi"] . "</td>";
                        echo "<td>" . $fila["duracio"] . " segons</td>";
                        echo "</tr>";
                    }
                ?>
            </tr>
        </table>

    </div>
    
</body>
</html>