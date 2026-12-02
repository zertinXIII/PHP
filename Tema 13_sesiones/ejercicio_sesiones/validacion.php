<?php
session_start(); // Activa las sesiones para poder usar $_SESSION

if (empty($_POST)) { // Si alguien entra directamente sin enviar el formulario
    header("Location: index.php"); // Lo mandamos al formulario
    exit(); // Paramos el script
}

// Función que revisa los datos y devuelve un array con los errores encontrados
function validarFormulario(array $datosFormulario, array $usuariosGuardados): array {
    $errores = []; // Aquí guardamos los errores (campo => mensaje)
    $ciudadesEspañolas = ['madrid', 'barcelona', 'sevilla', 'malaga', 'granada']; // Ciudades permitidas

    // Recorremos los campos que no pueden estar vacíos
    foreach (['usuario', 'name', 'apellidos', 'pais', 'estudios', 'idiomas'] as $campo) {
        if (empty($datosFormulario[$campo])) { // Si el campo está vacío
            $errores[$campo] = "Este campo es obligatorio."; // Guardamos el error
        }
    }

    // Solo revisamos el usuario si no está vacío
    if (!isset($errores['usuario'])) {
        $usuario = $datosFormulario['usuario']; // Guardamos el usuario en una variable

        $tieneMayuscula = preg_match('/[A-Z]/', $usuario); // 1 si hay alguna mayúscula
        $tieneMinuscula = preg_match('/[a-z]/', $usuario); // 1 si hay alguna minúscula
        $tieneNumero = preg_match('/[0-9]/', $usuario); // 1 si hay algún número

        if (!$tieneMayuscula || !$tieneMinuscula || !$tieneNumero) { // Si falta alguna de las tres
            $errores['usuario'] = "Debe contener mayúsculas, minúsculas y números."; // Guardamos el error
        }

        foreach ($usuariosGuardados as $usuarioGuardado) { // Recorremos los usuarios ya registrados
            if ($usuarioGuardado['usuario'] === $usuario) { // Si alguno tiene el mismo usuario
                $errores['usuario'] = "Este usuario ya existe."; // Guardamos el error
            }
        }
    }

    $dni = strtoupper($datosFormulario['dni'] ?? ''); // DNI en mayúsculas
    $letrasDni = "TRWAGMYFPDXBNJZSQVHLCKE"; // Letras del DNI según el resto de dividir entre 23

    if (!preg_match('/^[0-9]{8}[A-Z]$/', $dni)) { // Si no son 8 números y 1 letra
        $errores['dni'] = "Formato de DNI incorrecto."; // Guardamos el error
    } else { // Si el formato es correcto, comprobamos la letra
        $numeroDni = (int) substr($dni, 0, 8); // Los 8 números como entero
        $letraCorrecta = $letrasDni[$numeroDni % 23]; // Letra que le corresponde
        if ($letraCorrecta !== $dni[8]) { // Si la letra escrita no coincide
            $errores['dni'] = "La letra del DNI no es correcta."; // Guardamos el error
        }
    }

    if (!in_array(strtolower($datosFormulario['city'] ?? ''), $ciudadesEspañolas)) { // Si la ciudad no está en la lista
        $errores['city'] = "La ciudad debe ser de España."; // Guardamos el error
    }

    if (!is_numeric($datosFormulario['edad'] ?? '') || $datosFormulario['edad'] < 18) { // Si no es número o es menor de 18
        $errores['edad'] = "Debes ser mayor de 18 años."; // Guardamos el error
    }

    if (!preg_match('/^[0-9]{5}$/', $datosFormulario['cp'] ?? '')) { // Si el CP no son 5 números
        $errores['cp'] = "El código postal debe tener 5 números."; // Guardamos el error
    }

    return $errores; // Devolvemos los errores (vacío si todo está bien)
}

$usuariosGuardados = []; // Por defecto no hay usuarios
if (file_exists('users.json')) { // Si el archivo existe
    $contenido = json_decode(file_get_contents('users.json'), true); // Lo leemos y pasamos a array
    if (is_array($contenido)) { // Solo lo usamos si es un array (si estaba vacío devuelve null)
        $usuariosGuardados = $contenido; // Guardamos los usuarios leídos
    }
}

$errores = validarFormulario($_POST, $usuariosGuardados); // Validamos los datos

if (count($errores) > 0) { // Si hay algún error
    $_SESSION['errores'] = $errores; // Guardamos los errores para mostrarlos en index.php
    $_SESSION['datos'] = $_POST; // Guardamos lo escrito para no perderlo
    header("Location: index.php"); // Volvemos al formulario
} else { // Si todo está bien
    $usuariosGuardados[] = [ // Añadimos el nuevo usuario
        'usuario' => $_POST['usuario'], // Su usuario
        'name'    => $_POST['name'] // Su nombre
    ];
    file_put_contents('users.json', json_encode($usuariosGuardados)); // Guardamos todo en users.json
    $_SESSION['name'] = $_POST['name']; // Guardamos el nombre en la sesión para la bienvenida
    header("Location: bienvenida.php"); // Vamos a la bienvenida
}
exit(); // Paramos el script tras redirigir