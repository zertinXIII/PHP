<?php
    // 1º Remarcar (Negrita)
    function remarcarPalabra ($texto, $palabras) {
        return str_ireplace($palabras, "<b>$palabras</b>", $texto);
    }

    // 2º Remover
    function removerPalabra ($texto, $palabras) {
        return str_ireplace($palabras, "", $texto);
    }

    // 3º Reemplazar
    function reemplazarPalabra ($texto, $palabras, $reemplazo) {
        return str_ireplace($palabras, $reemplazo, $texto);
    }

    // 4º Contar palabras (apariciones)
    function contarPalabra ($texto, $palabras) {
        return substr_count(strtolower($texto), strtolower($palabras));
    }

    // 5º Contar vocales
    function contarVocales ($texto) {
        $vocales = array('a','e','i','o','u');
        $contador = 0;
        foreach ($vocales as $vocal) {
            $contador += substr_count(strtolower($texto), $vocal);
        }
        return $contador;
    }

    // 6º y 7º Mayúsculas y minúsculas
    function ponerMayusculas ($texto) { 
        return strtoupper($texto); 
    }
    function ponerMinusculas ($texto) { 
        return strtolower($texto); 
    }
?>