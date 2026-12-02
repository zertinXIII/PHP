<?php     

// Inicializamos las variables para que existan siempre
$nombre = "";                                          
$nota   = 0;                                           
$mensaje = "";  
$mostrar_resultado = false;                           

// Si el formulario se ha enviado por POST...
if ($_SERVER["REQUEST_METHOD"] === "POST") {            // Comprobamos el método HTTP
    $nombre = $_POST["nombre"];                         // Recogemos el nombre enviado por POST
    $nota   = $_POST["nota"];                           // Recogemos la nota
    $mostrar_resultado = true;                          // Activamos la bandera de resultado

    // Decidimos el mensaje según la nota
    if ($nota >= 5) {                                 
        $mensaje = "Enhorabuena has aprobado";         
    } else {                                           
        $mensaje = "Lo siento, has suspendido";        
    }                                                  
}                                                     
?>        

<!DOCTYPE html>                                        
<html lang="es">                                        
<head>                                                  
    <meta charset="UTF-8">                             
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Notas de alumnos</title>                    
    <link rel="stylesheet" href="/Tema 2_FundamentosDelLenguaje/ejercicio 7/EJ7_NOTAS.css">       <!-- Enlace al archivo CSS para estilos -->
</head>

<body>                                                  

    <?php if (!$mostrar_resultado) { ?>                
        <h1>CONSULTA DE NOTAS</h1>                    

        <form action="" method="post">  <!-- action="" = se envía a sí mismo (autoprocesado) -->
            <label for="nombre">Nombre del Alumno:</label> 
            <input type="text" id="nombre" name="nombre" required> 
            <br><br>                                   
            <label for="nota">Nota:</label>            
            <input type="number" id="nota" name="nota" min="0" max="10" step="0.1"> 
            <br><br>                                   

            <input type="submit" value="Consultar Notas"> <!-- Botón que envía el formulario -->
        </form>                                        

    <?php } else { ?>    <!-- Si SÍ hay datos, mostramos el resultado -->
        <h1>Resultado de la nota</h1>                  

        <?php    // Abrimos PHP para el resultado
        // Mostramos el mensaje final con el nombre entre comillas
        echo "<p>\"$nombre\" $mensaje con una nota de $nota</p>";
        ?>                                             

        <p><a href="EJ_7_1_NOTAS_autoprocesado.php">← Probar con otro alumno</a></p> <!-- Enlace que recarga la página limpia -->

    <?php } ?>                                        
</body>                                                 
</html>