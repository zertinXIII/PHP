<?php     // 1. Abrimos PHP
$letras = "TRWAGMYFPDXBNJZSQVHLCKE";  // Cadena con las 23 letras posibles
$dni = "";   // Inicializamos la variable DNI
$letra = ""; // Inicializamos la variable letra
$mostrar_resultado = false; // Bandera: ¿ya hay datos?

// Si el formulario se ha enviado por POST...
if ($_SERVER["REQUEST_METHOD"] === "POST") {  // Comprobamos el método HTTP
    $dni = (int) $_POST["dni"]; // Recogemos el DNI y lo forzamos a entero
    $letra = $letras[$dni % 23]; // Calculamos la letra según el resto módulo 23
    $mostrar_resultado = true; // Activamos la bandera de resultado
}                                                         
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DNI autoprocesado</title>
</head>
<body>
    <h1>Calcula la letra del DNI</h1>

    <?php if (!$mostrar_resultado) { ?>  <!--(2.php) Si NO hay datos, mostramos el formulario -->
        <form action="" method="post">    <!-- action="" = autoprocesado -->
            <label for="dni">Introduce tu DNI:</label><br><br>
            <input type="number" id="dni" name="dni" required>
            <input type="submit" value="Calcular letra">
        </form>

    <?php } else { ?>    <!-- (3.php) Si SÍ hay datos, mostramos el resultado -->
        <h1>Resultado</h1>

        <?php  // (4.php) Abrimos PHP para el resultado
        // Mostramos el DNI con su letra correspondiente
        echo "<p>El DNI " . $dni . " tiene la letra: <strong>" . $letra . "</strong></p>";
        ?>

        <p><a href="EJ_6_3_DNI_AUTOPROCESADO.php">← Calcular otro DNI</a></p> <!-- Enlace que recarga la página limpia -->

    <?php } ?> <!--5.php) Fin del if/else principal -->
</body>
</html>