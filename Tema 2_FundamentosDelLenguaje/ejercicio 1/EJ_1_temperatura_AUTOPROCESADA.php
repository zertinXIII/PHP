<?php     
// ============================================================
// DATOS: array asociativo con las cajas y sus temperaturas
// ============================================================
$temperaturas = array();                                // Definimos el array de cajas
$temperaturas['Caja_1'] = array(1,1,2,3,2,1,2,3,3,3,2,1,3,4);   // Temperaturas de la Caja_1
$temperaturas['Caja_2'] = array(0,0,3,2,4,3,2,0,1,2,3,4,2,1);   // Temperaturas de la Caja_2
$temperaturas['Caja_3'] = array(3,1,2,3,5,2,2,0,1,2,3,4,2,1);   // Temperaturas de la Caja_3
$temperaturas['Caja_4'] = array(2,2,2,3,4,2,3,2,0,1,2,3,0,1);   // Temperaturas de la Caja_4
$temperaturas['Caja_5'] = array(0,3,2,3,5,2,3,2,0,1,2,3,0,1);   // Temperaturas de la Caja_5

// ============================================================
// VARIABLES
// ============================================================
$mostrar_resultado = false;   // Bandera: ¿ya tenemos datos?
$lista_superadas   = array(); // Aquí guardaremos las cajas que superan 4º

// ============================================================
// PROCESAMIENTO
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {    // Comprobamos si el formulario se ha enviado

    // foreach externo: recorre cada CAJA del array $temperaturas.
    // En cada vuelta, $nombre_caja recibe la CLAVE (ej: "Caja_1")
    // y $valores recibe el VALOR (el array de temperaturas de esa caja).
    foreach ($temperaturas as $nombre_caja => $valores) {

        $supero = false;  // Por defecto esta caja NO ha superado los 4º

        // foreach interno: recorre cada TEMPERATURA dentro de $valores
        foreach ($valores as $t) {

            if ($t > 4) {       // Si encontramos una temperatura mayor que 4...
                $supero = true;  // ...marcamos que esta caja sí superó
                break;   // break: salimos del bucle interior, ya no hace falta seguir
            }
        }

        if ($supero === true) {    // Si esta caja superó los 4º...
            $lista_superadas[] = $nombre_caja;   // ...la añadimos al array de cajas superadas
        }
    }

    $mostrar_resultado = true;   // Activamos la bandera de resultado
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadena de frío</title>
    <link rel="stylesheet" href="CAJAS.css">             <!-- Enlace al archivo CSS para estilos -->
</head>

<body>

    <?php if (!$mostrar_resultado) { ?>   <!-- Si NO hay datos, mostramos el formulario -->

        <!-- FORMULARIO HTML -->
        <h1>Control de la cadena de frío</h1>            

        <form action="" method="post">  <!-- action="" = se envía a sí mismo (autoprocesado) -->
            <label>Pulsa para comprobar las cajas:</label> 
            <br><br>                                   

            <input type="submit" value="Comprobar cajas"> <!-- Botón que envía el formulario -->
        </form>                                      

        <?php } else { ?>    <!-- Si SÍ hay datos, mostramos el resultado -->

        <h1>Control de la cadena de frío</h1>
        <h2>Cajas que han superado los 4º</h2>

        <?php
        $cuantas = count($lista_superadas);  // Contamos cuántas cajas han superado los 4º
        ?>

        <?php if ($cuantas > 0) { ?>     <!-- Caso 1: hay cajas superadas -->

            <ul>
                <?php
                for ($i = 0; $i < $cuantas; $i++) {      // for: recorremos el array con un contador $i
                    echo "<li>" . $lista_superadas[$i] . "</li>";  // Pintamos cada caja como elemento de lista
                }
                ?>
            </ul>

        <?php } ?>    

        <p><a href="EJ_1_temperatura_AUTOPROCESADA.php">← Volver a comprobar</a></p> <!-- Enlace que recarga la página limpia -->

    <?php } ?>                                           <!-- Fin del if/else principal -->

</body>
</html>