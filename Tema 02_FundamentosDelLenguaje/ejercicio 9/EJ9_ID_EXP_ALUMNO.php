<?php     

// ============================================================
// DATOS: array asociativo con los alumnos
// ============================================================
$alumnos = array(                                       // Definimos el array de alumnos
    "1001" => "Juan Pérez",                             // Clave = expediente, valor = nombre
    "1002" => "Javier Cagigal",                            
    "1003" => "Ale Ceperuelo",                             
    "1004" => "Carlos Rojas",                             
    "1005" => "Cristiano Ronaldo",                             
);                                                      

// ============================================================
// VARIABLES
// ============================================================
$expediente = "";                                       // Número que escribe el usuario
$alumno_encontrado = "";                                // Nombre del alumno si existe
$mostrar_resultado = false;                             // Bandera: ¿ya tenemos datos?

// ============================================================
// PROCESAMIENTO
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") { // Comprobamos el método HTTP

    $expediente = $_POST["expediente"];   // Recogemos el número escrito
    $mostrar_resultado = true;  // Activamos la bandera de resultado

    // ¿Existe ese expediente en el array?
    if (isset($alumnos[$expediente])) {  // Comprobamos si la clave existe
        $alumno_encontrado = $alumnos[$expediente];     // Guardamos el nombre completo
    }                                                   
}                                                       
?>        

<!DOCTYPE html>                                        
<html lang="es">                                        
<head>                                                  
    <meta charset="UTF-8">                             
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Consulta de alumnos</title>                    
    <link rel="stylesheet" href="/Tema 2_FundamentosDelLenguaje/ejercicio 7/EJ7_NOTAS.css">       <!-- Enlace al archivo CSS para estilos -->
</head>

<body>                                                  

    <?php if (!$mostrar_resultado) { ?>   <!-- Si NO hay datos, mostramos el formulario -->

        <!-- FORMULARIO HTML DE BÚSQUEDA DE ALUMNOS -->
        <h1>CONSULTA DE ALUMNOS</h1>                    

        <form action="" method="post">  <!-- action="" = se envía a sí mismo (autoprocesado) -->
            <label for="expediente">Número de expediente:</label> 
            <input type="text" id="expediente" name="expediente" required> 
            <br><br>                                   

            <input type="submit" value="Buscar alumno"> <!-- Botón que envía el formulario -->
        </form>                                        

    <?php } else { ?>    <!-- Si SÍ hay datos, mostramos el resultado -->

        <?php if ($alumno_encontrado != "") { ?>        <!-- Caso 1: el alumno existe -->
            <h1>Alumno encontrado</h1>                  

            <?php    // Abrimos PHP para el resultado
            // Mostramos el expediente y el nombre del alumno
            echo "<p>Expediente <strong>$expediente</strong>: $alumno_encontrado</p>";
            ?>                                             

        <?php } else { ?>                                <!-- Caso 2: el alumno NO existe -->
            <h1>Alumno no encontrado</h1>               

            <?php    // Abrimos PHP para el error
            // Mostramos un mensaje de error con el expediente buscado
            echo "<p>No existe ningún alumno con el expediente <strong>$expediente</strong>.</p>";
            ?>                                             
        <?php } ?>  <!-- Fin del if interno -->

        <p><a href="EJ9_ID_EXP_ALUMNO.php">← Buscar otro alumno</a></p> <!-- Enlace que recarga la página limpia -->

    <?php } ?>                                        
</body>                                                 
</html>