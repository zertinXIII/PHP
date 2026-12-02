<?php
// define(): crea una constante llamada NUMTABLAS con valor 10 (no se puede modificar después)
define("NUMTABLAS", 10); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablas de Multiplicar</title>
    <link rel="stylesheet" href="EJ_2_multiplicar.css">
</head>

<!-- body: contiene todo el contenido visible de la página -->
<body>
    <!-- h1: título principal de la página -->
    <h1>Tablas de Multiplicar</h1>

    <!-- div class="contenedor": caja que agrupa todas las tablas y las organiza con Flexbox -->
    <div class="contenedor">

    <?php
    // for: bucle que se repite desde $i=1 hasta $i=NUMTABLAS (10)
    for ($i = 1; $i <= NUMTABLAS; $i++) {
        // echo: imprime la etiqueta de apertura de la tabla con la clase "tabla"
        echo "<table class='tabla'>";
        // echo: imprime una fila con un encabezado que ocupa 2 columnas (colspan='2')
        echo "<tr><th colspan='2'>Tabla del $i</th></tr>";
        // for: bucle interno que genera las 10 filas de cada tabla (del 1 al 10)
        for ($j = 1; $j <= 10; $j++) {
            // echo: imprime una fila con la operación ($i × $j) y su resultado ($i * $j)
            echo "<tr><td>$i × $j</td><td>" . ($i * $j) . "</td></tr>";
        }
        // echo: cierra la etiqueta de la tabla
        echo "</table>";
    }
    ?>

    </div> <!-- cierra el contenedor de las tablas -->

</body>
</html>