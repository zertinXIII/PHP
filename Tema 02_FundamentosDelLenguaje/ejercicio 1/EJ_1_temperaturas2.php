<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Temperaturas</title>
    <!-- Enlazamos el CSS externo -->
    <link rel="stylesheet" href="EJ_1_temperatura.css">
</head>
<body>

    <h2 style="text-align:center;">EJERCICIO 1</h2>
    <h2 style="text-align:center;">Temperaturas de las Cajas</h2>

    <?php
    $temperaturas=array();
    $temperaturas['Caja_1']=array(1,1,2,3,2,1,2,3,3,3,2,1,3,4);
    $temperaturas['Caja_2']=array(0,0,3,2,4,3,2,0,1,2,3,4,2,1);
    $temperaturas['Caja_3']=array(3,1,2,3,5,2,2,0,1,2,3,4,2,1);
    $temperaturas['Caja_4']=array(2,2,2,3,5,2,3,2,0,1,2,3,0,1);
    $temperaturas['Caja_5']=array(0,3,2,3,5,2,3,2,0,1,2,3,0,1);

    // Valores considerados "bajos" (menores que 4)
    $valores_bajos = array(0, 1, 2, 3, 4);

        echo "<table class='maxWidth500'>";
   
    // $nombre_caja = el nombre de la caja (ej. 'Caja_1')
    // $lista_temperaturas = el array con las temperaturas de esa caja
    foreach ($temperaturas as $nombre_caja => $lista_temperaturas) {
       
        echo "<tr>";
        echo "<td class='peach'>$nombre_caja</td>";
       
        // $indice_temp = la posición de la temperatura (0, 1, 2...)
        // $temperatura = el valor numérico de la temperatura actual
        foreach ($lista_temperaturas as $indice_temp => $temperatura) {
           
            // Si la temperatura está en el array de valores bajos, se pinta de amarillo
            if (in_array($temperatura, $valores_bajos, true)) {
                echo "<td class='yellow'>$temperatura</td>";
            }
            // Si no, se pinta de verde (porque supera el límite)
            else {
                echo "<td class='green'>$temperatura</td>";
            }
        }
       
        echo "</tr>";
    }
   
    echo "</table>";
    ?>
</body>
 
 
