<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablas de Multiplicar</title>
    <link rel="stylesheet" href="EJ_2_1_multiplicar.css">

<body>
    <h1>Tablas de Multiplicar</h1>
    <div class="contenedor">
    <?php
    // ============================================================
    // ¿QUÉ ES ESTE ARCHIVO?
    // ------------------------------------------------------------
    // Este archivo hace DOS cosas:
    //   1. Comprobar si el usuario ha elegido una tabla de multiplicar.
    //   2. Mostrar la lista de tablas O la tabla elegida.
    //
    // La clave está en una sola pregunta:
    //   "¿Existe el parámetro 'numero' en la URL?"
    // ============================================================


    // ------------------------------------------------------------
    // PASO 1: ¿Qué es $_GET?
    // ------------------------------------------------------------
    // $_GET es un array (una lista) que PHP rellena automáticamente
    // con los datos que llegan por la barra de direcciones del navegador.
    //
    // Ejemplo: si la URL es  ->  index.php?numero=5
    // entonces $_GET["numero"] vale "5".
    //
    // Si la URL es solo  ->  index.php
    // entonces $_GET["numero"] NO EXISTE.
    //
    // ------------------------------------------------------------
    // PASO 2: ¿Qué hace isset()?
    // ------------------------------------------------------------
    // isset() significa "is set" = "¿está puesto?".
    // Devuelve true  si la variable EXISTE y NO es null.
    // Devuelve false si la variable NO existe.
    //
    // Por eso preguntamos: ¿está puesto "numero" en la URL?
    // ------------------------------------------------------------


    // Si "numero" NO está en la URL, mostramos la lista de tablas
    if (!isset($_GET["numero"])) {

        // Recorremos del 1 al 10 para crear 10 enlaces
        for ($i = 1; $i <= 10; $i++) {

            // Cada enlace apunta a la MISMA página (?numero=$i)
            // Cuando el usuario haga clic, la URL cambiará
            // y esta vez SÍ existirá $_GET["numero"].
            echo "<p><a href='?numero=$i'>Tabla $i</a></p>";
        }

    } else {

        // ------------------------------------------------
        // AQUÍ SOLO ENTRAMOS SI EL USUARIO YA ELIGIÓ UNA TABLA
        // ------------------------------------------------

        // Recogemos el valor que viene por la URL.
        // Lo forzamos a número entero con (int) por seguridad.
        // Así, aunque alguien escriba "?numero=hola",
        // se convertirá en 0 y no romperá el código.
        $limite = (int) $_GET["numero"];

        // Recorremos desde 1 hasta el número elegido.
        // Ejemplo: si $limite = 3, mostraremos las tablas del 1, 2 y 3.
        for ($i = 1; $i <= $limite; $i++) {

            // Abrimos una tabla HTML nueva por cada número
            echo "<table class='tabla'>";

            // Cabecera de la tabla: ocupa 2 columnas (colspan='2')
            echo "<tr><th colspan='2'>Tabla del $i</th></tr>";

            // Bucle interior: genera las 10 filas (1 al 10)
            for ($j = 1; $j <= 10; $j++) {

                // Primera celda: la operación (ej: "3 × 4")
                // Segunda celda: el resultado (ej: "12")
                echo "<tr>";
                echo "<td>$i × $j</td>";
                echo "<td>" . ($i * $j) . "</td>";
                echo "</tr>";
            }

            // Cerramos la tabla antes de pasar al siguiente número
            echo "</table>";
        }
    }
    ?>
        </div>
</body> 
</html>