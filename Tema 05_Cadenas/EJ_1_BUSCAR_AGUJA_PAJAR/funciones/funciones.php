<?php
    function buscar($aguja, $pajar) {
        // Creamos e inicializamos un array para almacenar las posiciones
        $posiciones = array();

        // Posicion inicial de búsqueda
        $inicio = 0;
        // Buscamos la primera ocurrencia de la aguja en el pajar  -> strpos (cadena, palabra, posición de inicio)
        $posicion = strpos($pajar, $aguja, $inicio);

        while ($posicion !== false) { // Mientras encontremos la aguja
            // Guardamos la posición encontrada
            $posiciones[] = $posicion;
            
            // Buscamos la siguiente ocurrencia a partir de la posición siguiente
            $inicio = $posicion + 1;

            // Buscamos la siguiente ocurrencia de la aguja en el pajar
            $posicion = strpos($pajar, $aguja, $inicio);

            // si no encontramos más ocurrencias, salimos del bucle
            if (count($posiciones)==0) {
                return false;
            }
            
        }
        return $posiciones; // Devolvemos el array con las posiciones encontradas
    }

?>