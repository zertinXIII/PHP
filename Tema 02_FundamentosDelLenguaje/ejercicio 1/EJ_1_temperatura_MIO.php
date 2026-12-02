<?php
$temperaturas = array();
$temperaturas['Caja_1'] = array(1,1,2,3,2,1,2,3,3,3,2,1,3,4);
$temperaturas['Caja_2'] = array(0,0,3,2,4,3,2,0,1,2,3,4,2,1);
$temperaturas['Caja_3'] = array(3,1,2,3,5,2,2,0,1,2,3,4,2,1);
$temperaturas['Caja_4'] = array(2,2,2,3,5,2,3,2,0,1,2,3,0,1);
$temperaturas['Caja_5'] = array(0,3,2,3,5,2,3,2,0,1,2,3,0,1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cajas con temperaturas > 4º</title>
    <link rel="stylesheet" href="EJ_1_temperatura_MIO.css">
</head>
<body>
   <!-- h2: Encabezado de nivel 2 (título secundario de la página) -->
    <h2>Cajas con temperatura superior a 4º</h2>

    <!-- table: Define una tabla que contendrá filas y columnas -->
        <table>

    <!-- tr: Define una FILA (table row) dentro de la tabla -->
    <tr>
        <!-- th: Define una CELDA DE ENCABEZADO (table header). Va en negrita y centrada por defecto -->
        <th>Caja</th>
        <th>Temperaturas registradas</th>
        <th>¿Ha superado los 4º?</th>
    </tr>

    <?php
    // foreach: Recorre el array $temperaturas.
    // En cada iteración, $caja toma la CLAVE (ej: "Caja_1") y $valores toma el VALOR (el array de temperaturas)
    foreach ($temperaturas as $caja => $valores) {

        // $supero: Variable bandera (booleana) que indica si alguna temperatura superó los 4º.
        // Se inicializa en false (aún no sabemos si superó).
        $supero = false;

        // foreach interno: recorre cada temperatura individual dentro del array $valores
        foreach ($valores as $t) {

            // if: condición. Si la temperatura actual $t es mayor que 4...
            if ($t > 4) {
                // ...cambiamos la bandera a true (sí superó los 4º)
                $supero = true;
                // break: rompe el bucle interior. Ya no hace falta seguir comprobando, ya sabemos que superó.
                break;
            }
        }

        // echo: imprime texto en el HTML.
        // Abrimos una nueva fila <tr> para esta caja
        echo "<tr>";

        // Primera celda <td> (table data / dato): muestra el nombre de la caja (ej: "Caja_1")
        echo "<td>$caja</td>";

        // Segunda celda <td>: muestra todas las temperaturas separadas por comas
        // implode(", ", $valores) convierte el array en un string: "1, 1, 2, 3, ..."
        echo "<td>" . implode(", ", $valores) . "</td>";

        // Tercera celda <td>: muestra "Sí" o "No" según la bandera $supero.
        // Operador ternario: (condición ? valor_si_true : valor_si_false)
        // class='alerta' → texto rojo si superó los 4º
        // class='ok'     → texto verde si NO superó los 4º
        echo "<td class='" . ($supero ? "alerta" : "ok") . "'>" . ($supero ? "Sí" : "No") . "</td>";

        // Cerramos la fila <tr>
        echo "</tr>";
    }
    ?>

    </table> <!-- Fin de la tabla -->
</body>
</html>