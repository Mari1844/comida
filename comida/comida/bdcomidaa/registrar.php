<?php
include('db.php');

// Verificar que todos los campos estén presentes
if (!isset($_POST['nombre']) || !isset($_POST['usuario']) || !isset($_POST['correo']) || !isset($_POST['contrasena']) || !isset($_POST['id_rol'])) {
    die(" Error: Todos los campos son obligatorios.");
}

$nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
$usuario = mysqli_real_escape_string($conexion, trim($_POST['usuario']));
$correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
$id_rol = (int)$_POST['id_rol'];

// Verificar si el usuario ya existe
$verificar_usuario = "SELECT id FROM usuarios WHERE usuario = '$usuario' OR correo = '$correo'";
$resultado_verificar = mysqli_query($conexion, $verificar_usuario);

if (mysqli_num_rows($resultado_verificar) > 0) {
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - Ñam Ñam</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
        <form style="text-align: center;">
            <h2> Error en el registro</h2>
            <div class="mensaje error">
                El nombre de usuario o correo electrónico ya están en uso.
            </div>
            <a href="registro.html"> Intentar de nuevo</a>
            <a href="../index.html"> Volver al inicio</a>
        </form>
    </body>
    </html>';
} else {
    // Insertar nuevo usuario
    $sql = "INSERT INTO usuarios (nombre, usuario, correo, contrasena, id_rol)
            VALUES ('$nombre', '$usuario', '$correo', '$contrasena', '$id_rol')";

    if (mysqli_query($conexion, $sql)) {
        echo '<!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registro Exitoso - Ñam Ñam</title>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="estilos.css">
        </head>
        <body>
            <form style="text-align: center;">
                <h2> ¡Registro exitoso!</h2>
                <div class="mensaje exito">
                    ¡Bienvenido a Ñam Ñam, ' . htmlspecialchars($nombre) . '!<br>
                    Tu cuenta ha sido creada correctamente.
                </div>
                <a href="login.html"> Iniciar sesión</a>
                <a href="../index.html"> Volver al inicio</a>
            </form>
        </body>
        </html>';
    } else {
        echo '<!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error - Ñam Ñam</title>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="estilos.css">
        </head>
        <body>
            <form style="text-align: center;">
                <h2> Error en el registro</h2>
                <div class="mensaje error">
                    Hubo un problema al crear tu cuenta. Por favor, inténtalo de nuevo.
                </div>
                <a href="registro.html"> Intentar de nuevo</a>
                <a href="../index.html"> Volver al inicio</a>
            </form>
        </body>
        </html>';
    }
}

mysqli_close($conexion);
?>
