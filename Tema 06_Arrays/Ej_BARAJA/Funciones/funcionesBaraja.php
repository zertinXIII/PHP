<?php
$palos = ["oros", "copas", "espadas", "bastos"];
$baraja = [];

function crearBaraja($palos) {
    global $baraja;
    $baraja = []; // Vaciamos por si acaso
    
    foreach ($palos as $palo) {
        for ($i = 1; $i <= 12; $i++) {
            $baraja[] = $i . $palo . ".jpg";
        }
    }
}

function pintarCartas($cartas) {
    echo '<div class="mano">';
    foreach ($cartas as $carta) {
        echo "<img src='baraja/$carta'> ";
    }
    echo '</div>';
}

function seleccionaCartas($num, $orden = false) {
    global $baraja;
    $seleccion = [];

    if ($num > 0 && $num <= count($baraja)) {
        $indices = array_rand($baraja, $num);

        // Si es 1 carta, array_rand devuelve un número, no un array
        if ($num == 1) {
            $seleccion[] = $baraja[$indices];
        } else {
            foreach ($indices as $i) {
                $seleccion[] = $baraja[$i];
            }
        }
    }

    // Si el checkbox de ordenar está marcado, ordenamos
    if ($orden == true) {
        sort($seleccion);
    }

    pintarCartas($seleccion);
}

function barajar() {
    global $baraja;
    shuffle($baraja);
}