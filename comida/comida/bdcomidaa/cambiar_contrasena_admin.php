<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 2) {
    header("Location: login.html");
    exit();
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: inicio_admin.php");
    exit();
}

$id_usuario_editar = (int)$_GET['id'];


$consulta = "SELECT nombre, usuario FROM usuarios WHERE id = '$id_usuario_editar'";
$resultado = mysqli_query($conexion, $consulta);
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    header("Location: inicio_admin.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contrasena_nueva = $_POST['contrasena_nueva'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    
    if ($contrasena_nueva !== $confirmar_contrasena) {
        $error = "Las contraseñas no coinciden.";
    } elseif (strlen($contrasena_nueva) < 6) {
        $error = "La nueva contraseña debe tener al menos 6 caracteres.";
    } else {
       
        $contrasena_hash = password_hash($contrasena_nueva, PASSWORD_DEFAULT);
        $actualizar = "UPDATE usuarios SET contrasena = '$contrasena_hash' WHERE id = '$id_usuario_editar'";
        
        if (mysqli_query($conexion, $actualizar)) {
            $exito = "¡Contraseña actualizada correctamente para " . htmlspecialchars($usuario['nombre']) . "!";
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
    <title>Cambiar Contraseña - Admin - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #2E5939, #A8D87E);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .user-info {
            background: rgba(168, 216, 126, 0.1);
            border: 2px solid #A8D87E;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <form action="cambiar_contrasena_admin.php?id=<?php echo $id_usuario_editar; ?>" method="POST" id="cambiarAdminForm">
        <div class="admin-header">
            <h2> Panel de Administrador</h2>
            <p>Cambiar contraseña de usuario</p>
        </div>
        
        <div class="user-info">
            <h4 style="color: #2E5939; margin: 0 0 10px 0;">👤 Usuario seleccionado</h4>
            <p style="margin: 0; color: #666;">
                <strong><?php echo htmlspecialchars($usuario['nombre']); ?></strong><br>
                <small>@<?php echo htmlspecialchars($usuario['usuario']); ?></small>
            </p>
        </div>
        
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
            <a href="editar_usuario_admin.php?id=<?php echo $id_usuario_editar; ?>" style="flex: 1; text-align: center;">
                ← Volver a Editar
            </a>
            <a href="inicio_admin.php" style="flex: 1; text-align: center;">
                 Panel Admin
            </a>
        </div>
    </form>

    <script>
        
        document.getElementById('cambiarAdminForm').addEventListener('submit', function(e) {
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