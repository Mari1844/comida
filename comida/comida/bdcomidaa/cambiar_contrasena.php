<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contrasena_actual = $_POST['contrasena_actual'];
    $contrasena_nueva = $_POST['contrasena_nueva'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    
    
    $consulta = "SELECT contrasena FROM usuarios WHERE id = '$id_usuario'";
    $resultado = mysqli_query($conexion, $consulta);
    $usuario = mysqli_fetch_assoc($resultado);
    
    
    if (!password_verify($contrasena_actual, $usuario['contrasena'])) {
        $error = "La contraseña actual es incorrecta.";
    } elseif ($contrasena_nueva !== $confirmar_contrasena) {
        $error = "Las contraseñas nuevas no coinciden.";
    } elseif (strlen($contrasena_nueva) < 6) {
        $error = "La nueva contraseña debe tener al menos 6 caracteres.";
    } else {
        // Actualizar contraseña
        $contrasena_hash = password_hash($contrasena_nueva, PASSWORD_DEFAULT);
        $actualizar = "UPDATE usuarios SET contrasena = '$contrasena_hash' WHERE id = '$id_usuario'";
        
        if (mysqli_query($conexion, $actualizar)) {
            $exito = "¡Contraseña actualizada correctamente!";
        } else {
            $error = "Error al actualizar la contraseña. Inténtalo de nuevo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <form action="cambiar_contrasena.php" method="POST" id="cambiarForm">
        <h2> Cambiar Contraseña</h2>
        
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
        
        <label for="contrasena_actual"> Contraseña actual:</label>
        <input type="password" 
               name="contrasena_actual" 
               id="contrasena_actual"
               placeholder="Ingresa tu contraseña actual" 
               required>
        
        <label for="contrasena_nueva"> Nueva contraseña:</label>
        <input type="password" 
               name="contrasena_nueva" 
               id="contrasena_nueva"
               placeholder="Mínimo 6 caracteres" 
               required 
               minlength="6">
        
        <label for="confirmar_contrasena"> Confirmar nueva contraseña:</label>
        <input type="password" 
               name="confirmar_contrasena" 
               id="confirmar_contrasena"
               placeholder="Repite la nueva contraseña" 
               required 
               minlength="6">
        
        <button type="submit"> Cambiar Contraseña</button>
        
        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <a href="perfil_usuario.php" style="flex: 1; text-align: center;">
                ← Volver al Perfil
            </a>
            <a href="editar_perfil.php" style="flex: 1; text-align: center;">
                 Editar Datos
            </a>
        </div>
    </form>

    <script>
       
        document.getElementById('cambiarForm').addEventListener('submit', function(e) {
            const nuevaContrasena = document.getElementById('contrasena_nueva').value;
            const confirmarContrasena = document.getElementById('confirmar_contrasena').value;
            
            if (nuevaContrasena.length < 6) {
                e.preventDefault();
                alert(' La nueva contraseña debe tener al menos 6 caracteres');
                return;
            }
            
            if (nuevaContrasena !== confirmarContrasena) {
                e.preventDefault();
                alert(' Las contraseñas no coinciden');
                return;
            }
        });

       
        document.getElementById('confirmar_contrasena').addEventListener('input', function() {
            const nueva = document.getElementById('contrasena_nueva').value;
            const confirmar = this.value;
            
            if (nueva && confirmar) {
                if (nueva === confirmar) {
                    this.style.borderColor = '#A8D87E';
                    this.style.background = 'rgba(168, 216, 126, 0.1)';
                } else {
                    this.style.borderColor = '#dc3545';
                    this.style.background = 'rgba(220, 53, 69, 0.1)';
                }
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