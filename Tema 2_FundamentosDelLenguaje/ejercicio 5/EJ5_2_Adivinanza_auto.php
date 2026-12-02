<?php
// Inicializamos las variables para que existan siempre
$numeroUsuario     = "";
$numeroPensado     = "";
$resultado         = "";
$mostrar_resultado = false;  // Bandera: ¿ya hay datos?

// Si el formulario se ha enviado por POST...
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $numeroUsuario = (int) $_POST["numero"];   // Recogemos el número del usuario y lo forzamos a entero
    $numeroPensado = rand(1, 10);              // El ordenador "piensa" un número aleatorio entre 1 y 10

    // Comparamos ambos números
    if ($numeroUsuario === $numeroPensado) {
        $resultado = "¡Has acertado!";
    } else {
        $resultado = "No has acertado. ¡Inténtalo de nuevo!";
    }

    $mostrar_resultado = true;                 // Activamos la bandera de resultado
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juego de adivinanza</title>
    <link rel="stylesheet" href="/FORMULARIOS CSS/FORMULARIOS.css">
</head>
<body>

    <?php if (!$mostrar_resultado) { ?>               <!-- Si NO hay datos, mostramos el formulario -->
        <h1>PIENSA UN NÚMERO DEL 1 AL 10</h1>
        <p>Y veremos si aciertas...</p>

        <form action="" method="post">
            <label for="numero">Escribe tu número:</label>
            <input type="number" id="numero" name="numero" min="1" max="10" required>
            <br><br>

            <input type="submit" value="Adivinar">
        </form>

    <?php } else { ?>                                 <!-- Si SÍ hay datos, mostramos el resultado -->
        <h1>Resultado</h1>

        <?php
        // Mostramos el número del usuario y el que había pensado el ordenador
        echo "<p>Tú has dicho: <strong>$numeroUsuario</strong></p>";
        echo "<p>Yo estaba pensando en: <strong>$numeroPensado</strong></p>";

        // Mostramos el mensaje según si acertó o no
        echo "<p>$resultado</p>";
        ?>

        <p><a href="adivinanza.php">← Volver a jugar</a></p>

    <?php } ?>
</body>
</html>