<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmar_eliminacion'])) {
    $contrasena = $_POST['contrasena'];
    
    
    $consulta = "SELECT contrasena, nombre FROM usuarios WHERE id = '$id_usuario'";
    $resultado = mysqli_query($conexion, $consulta);
    $usuario = mysqli_fetch_assoc($resultado);
    
    if (password_verify($contrasena, $usuario['contrasena'])) {
       
        $eliminar = "DELETE FROM usuarios WHERE id = '$id_usuario'";
        
        if (mysqli_query($conexion, $eliminar)) {
            
            session_destroy();
            
            echo '<!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Cuenta Eliminada - Ñam Ñam</title>
                <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
                <link rel="stylesheet" href="estilos.css">
            </head>
            <body>
                <form style="text-align: center;">
                    <h2>Cuenta Eliminada</h2>
                    <div class="mensaje exito">
                        Tu cuenta ha sido eliminada correctamente.<br>
                        ¡Esperamos verte de nuevo en Ñam Ñam!
                    </div>
                    <a href="../index.html"> Volver al inicio</a>
                </form>
            </body>
            </html>';
            exit();
        } else {
            $error = "Error al eliminar la cuenta. Inténtalo de nuevo.";
        }
    } else {
        $error = "Contraseña incorrecta.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Cuenta - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        .warning-box {
            background: rgba(220, 53, 69, 0.1);
            border: 2px solid #dc3545;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        
        .warning-icon {
            font-size: 3rem;
            color: #dc3545;
            margin-bottom: 10px;
        }
        
        .btn-danger-confirm {
            background: #dc3545;
            color: white;
            border: 2px solid #dc3545;
        }
        
        .btn-danger-confirm:hover {
            background: #c82333;
            border-color: #c82333;
        }
    </style>
</head>
<body>
    <form action="eliminar_cuenta.php" method="POST" id="eliminarForm">
        <h2> Eliminar Cuenta</h2>
        
        <div class="warning-box">
            <div class="warning-icon">⚠️</div>
            <h3 style="color: #dc3545; margin: 10px 0;">¡ATENCIÓN!</h3>
            <p style="color: #666; margin: 0;">
                Esta acción eliminará permanentemente tu cuenta y todos tus datos.<br>
                <strong>No se puede deshacer.</strong>
            </p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="mensaje error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <label for="contrasena"> Confirma tu contraseña para continuar:</label>
        <input type="password" 
               name="contrasena" 
               id="contrasena"
               placeholder="Ingresa tu contraseña actual" 
               required>
        
        <input type="hidden" name="confirmar_eliminacion" value="1">
        
        <button type="submit" class="btn-danger-confirm" id="btnEliminar" disabled>
             Eliminar Mi Cuenta Permanentemente
        </button>
        
        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <a href="perfil_usuario.php" style="flex: 1; text-align: center;">
                ← Cancelar y Volver
            </a>
        </div>
    </form>

    <script>
        
        document.getElementById('contrasena').addEventListener('input', function() {
            const btn = document.getElementById('btnEliminar');
            if (this.value.length > 0) {
                btn.disabled = false;
                btn.style.opacity = '1';
            } else {
                btn.disabled = true;
                btn.style.opacity = '0.5';
            }
        });

       
        document.getElementById('eliminarForm').addEventListener('submit', function(e) {
            const confirmacion = confirm(
                ' ¿Estás COMPLETAMENTE seguro?\n\n' +
                'Esta acción eliminará permanentemente:\n' +
                '• Tu cuenta de usuario\n' +
                '• Toda tu información personal\n' +
                '• Tu historial en la plataforma\n\n' +
                'Esta acción NO SE PUEDE DESHACER.\n\n' +
                '¿Deseas continuar?'
            );
            
            if (!confirmacion) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

<?php mysqli_close($conexion); ?>