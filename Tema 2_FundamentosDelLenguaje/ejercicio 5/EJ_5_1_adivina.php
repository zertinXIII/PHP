<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la adivinanza</title>
</head>
<body>
    <h1>Resultado</h1>

    <?php
    // 1. Comprobamos que llega el parámetro por GET
    if (isset($_GET['numero'])) { // Si el parámetro 'numero' está presente en la URL

        // 2. Recogemos y limpiamos el número del usuario
        $numeroUsuario = intval($_GET['numero']);

        // 3. El ordenador "piensa" un número aleatorio entre 1 y 100
        $numeroPensado = rand(1, 10);

        // 4. Mostramos ambos números
        echo "<p>Tú has dicho: <strong>$numeroUsuario</strong></p>";
        echo "<p>Yo estaba pensando en: <strong>$numeroPensado</strong></p>";

        // 5. Comparamos
        if ($numeroUsuario === $numeroPensado) {
            echo "<p> ¡Has acertado!</p>";
        } else {
            echo "<p> No has acertado. ¡Inténtalo de nuevo!</p>";
        }

    } else {
        echo "<p>No has enviado ningún número.</p>";
    }
    ?>

    <p><a href="EJ_5_1_adivinanza.html">Volver a jugar</a></p>
</body>
</html>