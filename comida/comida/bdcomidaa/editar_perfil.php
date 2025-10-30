<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];


$consulta = "SELECT * FROM usuarios WHERE id = '$id_usuario'";
$resultado = mysqli_query($conexion, $consulta);
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    header("Location: login.html");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $usuario_nuevo = mysqli_real_escape_string($conexion, trim($_POST['usuario']));
    $correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
    
    
    $verificar = "SELECT id FROM usuarios WHERE (usuario = '$usuario_nuevo' OR correo = '$correo') AND id != '$id_usuario'";
    $resultado_verificar = mysqli_query($conexion, $verificar);
    
    if (mysqli_num_rows($resultado_verificar) > 0) {
        $error = "El nombre de usuario o correo ya están en uso por otro usuario.";
    } else {
        
        $actualizar = "UPDATE usuarios SET 
                       nombre = '$nombre', 
                       usuario = '$usuario_nuevo', 
                       correo = '$correo' 
                       WHERE id = '$id_usuario'";
        
        if (mysqli_query($conexion, $actualizar)) {
            $_SESSION['nombre'] = $nombre; // Actualizar sesión
            $exito = "¡Perfil actualizado correctamente!";
            
           
            $consulta = "SELECT * FROM usuarios WHERE id = '$id_usuario'";
            $resultado = mysqli_query($conexion, $consulta);
            $usuario = mysqli_fetch_assoc($resultado);
        } else {
            $error = "Error al actualizar el perfil. Inténtalo de nuevo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <form action="editar_perfil.php" method="POST" id="editarForm">
        <h2> Editar Mi Perfil</h2>
        
        <?php if (isset($exito)): ?>
            <div class="mensaje exito">
                <?php echo $exito; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="mensaje error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <label for="nombre"> Nombre completo:</label>
        <input type="text" 
               name="nombre" 
               id="nombre"
               value="<?php echo htmlspecialchars($usuario['nombre']); ?>" 
               required 
               minlength="2" 
               maxlength="50">
        
        <label for="usuario"> Nombre de usuario:</label>
        <input type="text" 
               name="usuario" 
               id="usuario"
               value="<?php echo htmlspecialchars($usuario['usuario']); ?>" 
               required 
               minlength="3" 
               maxlength="20" 
               pattern="[a-zA-Z0-9_]+">
        
        <label for="correo"> Correo electrónico:</label>
        <input type="email" 
               name="correo" 
               id="correo"
               value="<?php echo htmlspecialchars($usuario['correo']); ?>" 
               required>
        
        <button type="submit"> Guardar Cambios</button>
        
        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <a href="perfil_usuario.php" style="flex: 1; text-align: center;">
                ← Volver al Perfil
            </a>
            <a href="cambiar_contrasena.php" style="flex: 1; text-align: center;">
                 Cambiar Contraseña
            </a>
        </div>
    </form>

    <script>
        
        document.getElementById('editarForm').addEventListener('submit', function(e) {
            const usuario = document.querySelector('input[name="usuario"]').value;
            
            
            if (!/^[a-zA-Z0-9_]+$/.test(usuario)) {
                e.preventDefault();
                alert(' El nombre de usuario solo puede contener letras, números y guiones bajos');
                return;
            }
        });

        
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>

<?php mysqli_close($conexion); ?>