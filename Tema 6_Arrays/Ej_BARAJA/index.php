<?php
    require "Funciones/funcionesBaraja.php"; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Baraja Española</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body> 
    <header>
        <h1>Baraja Española</h1>
    </header>

    <form method="POST">
        <label>¿Cuántas cartas quieres ver?</label>
        <input type="number" name="numCartas" min="1" max="48"><br><br>

        <label> 
            <input type="checkbox" name="palos[]" value="oros"> Oros
            <input type="checkbox" name="palos[]" value="copas"> Copas
            <input type="checkbox" name="palos[]" value="espadas"> Espadas
            <input type="checkbox" name="palos[]" value="bastos"> Bastos
        </label>
        <br><br>

        <button type="submit" name="accion" value="ver">Ver Baraja Completa</button>
        <button type="submit" name="accion" value="barajar">Barajar</button>
        <button type="submit" name="accion" value="seleccionar">Seleccionar Cartas</button>
        
        <input type="checkbox" name="orden" value="orden"> Ordenar
    </form>

    <hr>

    <?php
    // COMPROBACIÓN PRINCIPAL
    if (isset($_POST['accion'])) {
        
        // 1. Atajos para recoger los datos
        $accion     = $_POST['accion'];
        $palosSelec = $_POST['palos'] ?? $palos; // Si no se selecciona ningún palo, usamos todos 
        $numCartas  = (int)($_POST['numCartas'] ?? 0); // Si no se introduce un número, usamos 0
        $ordenar    = isset($_POST['orden']);              

        // 2. Crear baraja
        crearBaraja($palosSelec);

        // 3. Ejecutar acción según el botón pulsado
        if ($accion == 'ver') {
            seleccionaCartas(count($baraja), $ordenar); // Mostramos todas las cartas y ordenamos si se ha marcado "ordenar"
        } 
        else {
            if ($accion == 'barajar') {
                barajar();
                
                if ($numCartas > 0 && $numCartas <= count($baraja)) { 
                    $cantidad = $numCartas;
                } else {
                    $cantidad = count($baraja); // Si no se introduce un número válido, mostramos todas las cartas
                }
                
                seleccionaCartas($cantidad, $ordenar);
            } 
            else {
                if ($accion == 'seleccionar') {
                    if ($numCartas > 0 && $numCartas <= count($baraja)) {
                        seleccionaCartas($numCartas, $ordenar);
                    } else {
                        echo "<p>Por favor, introduce un número válido de cartas.</p>";
                    }
                }
            }
        }
    } 
    ?>
</body>
</html>