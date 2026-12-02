<?php
    // Crea una cookie llamada Fecha con la fecha y hora actual
    setcookie('Fecha', date('Y-m-d H:i:s'), time() + 3600);

    // Crea una cookie array llamada preferencias con dos valores dentro
    setcookie('preferencias[idioma]', 'espanol');
    setcookie('preferencias[fondo]', 'rojo');
?>