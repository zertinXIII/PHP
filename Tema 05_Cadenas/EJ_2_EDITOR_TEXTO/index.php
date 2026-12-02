<?php
    require "funciones/funciones.php";

    // 1. Variables
    $textoXdefecto = "Esto es un texto para probar las funciones. ";
    $texto = $_POST['texto_area'] ?? $textoXdefecto; 
    $palabra = $_POST['palabra_accion'] ?? "";
    $reemplazo = $_POST['palabra_reemplazo'] ?? "";
    $mensaje = "";

    // 2. Lógica de los botones
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $accion = $_POST['accion'] ?? "";

        // Solo comprobamos que haya palabra si la acción lo requiere
        if ($accion == 'remark' && $palabra != "") $texto = remarcarPalabra($texto, $palabra);
        if ($accion == 'remove' && $palabra != "") $texto = removerPalabra($texto, $palabra);
        if ($accion == 'replace' && $palabra != "") $texto = reemplazarPalabra($texto, $palabra, $reemplazo);
        
        if ($accion == 'count_words' && $palabra != "") {
            $mensaje = "La palabra '$palabra' aparece " . contarPalabra($texto, $palabra) . " veces.";
        }
        if ($accion == 'count_vowels') $mensaje = "El texto contiene " . contarVocales($texto) . " vocales.";
        
        if ($accion == 'lower') $texto = ponerMinusculas($texto);
        if ($accion == 'upper') $texto = ponerMayusculas($texto);
        
        if ($accion == 'refresh') { 
            $texto = $textoXdefecto; 
            $palabra = ""; 
            $reemplazo = ""; 
            $mensaje = ""; 
        }
    }

    // 3. Preparar el texto para mostrar la negrita en el DIV
    // htmlspecialchars protege el código. str_ireplace devuelve la etiqueta <b> a la normalidad.
    $textoConNegrita = str_ireplace(array('&lt;b&gt;', '&lt;/b&gt;'), array('<b>', '</b>'), htmlspecialchars($texto));
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITOR DE TEXTO</title>
    <link rel="stylesheet" href="./css/style.css">
</head> 

<body>
    <div class="header"> EDITOR DE TEXTO </div>

    <form action="" method="post">
        <div class="top-bar">
            <button type="submit" name="accion" value="refresh" class="btn-refresh">REFRESH</button>
        </div>

        <div class="contenedor">
            <div class="panel-izquierdo">
                <input type="text" name="palabra_accion" placeholder="Escribe una palabra..." value="<?= htmlspecialchars($palabra) ?>">
                
                <button type="submit" name="accion" value="remark"> REMARK</button>
                <button type="submit" name="accion" value="remove"> REMOVE</button>
                <button type="submit" name="accion" value="replace"> REPLACE</button>
                
                <input type="text" name="palabra_reemplazo" placeholder="Texto de reemplazo..." value="<?= htmlspecialchars($reemplazo) ?>">
                
                <button type="submit" name="accion" value="count_words"> COUNT WORDS</button>
                <button type="submit" name="accion" value="count_vowels"> COUNT VOWELS</button>
                <button type="submit" name="accion" value="lower"> LOWER CASE</button>
                <button type="submit" name="accion" value="upper"> UPPER CASE</button>
            </div>


            <!-- PANEL DERECHO -->
            <div class="panel-derecho">
                
                <!-- Aquí mostramos el mensaje si existe -->
                <?php 
                if ($mensaje != "") { 
                    echo "<div class='resultado'>" . $mensaje . "</div>"; 
                } 
                ?>
                
                <!-- Textarea normal -->
                <textarea name="texto_area" class="editor-texto"><?php echo htmlspecialchars($texto); ?></textarea>
                
                <!-- Div para ver la negrita -->
                <p class="titulo-resultado">Resultado final:</p>
                <div class="area-renderizada">
                    <?php echo $textoConNegrita; ?>
                </div>
        </div>
    </form> 
</body>
</html>