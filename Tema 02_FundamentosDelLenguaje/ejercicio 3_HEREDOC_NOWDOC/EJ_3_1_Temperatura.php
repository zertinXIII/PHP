<?php
$temperaturas = array();
$temperaturas['Caja_1'] = array(1,1,2,3,2,1,2,3,3,3,2,1,3,4);
$temperaturas['Caja_2'] = array(0,0,3,2,4,3,2,0,1,2,3,4,2,1);
$temperaturas['Caja_3'] = array(3,1,2,3,5,2,2,0,1,2,3,4,2,1);
$temperaturas['Caja_4'] = array(2,2,2,3,5,2,3,2,0,1,2,3,0,1);
$temperaturas['Caja_5'] = array(0,3,2,3,5,2,3,2,0,1,2,3,0,1);
?>
<?php
// --- CABECERA HTML con HEREDOC ---
// Usamos HEREDOC (<<<HTML) porque NO hay variables PHP dentro de este bloque.
// Si no hubiera variables, también podríamos usar NOWDOC (<<<'HTML').
echo <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cajas con temperaturas > 4º</title>
    <link rel="stylesheet" href="EJ_3_1_temperatura.css">
</head>
<body>
    <h2>Cajas con temperatura superior a 4º</h2>
    <table>
        <tr>
            <th>Caja</th>
            <th>Temperaturas registradas</th>
            <th>¿Ha superado los 4º?</th>
        </tr>
HTML;
// ↑↑↑ El cierre HTML; DEBE ir pegado al margen izquierdo, sin espacios.
?>

<?php
// --- FILAS DE LA TABLA con HEREDOC ---
foreach ($temperaturas as $caja => $valores) {

    $supero = false;

    foreach ($valores as $t) {
        if ($t > 4) {
            $supero = true;
            break;
        }
    }

    // Preparamos las variables ANTES del Heredoc para que quede más limpio
    $lista_temperaturas = implode(", ", $valores);
    $clase = $supero ? "alerta" : "ok";
    $texto = $supero ? "Sí" : "No";

    // HEREDOC para la fila: aquí SÍ necesitamos interpolación ($caja, $lista_temperaturas...)
    echo <<<FILA
        <tr>
            <td>$caja</td>
            <td>$lista_temperaturas</td>
            <td class='$clase'>$texto</td>
        </tr>
FILA;
// ↑↑↑ El cierre FILA; también pegado al margen izquierdo.
}
?>

<?php
// --- CIERRE HTML con NOWDOC ---
// Aquí usamos NOWDOC (<<<'HTML') porque NO hay ninguna variable PHP.
// Es más seguro y deja claro que este bloque es HTML puro.
echo <<<'HTML'
    </table>
</body>
</html>
HTML;
// ↑↑↑ El cierre HTML; pegado al margen izquierdo.
?>