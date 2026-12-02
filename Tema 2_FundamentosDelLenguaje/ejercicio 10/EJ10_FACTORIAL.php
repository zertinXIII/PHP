<?php                                                 

// ============================================================
// FUNCIÓN: factorial
// ============================================================

function factorial($n) {    // Definimos la función con un parámetro
    $resultado = 1;   // Acumulador inicializado en 1 (neutro de la multiplicación)
    for ($i = 1; $i <= $n; $i++) {    // Bucle desde 1 hasta el número recibido
        $resultado = $resultado * $i; // Multiplicamos el acumulado por el número actual
    }                                                
    return $resultado;                                
}                                                     

// ============================================================
// PROGRAMA PRINCIPAL
// ============================================================
$numero = "";  // Inicializamos la variable número
$resultado = "";  // Inicializamos la variable resultado
$mostrar_resultado = false;  // Bandera: ¿ya hay datos?

// Si el formulario se ha enviado por POST...
if ($_SERVER["REQUEST_METHOD"] === "POST") {          // Comprobamos el método HTTP
    $numero = (int) $_POST["numero"];   // Recogemos el número y lo forzamos a entero
    $resultado = factorial($numero);    // Llamamos a la función y guardamos el resultado
    $mostrar_resultado = true;   // Activamos la bandera de resultado
}                                                    
?>                                                   

<!DOCTYPE html>                                       
<html lang="es">                                       
<head>                                                 
    <meta charset="UTF-8">                            
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Factorial de un número</title>             
    <link rel="stylesheet" href="/FORMULARIOS CSS/FORMULARIOS.css"> <!-- Enlace al archivo CSS para estilos -->
</head>                                                
<body>                                                 

    <?php if (!$mostrar_resultado) { ?>  <!-- Si NO hay datos, mostramos el formulario -->
        <h1>CALCULAR FACTORIAL</h1>                   

        <form action="" method="post">  <!-- Formulario autoprocesado por POST -->
            <label for="numero">Introduce un número:</label> 
            <input type="number" id="numero" name="numero" min="0" required> 
            <br><br>                                  

            <input type="submit" value="Calcular factorial"> <!-- Botón que envía el formulario -->
        </form>                                       

    <?php } else { ?>   <!-- Si SÍ hay datos, mostramos el resultado -->
        <h1>Resultado</h1>                            
        <?php                                        

        // Mostramos el número introducido y su factorial calculado por la función
        echo "<p>El factorial de <strong>$numero</strong> es <strong>$resultado</strong></p>";
        ?>                                            

        <p><a href="EJ10_FACTORIAL.php">← Calcular otro factorial</a></p> <!-- Enlace que recarga la página limpia -->

    <?php } ?>                                        
</body>                                               
</html>