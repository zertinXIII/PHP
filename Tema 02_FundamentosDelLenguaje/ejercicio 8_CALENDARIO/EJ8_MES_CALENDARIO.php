<?php
// ============================================================
// VARIABLES
// ============================================================
$mes  = "";    // Mes escrito por el usuario (vacío al inicio)
$numMes  = 0;  // Número del mes (1-12); lo usaremos con mktime()
$dias = 0;  // Cuántos días tiene el mes
$anio = date("Y"); // Año actual del sistema (ej: 2026)

// ============================================================
// PROCESAMIENTO
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {    // ¿Nos han enviado el campo "mes" por POST?
    $mes = strtolower($_POST["mes"]); // Pasamos a minúsculas para ignorar mayúsculas/minúsculas

    // -------------------------------
    // SWITCH: 
    // -------------------------------
    switch ($mes) {                                     
        case "enero":      
            $numMes = 1;  
            $dias = 31; 
            break; 
        case "febrero":    
            $numMes = 2;  
            $dias = 28; 
            break; 
        case "marzo":      
            $numMes = 3;  
            $dias = 31; 
            break; 
        case "abril":      
            $numMes = 4;  
            $dias = 30; 
            break; 
        case "mayo":       
            $numMes = 5;  
            $dias = 31; 
            break; 
        case "junio":      
            $numMes = 6;  
            $dias = 30; 
            break; 
        case "julio":      
            $numMes = 7;  
            $dias = 31; 
            break; 
        case "agosto":     
            $numMes = 8;  
            $dias = 31; 
            break; 
        case "septiembre": 
            $numMes = 9;  
            $dias = 30; 
            break; 
        case "octubre":    
            $numMes = 10; 
            $dias = 31; 
            break; 
        case "noviembre":  
            $numMes = 11; 
            $dias = 30; 
            break; 
        case "diciembre":  
            $numMes = 12; 
            $dias = 31; 
            break; 
    }

    // Día de la semana del día 1 (1 = lunes, 2 = martes, ..., 7 = domingo)
    $primer_dia = date("N", strtotime("$anio-$numMes-01")); // "N" devuelve 1-7 (lunes a domingo) según el día de la semana
}
?>

<!DOCTYPE html>                                         
<html lang="es">                                        
<head>                                                  
    <meta charset="UTF-8">                              
    <title>Calendario</title>                           
    <link rel="stylesheet" href="../ejercicio 8_CALENDARIO/EJ8_CALENDARIO.css"> 
</head>
<body>                                                  

<h1>Calendario del mes</h1>                             

<?php if (!isset($_POST["mes"])) { ?>                    

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">                      
        <label for="mes">Introduce un mes:</label>      
        <input type="text" id="mes" name="mes" required size="27"
               placeholder="Escribe un mes (ej: enero/ENERO)"
               pattern="[Ee]nero|[Ff]ebrero|[Mm]arzo|[Aa]bril|[Mm]ayo|[Jj]unio|[Jj]ulio|[Aa]gosto|[Ss]eptiembre|[Oo]ctubre|[Nn]oviembre|[Dd]iciembre"
               title="Escribe un mes válido (enero, febrero, marzo…)">
        <input type="submit" value="Ver calendario">    
    </form>                                             

<?php } else { ?>   <!-- Si SÍ hay datos → mostramos el calendario -->

    <h2><?php echo ucfirst($mes); ?> (<?php echo $dias; ?> días de <?php echo $anio; ?>)</h2> 

    <table class="calendario">  <!-- Tabla del calendario (clase para el CSS) -->
        <tr><th>L</th><th>M</th><th>X</th><th>J</th><th>V</th><th>S</th><th>D</th></tr> <!-- Cabecera: días de la semana -->
        <tr>  <!-- Abrimos la primera fila de días -->
        <?php
        // ------------------------------------------------
        // PINTAMOS EL CALENDARIO
        // ------------------------------------------------
        $celdas = 0;   // Contador de celdas pintadas en la fila actual

        // Celdas vacías antes del día 1 (para alinear el día 1 con su columna real)
        for ($i = 1; $i < $primer_dia; $i++) {          // Si el día 1 cae en martes (2), el bucle va de 1 a 1 → 1 celda vacía
            echo "<td class='vacio'></td>";             // Pintamos una celda vacía
            $celdas++;                                  // Sumamos 1 al contador
        }

        // Días del mes del 1 al último
        for ($dia = 1; $dia <= $dias; $dia++) { // Recorremos del día 1 al último del mes
            echo "<td>$dia</td>";     // Pintamos el día actual en una celda
            $celdas++;                                  
            if ($celdas % 7 == 0 && $dia != $dias) echo "</tr><tr>"; // Cada 7 celdas saltamos de fila (excepto si es el último día)
        }

        // Relleno final: celdas vacías hasta completar la última fila
        while ($celdas % 7 != 0) {                      // Mientras la fila no esté completa (no sea múltiplo de 7)...
            echo "<td class='vacio'></td>";             // ...pintamos una celda vacía
            $celdas++;                                  
        }
        ?>
        </tr>                                           
    </table>                                            

    <p><a href="../ejercicio 8_CALENDARIO/EJ8_MES_CALENDARIO.php">← Probar otro mes</a></p> <!-- Enlace que recarga la página limpia -->

<?php } ?>                                              

</body>                                                 
</html>                                                 