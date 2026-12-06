<?php
    require_once "cargarClases.php";

    $cabecera = new MiCabecera("Figuras Geométricas");

    $figuras = $_POST['figuras'] ?? [];

    if (empty($figuras)) {
        header("Location: index.php");
        exit;
    }

    $resultados = []; // Array para guardar los objetos y sus imágenes

    // Bucle para procesar cada figura seleccionada
    foreach ($figuras as $figura) {
        $color = $_POST['color_' . $figura];
        $tamano = $_POST['tamaño_' . $figura];
        $obj = null; // Inicializamos la variable del objeto para cada iteración

        switch ($figura) {
            case "Circulo":
                $obj = new Circulo($color, $tamano);
                break;
            case "Cuadrado":
                $obj = new Cuadrado($color, $tamano);
                break;
            case "Rectangulo":
                $alto = $_POST['alto_' . $figura];
                $obj = new Rectangulo($color, $tamano, $alto);
                break;
            case "Triangulo":
                $altura = $_POST['altura_' . $figura];
                $obj = new Triangulo($color, $tamano, $altura);
                break;
        }

        if ($obj) {
            // Usamos el buffer de salida
            ob_start();
            $obj->dibujar(); // Imprime el PNG en el buffer
            $imagenData = ob_get_clean(); // Recoge la imagen
            
            // Guardamos la info en el array de resultados
            $resultados[] = [
                'objeto' => $obj,
                'imagenBase64' => base64_encode($imagenData)
            ];
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado Figuras</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="contenedor-vertical">
        <?php echo $cabecera; ?>
        
        <div class="resultado-card">
            <h1>Resultados</h1>

            <?php if (!empty($resultados)) { ?>
                
                <!-- Bucle para pintar cada figura generada -->
                <?php foreach ($resultados as $res) { ?>
                    <div style="margin-bottom: 30px; border-bottom: 1px solid #ccc; padding-bottom: 20px;">
                        
                        <div class="imagen-container">
                            <img src="data:image/png;base64,<?php echo $res['imagenBase64']; ?>" alt="Figura Generada">
                        </div>

                        <div class="datos">
                            <strong>Datos de la figura:</strong><br>
                            <?php echo str_replace(", ", "<br>", $res['objeto']->__toString()); ?>
                        </div>

                    </div>
                <?php } ?>

            <?php } else { ?>
                <p>Hubo un error al generar las figuras.</p>
            <?php } ?>

            <br>
            <a href="index.php" class="volver-btn">Volver al inicio</a>
        </div>
    </div>
</body>
</html>