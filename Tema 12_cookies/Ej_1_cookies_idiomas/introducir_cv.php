<?php
    // EJERCICIO 1: Array multidimensional escrito directamente en PHP (Sin JSON)
    $idiomas = [
        'español' => [
            "nombre" => "Nombre:",
            "apellidos" => "Apellidos:",
            "edad" => "Edad:",
            "experiencia" => "Experiencia Laboral:",
            "enviar" => "Enviar"
        ],
        'ingles' => [
            "nombre" => "Name:",
            "apellidos" => "Surname:",
            "edad" => "Age:",
            "experiencia" => "Work Experience:",
            "enviar" => "Submit"
        ],
        'frances' => [
            "nombre" => "Prénom:",
            "apellidos" => "Nom de famille:",
            "edad" => "Âge:",
            "experiencia" => "Expérience professionnelle:",
            "enviar" => "Soumettre"
        ]
    ];


    if(isset($_GET['idioma']) && isset($_GET['fondo'])){
        setcookie('idioma', $_GET['idioma']);
        setcookie('fondo', $_GET['fondo']);
         // Recargamos la página para que la URL quede limpia y las cookies estén activas
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if(isset($_COOKIE['idioma']) && isset($_COOKIE['fondo'])){
        
        $idioma = $_COOKIE['idioma'];     
        $fondo = $_COOKIE['fondo'];
        $id = $idiomas[$idioma]; // $txt contendrá el array con los textos en el idioma seleccionado
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">
        <title>Cv</title>
    </head>
    <body style="background-color: <?php echo $fondo; ?>;">
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
            
            <p><label><?php echo $id["nombre"]; ?></label></p>
            <input type="text" name="nombre" />

            <p><label><?php echo $id["apellidos"]; ?></label></p>
            <input type="text" name="apellidos" />

            <p><label><?php echo $id["edad"]; ?></label></p>
            <input type="number" name="edad" />

            <p><label><?php echo $id["experiencia"]; ?></label></p>
            <input type="text" name="experiencia" />

            <input type="submit" value="<?php echo $id["enviar"]; ?>" />

        </form>
    </body>
    </html>

<?php
} else {
    echo "Por favor, selecciona el idioma y el color de fondo <a href='index.php'>aquí</a>.";
}
?>