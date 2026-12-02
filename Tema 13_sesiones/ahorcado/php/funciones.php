<?php

    // Elige una palabra al azar de la lista
    function seleccionarPalabra($palabras) {
        // array_rand me devuelve una posición al azar y con ella cojo la palabra
        return $palabras[array_rand($palabras)];
    }

    // Mira si la letra está en la palabra y actualiza fallos y letras usadas
    function comprobarLetra($letra, $palabra, $letras_usadas, &$fallos) {
        // Con mb_strtoupper convierto la letra a mayúsculas para que funcione bien con la Ñ
        $letra = mb_strtoupper($letra, 'UTF-8');

        
        if (mb_strpos($letras_usadas, $letra) === false) {
            // Si la letra no está en la palabra, sumo un fallo
            if (mb_strpos($palabra, $letra) === false) {
                $fallos++;
            }
            // Añado la letra nueva a las que ya se han usado
            return $letras_usadas . $letra;
        }
        // Si la letra ya estaba usada, no hago nada y devuelvo lo mismo
        return $letras_usadas;
    }

    // Devuelve la palabra con guiones bajos en las letras que faltan
    function mostrarPalabra($palabra, $letras_usadas) {
        $resultado = "";
        // mb_strlen me da la longitud de la palabra
        for ($i = 0; $i < mb_strlen($palabra); $i++) {
            // mb_substr me da la letra que está en la posición $i cogiendo una a una
            $letra = mb_substr($palabra, $i, 1); 
            if (mb_strpos($letras_usadas, $letra) !== false) {
                $resultado .= $letra . " "; // letra acertada, la enseño
            } else {
                $resultado .= "_ "; // letra sin acertar, pongo guion
            }
        }
        return $resultado;
    }

    // Devuelve las letras del abecedario que todavía no se han usado
    function letrasDisponibles($letras_usadas) {
        $abecedario = "ABCDEFGHIJKLMNÑOPQRSTUVWXYZ";
        $disponibles = "";
        // mb_str_split corta el texto en letras una por una (sirve con la Ñ)
        foreach (mb_str_split($abecedario) as $letra) {
            if (mb_strpos($letras_usadas, $letra) === false) {
                $disponibles .= $letra . " ";
            }
        }
        return $disponibles;
    }

    // Crea los campos ocultos del formulario para que el juego no se olvide de nada
    function pintarCamposOcultos($palabra, $letras_usadas, $fallos) {
        // Uso htmlspecialchars para que no se pueda romper el HTML con comillas raras
        $palabra = htmlspecialchars($palabra);
        $letras_usadas = htmlspecialchars($letras_usadas);
        $fallos = (int)$fallos;

        return "<input type='hidden' name='palabra' value='$palabra'>
                <input type='hidden' name='letras_usadas' value='$letras_usadas'>
                <input type='hidden' name='fallos' value='$fallos'>";
    }

?>