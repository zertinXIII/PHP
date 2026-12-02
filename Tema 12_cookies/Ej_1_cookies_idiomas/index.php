<?php
    if (isset($_COOKIE['idioma']) && isset($_COOKIE['fondo'])) { // Comprobamos si las cookies existen
        header("Location: introducir_cv.php");
        exit;            
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idiomas</title>
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
    <form action="introducir_cv.php" method="get">
        <p><label>Selecciona color de fondo de la página:</label></p>
        <input type="color" name="fondo" />
        <p><label for="idioma">Idioma del formulario:</label></p>
        <div>
             
            <label>
                <input type="radio" name="idioma" value="español"> Español
            </label>

            <label>
                <input type="radio" name="idioma" value="ingles"> Inglés
            </label>

            <label>
                <input type="radio" name="idioma" value="frances"> Francés
            </label>

        </div>
        <br>
        <input type="submit" value="Introducir_cv">

    </form>
</body>
</html>