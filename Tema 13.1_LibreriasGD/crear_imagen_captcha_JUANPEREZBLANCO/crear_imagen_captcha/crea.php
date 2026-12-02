<?php
session_start();
header("Content-Type: image/png");

// 1. Generar 5 letras y guardarlas en sesión
$_SESSION['captcha'] = $texto = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ'), 0, 5);

// 2. Cargamos tu imagen de fondo
$fondoOriginal = imagecreatefrompng("img/fondo.png");
if (!$fondoOriginal) {
    die("Error: No se encontró img/fondo.png");
}

// 3. Creamos un lienzo FIJO de 400x100 píxeles
$ancho = 400;
$alto = 100;
$im = imagecreatetruecolor($ancho, $alto);

// 4. Copiamos un trozo de tu fondo gigante al lienzo de 400x100
// (Coge el fondo desde la posición 0,0 y lo adapta al tamaño 400x100)
imagecopyresampled($im, $fondoOriginal, 0, 0, 0, 0, $ancho, $alto, imagesx($fondoOriginal), imagesy($fondoOriginal));

// 5. Dibujamos las letras encima
$espacio = (int)($ancho / 6); // Calculamos el hueco basándonos en los 400px de ancho

foreach (str_split($texto) as $i => $letra) {
    // Color oscuro aleatorio para que resalte
    $color = imagecolorallocate($im, random_int(0, 150), random_int(0, 150), random_int(0, 150));
    
    // Pintamos la letra (tamaño y ángulo aleatorio)
    // Ajustamos la Y a 70 para que quede centrada verticalmente
    imagettftext($im, random_int(25, 35), random_int(-20, 20), (($i + 1) * $espacio), random_int(65, 75), $color, "OpenSans-Regular.ttf", $letra);
}

// 6. Enviar la imagen al navegador
imagepng($im);
?>