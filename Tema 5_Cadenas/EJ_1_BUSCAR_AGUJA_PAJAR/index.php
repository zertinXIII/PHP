<?php
    require_once './FUNCIONES/funciones.php'; // Incluimos el archivo funciones.php para poder utilizar la función buscar
    $ocurrencias = buscar("Ana", "AnaS IreAna AnaS");

    if ($ocurrencias == false) {
        echo "No se encontraron ocurrencias de la palabra 'Ana' en la cadena.";
    } else {
        echo "La palabra 'Ana' se encontró en las siguientes posiciones: " . implode(", ", $ocurrencias); //implode convierte el array en una cadena separada por comas
    }
?>