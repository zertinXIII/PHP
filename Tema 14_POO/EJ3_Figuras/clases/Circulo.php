<?php
class Circulo extends Figura
{
    public function __construct($color, $tamano)
    {
        // Llamamos al constructor de la clase padre (Figura) para que inicialice
        // las propiedades $color y $tamano heredadas.
        parent::__construct($color, $tamano);
    }

       public function __toString()
    {
        // Añadimos " mm" y " mm²" y formateamos el área para que no muestre 20 decimales
        return parent::__toString() . " Círculo" .
            ", Radio: " . $this->tamano . " mm" .        
            ", Color: " . $this->color . 
            ", Área: " . number_format($this->area(), 2) . " mm²" . 
            ", Perímetro: " . number_format($this->perimetro(), 2) . " mm"; 
    }

    // Calculamos el área del círculo
    public function area()
    {
       
        // pow($this->tamano, 2) eleva el radio al cuadrado.
        return pi() * pow($this->tamano, 2);
    }

    // Calcula el perímetro (circunferencia) del círculo
    public function perimetro()
    {
        // Fórmula del perímetro: 2 * π * r
        return 2 * pi() * $this->tamano;
    }

    // Genera y envía al navegador una imagen PNG con el círculo dibujado
    public function dibujar()
    {
        // El diámetro es el doble del radio
        $diametro = $this->tamano * 2;

        // imagecreatetruecolor(ancho, alto) crea un lienzo (imagen en memoria) de color real.
        // Le sumamos 20 px para dejar un margen alrededor del círculo.
        $img = imagecreatetruecolor($diametro + 20, $diametro + 20);

        // sscanf() analiza el string de color con formato "#RRGGBB" y extrae
        // los valores hexadecimales de rojo, verde y azul en $r, $g, $b.
        list($r, $g, $b) = sscanf($this->color, "#%02x%02x%02x");

        // imagecolorallocate() reserva un color dentro de la imagen a partir de RGB.
        // $color es el color con el que se pintará el círculo.
        $color = imagecolorallocate($img, $r, $g, $b);

        // Reservamos también el color blanco para usarlo como fondo.
        $blanco = imagecolorallocate($img, 255, 255, 255);

        // imagefill() rellena toda la imagen con el color indicado (blanco)
        // desde la esquina (0,0). Sirve para pintar el fondo.
        imagefill($img, 0, 0, $blanco);

        // imagefilledellipse(imagen, cx, cy, ancho, alto, color)
        // Dibuja una elipse/círculo rellena en el centro (cx, cy).
        // Centro: (radio + 10, radio + 10) para compensar el margen.
        // Ancho y alto son iguales al diámetro → forma un círculo perfecto.
        imagefilledellipse(
            $img,
            $this->tamano + 10,
            $this->tamano + 10,
            $diametro,
            $diametro,
            $color
        );

        // imagepng() envía la imagen generada al navegador en formato PNG.
        // Si no se indica archivo, se envía directamente a la salida (como una imagen web).
        imagepng($img);

        // unset() elimina la referencia al objeto de imagen.
        // Al no usar imagedestroy() (obsoleta en PHP 8.5), dejamos que el recolector 
        // de basura de PHP libere automáticamente la memoria al destruir la variable.
        unset($img); 
        
    }
}
?>