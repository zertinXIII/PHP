<?php
    // 1. INCLUIR ARCHIVOS
    // Traemos el array de palabras y las funciones
    require 'palabras.php';
    require 'php/funciones.php';

    // 2. INICIALIZAR VARIABLES
    //Leemos los datos del formulario o los iniciamos
    $palabra = $_POST['palabra'] ?? "";
    $letras_usadas = $_POST['letras_usadas'] ?? "";
    $fallos = $_POST['fallos'] ?? 0;
    $letra = $_POST['letra'] ?? "";

    // 3. INICIAR JUEGO
    // Si no hay palabra, elegimos una nueva
    if (empty($palabra)) {
        $palabra = seleccionarPalabra($palabras);
    }

    // 4. PROCESAR LETRA
    // Validamos que sea 1 letra y comprobamos si acierta
    if (!empty($letra) && ctype_alpha($letra) && mb_strlen($letra) == 1) {
        $letras_usadas = comprobarLetra($letra, $palabra, $letras_usadas, $fallos);
    }

    // 5. COMPROBAR ESTADOS
    // Si llegamos a 6 fallos se ←pierde.
    $ha_perdido = ($fallos >= 6);
    $palabra_mostrada = mostrarPalabra($palabra, $letras_usadas);
    $ha_ganado = (mb_strpos($palabra_mostrada, '_') === false);

    // 6. CÁLCULOS
    $aciertos = mb_strlen($letras_usadas) - $fallos;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>El Juego del Ahorcado</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="caja">
        <h1>El Juego del Ahorcado</h1>

        <?php 
        // Si ha perdido, mostramos la imagen final. Si no, mostramos del 1 al 6.
        if ($ha_perdido) {
            $rutaImagen = "img/hangmansprite.gif"; 
        } else {
            $rutaImagen = "img/" . ($fallos + 1) . ".gif";
        }
        ?>

        <img src="<?php echo $rutaImagen; ?>" alt="Ahorcado" width="200">

        <h2 class="palabra"><?php echo $palabra_mostrada; ?></h2>
        
        <p><b>Aciertos:</b> <?php echo $aciertos; ?> | <b>Fallos:</b> <?php echo $fallos; ?> / 6</p>
        
        <p><b>Letras ya utilizadas:</b> 
            <span style="color:red; font-weight:bold;"><?php echo $letras_usadas; ?></span>
        </p>
        
        <p><b>Letras disponibles:</b> 
            <span style="color:green;"><?php echo letrasDisponibles($letras_usadas); ?></span>
        </p>

        <!-- PANTALLA DE VICTORIA -->
        <?php if ($ha_ganado): ?>
            <h3 style="color: green;">¡Felicidades, has ganado!</h3>
            <p>La palabra era: <b><?php echo $palabra; ?></b></p>
            <a href="index.php" class="boton-reiniciar">Jugar de nuevo</a>
        <?php endif; ?>

        <!-- PANTALLA DE DERROTA -->
        <?php if (!$ha_ganado && $ha_perdido): ?>
            <h3 style="color: red;">¡Has perdido!</h3>
            <p>La palabra era: <b><?php echo $palabra; ?></b></p>
            <a href="index.php" class="boton-reiniciar">Jugar de nuevo</a>
        <?php endif; ?>

        <!-- PANTALLA DE JUEGO (Sigue la partida) -->
        <?php if (!$ha_ganado && !$ha_perdido): ?>
            <form action="index.php" method="POST" class="formulario">
                <?php echo pintarCamposOcultos($palabra, $letras_usadas, $fallos); ?>
                
                <label for="letra">Introduce una letra:</label>
                <input type="text" id="letra" name="letra" maxlength="1" required autofocus>
                <input type="submit" value="Probar">
            </form>
        <?php endif; ?>
    </div>
</body>
</html>