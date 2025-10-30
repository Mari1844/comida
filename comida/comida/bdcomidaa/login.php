<?php
session_start();
include('db.php');

// Verificar que los campos estén presentes
if (!isset($_POST['usuario']) || !isset($_POST['contrasena'])) {
    die("❌ Error: Todos los campos son obligatorios.");
}

$usuario = mysqli_real_escape_string($conexion, trim($_POST['usuario']));
$contrasena = $_POST['contrasena'];

$consulta = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$resultado = mysqli_query($conexion, $consulta);

if (mysqli_num_rows($resultado) > 0) {
    $fila = mysqli_fetch_assoc($resultado);
    
    // Verificar contraseña
    if (password_verify($contrasena, $fila['contrasena'])) {
        $_SESSION['id_usuario'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['id_rol'];

        // Redirigir según el rol
        if ($fila['id_rol'] == 1) {
            header("Location: inicio_usuario.php");
        } else {
            header("Location: inicio_admin.php");
        }
        exit();
    } else {
        // Error de contraseña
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
                <h2>❌ Error de inicio de sesión</h2>
                <div class="mensaje error">
                    La contraseña es incorrecta.
                </div>
                <a href="login.html">🔄 Intentar de nuevo</a>
                <a href="registro.html">📝 Crear cuenta</a>
                <a href="../index.html">🏠 Volver al inicio</a>
            </form>
        </body>
        </html>';
    }
} else {
    // Usuario no encontrado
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
            <h2>❌ Error de inicio de sesión</h2>
            <div class="mensaje error">
                El usuario no existe.
            </div>
            <a href="login.html">🔄 Intentar de nuevo</a>
            <a href="registro.html">📝 Crear cuenta</a>
            <a href="../index.html">🏠 Volver al inicio</a>
        </form>
    </body>
    </html>';
}

mysqli_close($conexion);
?>
