<?php
    declare(strict_types=1);

    function crear_tabla(int $filas, int $columnas, string $ancho = '', string $alto = '', string $fondo = '', string $bordes = ''): void {
        // Aplicamos los estilos a la tabla principal (fondo y borde exterior)
        echo '<table style="' . $fondo . ' ' . $bordes . ' border-collapse: collapse;">'; // usamos border-collapse para que no se vean los bordes interiores

        for ($f = 0; $f < $filas; $f++) {
            echo '<tr>';
            for ($c = 0; $c < $columnas; $c++) {
                // Aplicamos el ancho, alto y un borde a CADA celda para que se vea la cuadrícula
                echo '<td style="' . $ancho . ' ' . $alto . ' border: 1px solid black;"></td>';
            }
            echo '</tr>';
        }
        
        echo '</table>';
    }

    // Llamada (puse medidas un poco más grandes para que se aprecie bien)
    crear_tabla(4, 6, 'width: 60px;', 'height: 40px;', 'background: pink;', 'border: 3px dashed blue;');
?>