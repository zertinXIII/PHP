<?php

    require_once "cargarClases.php";

    $cabecera = new MiCabecera("Figuras Geométricas");

    if (!isset($_POST) && empty($_POST)) {
        header("Location: index.php");
    }

    $figura = $_POST['figura'];
    $color = $_POST['color'];
    $tamano = $_POST['tamano'];
    $obj = null;

    switch ($figura) {
        case "Circulo":
            $obj = new Circulo($color, $tamano);
            break;

        case "Cuadrado":
            $obj = new Cuadrado($color, $tamano);
            break;

        case "Rectangulo":
            $alto = $_POST['alto'];
            $obj = new Rectangulo($color, $tamano, $alto);
            break;

        case "Triangulo":
            $altura = $_POST['altura'];
            $obj = new Triangulo($color, $tamano, $altura);
            break;
    }

    ob_start(); // ob_start() inicia el almacenamiento en búfer de salida, lo que significa que cualquier salida generada por el script se almacenará en un búfer interno en lugar de enviarse directamente al navegador. Esto permite capturar la salida generada por el método dibujar() y luego manipularla o guardarla en una variable antes de enviarla al navegador.

    if ($obj) {
        $obj->dibujar();
    }

    $imagenData = ob_get_clean(); // ob_get_clean() obtiene el contenido del búfer de salida y lo limpia, devolviendo la salida generada por el método dibujar() como una cadena. Esto permite almacenar la imagen generada en la variable $imagenData para su posterior uso.

    $imagenBase64 = base64_encode($imagenData); // base64_encode() codifica la cadena binaria de la imagen en formato Base64, lo que permite que la imagen se pueda incrustar directamente en el HTML como una cadena de texto. Esto es útil para mostrar la imagen generada sin necesidad de guardarla en un archivo temporal.

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado Figura</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <div class="contenedor-vertical">

        <?php echo $cabecera; ?>
        
        <div class="resultado-card">
            <h1>Resultado</h1>

            <?php if ($obj) { ?>

                        <div class="imagen-container">
                            <img src="data:image/png;base64,<?php echo $imagenBase64; ?>" alt="Figura Generada">
                    </div>

                        <div class="datos">
                            <strong>Datos de la figura:</strong><br>
                            <?php echo str_replace(", ", "<br>", $obj->__toString()); ?>
                        </div>

                <?php } else { ?>
                        <p>Hubo un error al generar la figura.</p>
                <?php } ?>

                <br>
                <a href="index.php" class="volver-btn">Volver al inicio</a>
            </div>
        </div>

</body>

</html>