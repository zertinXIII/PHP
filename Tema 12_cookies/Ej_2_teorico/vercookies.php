<?php

    // BORRAR LA COOKIE: Se pone '' (vacío) y se le resta tiempo (time() - 3600)
    setcookie('Fecha', '', time() - 3600);
    // var_dump sirve para imprimir en pantalla todo el contenido de una variable
    var_dump($_COOKIE);
?>