<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Resultado - Tabla de multiplicar</title> 
    <link rel="stylesheet" href="EJ_4_1_multiplicar.css"> 
</head>

<body> 
    <h1>Tabla de multiplicar</h1> 
    
    <div class="contenedor"> 
        
        <?php // Abrimos el bloque PHP
        
        // isset(): Comprueba si la variable 'tabla' existe en la URL.
        // $_GET: Array superglobal que recoge los datos enviados por el método GET.
        if (isset($_GET["tabla"])) {

        
            // (int): Forzamos a que el valor recibido sea un número entero por seguridad.
            $numero = (int) $_GET["tabla"];

            // Validamos que el número esté entre 1 y 10
            if ($numero >= 1 && $numero <= 10) {

                // Abrimos la tabla HTML con la clase 'tabla' para aplicar los estilos CSS
                echo "<table class='tabla'>";
                // <tr> es una fila, <th> es una celda de encabezado.
                // colspan='2' hace que el encabezado ocupe el ancho de 2 columnas.
                echo "<tr><th colspan='2'>Tabla del $numero</th></tr>";

                // Bucle for: $j va desde 1 hasta 10 para generar las multiplicaciones
                for ($j = 1; $j <= 10; $j++) {
                    // Calculamos el resultado de la multiplicación
                    $resultado = $numero * $j;
                    
                    // Abrimos la fila
                    echo "<tr>";
                    // Primera celda <td>: Muestra la operación (ej: "5 × 3")
                    echo "<td>$numero × $j</td>";
                    // Segunda celda <td>: Muestra el resultado (ej: "15")
                    echo "<td>$resultado</td>";
                    // Cerramos la fila
                    echo "</tr>";
                }

                // Cerramos la tabla HTML
                echo "</table>";

            } 
        } else {
            // Si no se ha enviado el parámetro 'tabla' por la URL, mostramos un aviso.
            echo "<p>No has enviado ninguna tabla.</p>";
        }
        ?> 
        
        <!-- Enlace para que el usuario pueda volver al formulario y elegir otra tabla -->
        <p><a href="EJ_4_2_FORMULARIO_Que_tabla_multiplicar.html">← Volver al formulario</a></p>
        
    </div> 
</body> 
</html> 