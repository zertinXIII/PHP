<?php
    require_once "cargarClases.php";

    $cabecera = new MiCabecera("Figuras Geométricas");
    
    // Recogemos el array de figuras. Si no hay ninguna, redirigimos
    $figuras = $_POST['figuras'] ?? [];
    
    if (empty($figuras)) {
        header("Location: index.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="contenedor-principal">
        <?php echo $cabecera; ?>
        
        <h2>Datos para las figuras seleccionadas</h2>
        <p class="instrucciones">Introduce las medidas en milímetros (mm).</p>

        <form action="generarFigura.php" method="POST">

            <!-- Enviamos las figuras elegidas como campos ocultos -->
            <?php foreach ($figuras as $figura) { ?>
                <input type="hidden" name="figuras[]" value="<?php echo $figura; ?>">
            <?php } ?>

            <!-- Bucle para crear los inputs de cada figura -->
            <?php foreach ($figuras as $figura) { ?>
                
                <h3><?php echo $figura; ?></h3>
                
                <!-- Los nombres incluyen el nombre de la figura para que no se mezclen -->
                Color: <input type="color" name="color_<?php echo $figura; ?>" required><br><br>

                <?php if ($figura == "Rectangulo"){ ?>
                    Ancho (mm): <input type="number" name="tamaño_<?php echo $figura; ?>" min="20" max="400" value="100" required><br><br>
                    Alto (mm): <input type="number" name="alto_<?php echo $figura; ?>" min="20" max="400" value="100" required><br><br>

                <?php }elseif ($figura == "Triangulo"){ ?>
                    Base (mm): <input type="number" name="tamaño_<?php echo $figura; ?>" min="20" max="400" value="100" required><br><br>
                    Altura (mm): <input type="number" name="altura_<?php echo $figura; ?>" min="20" max="400" value="100" required><br><br>
                
                    <!-- tanto para cuadrados como para circulos solo necesitamos un dato --> 
                <?php }else{ ?>
                    Tamaño (mm): <input type="number" name="tamaño_<?php echo $figura; ?>" min="20" max="400" value="100" required><br><br>
                <?php } ?>
                
                <hr> 
            <?php } ?>

            <button type="submit">Pintar todas</button>
        </form>
    </div>
</body>
</html>