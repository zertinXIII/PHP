<?php
    require_once "cargarClases.php";

    $cabecera = new MiCabecera("Figuras Geométricas");
    $figura = $_POST['figura'];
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

        <h2>Datos para <?php echo $figura; ?></h2>
        
        <p class="instrucciones">Introduce las medidas en milímetros (mm).<br>
        Se recomienda usar valores entre <strong>50 y 100</strong> para que la figura se vea bien.</p>

        <form action="generarFigura.php" method="POST">

            <input type="hidden" name="figura" value="<?php echo $figura; ?>">

            Color: <input type="color" name="color" required><br><br>

            <?php if ($figura == "Rectangulo"){ ?>
                Ancho (mm): <input type="number" name="tamano" min="20" max="400" value="100" required><br><br>
                Alto (mm): <input type="number" name="alto" min="20" max="400" value="100" required><br><br>

            <?php }elseif ($figura == "Triangulo"){ ?>
                Base (mm): <input type="number" name="tamano" min="20" max="400" value="100" required><br><br>
                Altura (mm): <input type="number" name="altura" min="20" max="400" value="100" required><br><br>

            <?php }else{ ?>
                Tamaño (mm): <input type="number" name="tamano" min="20" max="400" value="100" required><br><br>
            <?php } ?>

            <button type="submit">Pintar</button>
        </form>
    </div>

</body>

</html>