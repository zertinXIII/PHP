<?php
// ============================================================
// FUNCIONES REUTILIZABLES - VERBOS IRREGULARES
// ============================================================

// ------------------------------------------------------------
// Devuelve el array completo de verbos
// ------------------------------------------------------------
function cargarVerbos() {
    return array(
        array("es" => "ir",    "inf" => "go",  "pas" => "went",  "part" => "gone"),
        array("es" => "ver",   "inf" => "see", "pas" => "saw",   "part" => "seen"),
        array("es" => "comer", "inf" => "eat", "pas" => "ate",   "part" => "eaten"),
    );
}

// ------------------------------------------------------------
// Comprueba si las 3 formas escritas por el usuario son
// correctas para el verbo indicado.
// Devuelve true si TODAS coinciden, false si alguna falla.
// ------------------------------------------------------------
function comprobarRespuesta($inf, $pas, $part, $verbo) {
    if ($inf  == $verbo["inf"] &&
        $pas  == $verbo["pas"] &&
        $part == $verbo["part"]) {
        return true;
    } else {
        return false;
    }
}

// ------------------------------------------------------------
// Calcula el porcentaje de aciertos.
// Si no hay preguntas contestadas, devuelve 0 (evita dividir
// entre cero).
// ------------------------------------------------------------
function calcularPorcentaje($aciertos, $preguntas) {
    if ($preguntas > 0) {
        return round(($aciertos / $preguntas) * 100, 1);
    } else {
        return 0;
    }
}

// ------------------------------------------------------------
// Devuelve el HTML de los 4 campos ocultos que llevan el
// estado del juego entre cada envío del formulario.
// ------------------------------------------------------------
function pintarCamposOcultos($aciertos, $fallos, $preguntas, $indice) {
    $html = "<input type='hidden' name='aciertos'  value='$aciertos'>" .
            "<input type='hidden' name='fallos'    value='$fallos'>" .
            "<input type='hidden' name='preguntas' value='$preguntas'>" .
            "<input type='hidden' name='indice'    value='$indice'>";
    return $html;
}