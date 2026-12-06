<?php
class Cuadrado extends Figura
{
    public function __construct($color, $tamano)
    {
        // Llamamos al constructor de la clase padre (Figura) para que inicialice
        // las propiedades $color y $tamano heredadas.
        parent::__construct($color, $tamano);
    }

    public function __toString()
    {
        return parent::__toString() . " Cuadrado" .
            ", Lado: " . $this->tamano . " mm" .        
            ", Color: " . $this->color .         
            ", Área: " . number_format($this->area(), 2) . " mm²" .         
            ", Perímetro: " . number_format($this->perimetro(), 2) . " mm"; 
    }

    // Calculamos el área del cuadrado
    public function area()
    {
        // pow($this->tamano, 2) eleva el lado al cuadrado.
        // Fórmula del área: Lado²
        return pow($this->tamano, 2);
    }

    // Calcula el perímetro del cuadrado
    public function perimetro()
    {
        return 4 * $this->tamano;
    }

    public function dibujar()
    {
        
        $img = imagecreatetruecolor($this->tamano + 20, $this->tamano + 20);

        list($r, $g, $b) = sscanf($this->color, "#%02x%02x%02x");

        $color = imagecolorallocate($img, $r, $g, $b);

        // Reservamos también el color blanco para usarlo como fondo.
        $blanco = imagecolorallocate($img, 255, 255, 255);

        imagefill($img, 0, 0, $blanco);

        // imagefilledrectangle(imagen, x1, y1, x2, y2, color)
        // Dibuja un rectángulo relleno definiendo las coordenadas de la esquina superior izquierda (x1, y1)
        // y la esquina inferior derecha (x2, y2). 
        // Empezamos en (10,10) para respetar el margen y sumamos el tamaño del lado a las coordenadas finales.
        imagefilledrectangle($img, 10, 10, 10 + $this->tamano, 10 + $this->tamano, $color);

        // imagepng() envía la imagen generada al navegador en formato PNG.
        // Si no se indica archivo, se envía directamente a la salida (como una imagen web).
        imagepng($img);

        
        unset($img);
    }
}
?>