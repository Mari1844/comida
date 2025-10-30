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


$consulta = "SELECT u.*, r.nombre_rol FROM usuarios u 
             JOIN roles r ON u.id_rol = r.id 
             WHERE u.id = '$id_usuario_editar'";
$resultado = mysqli_query($conexion, $consulta);
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    header("Location: inicio_admin.php");
    exit();
}


$consulta_roles = "SELECT * FROM roles";
$resultado_roles = mysqli_query($conexion, $consulta_roles);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $usuario_nuevo = mysqli_real_escape_string($conexion, trim($_POST['usuario']));
    $correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
    $id_rol = (int)$_POST['id_rol'];
    
    
    $verificar = "SELECT id FROM usuarios WHERE (usuario = '$usuario_nuevo' OR correo = '$correo') AND id != '$id_usuario_editar'";
    $resultado_verificar = mysqli_query($conexion, $verificar);
    
    if (mysqli_num_rows($resultado_verificar) > 0) {
        $error = "El nombre de usuario o correo ya están en uso por otro usuario.";
    } else {
       
        $actualizar = "UPDATE usuarios SET 
                       nombre = '$nombre', 
                       usuario = '$usuario_nuevo', 
                       correo = '$correo',
                       id_rol = '$id_rol'
                       WHERE id = '$id_usuario_editar'";
        
        if (mysqli_query($conexion, $actualizar)) {
            $exito = "¡Usuario actualizado correctamente!";
            
            
            $consulta = "SELECT u.*, r.nombre_rol FROM usuarios u 
                        JOIN roles r ON u.id_rol = r.id 
                        WHERE u.id = '$id_usuario_editar'";
            $resultado = mysqli_query($conexion, $consulta);
            $usuario = mysqli_fetch_assoc($resultado);
        } else {
            $error = "Error al actualizar el usuario. Inténtalo de nuevo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Admin - Ñam Ñam</title>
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
        }
        
        .user-info h4 {
            color: #2E5939;
            margin: 0 0 10px 0;
        }
        
        .user-info p {
            margin: 5px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <form action="editar_usuario_admin.php?id=<?php echo $id_usuario_editar; ?>" method="POST" id="editarAdminForm">
        <div class="admin-header">
            <h2> Panel de Administrador</h2>
            <p>Editando usuario</p>
        </div>
        
        <div class="user-info">
            <h4> Información actual del usuario</h4>
            <p><strong>ID:</strong> <?php echo $usuario['id']; ?></p>
            <p><strong>Fecha de registro:</strong> <?php echo date('d/m/Y H:i', strtotime($usuario['fecha_registro'])); ?></p>
            <p><strong>Rol actual:</strong> <?php echo $usuario['nombre_rol']; ?></p>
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
        
        <label for="id_rol"> Rol del usuario:</label>
        <select name="id_rol" id="id_rol" required>
            <?php 
           
            mysqli_data_seek($resultado_roles, 0);
            while($rol = mysqli_fetch_assoc($resultado_roles)): 
            ?>
                <option value="<?php echo $rol['id']; ?>" 
                        <?php echo ($rol['id'] == $usuario['id_rol']) ? 'selected' : ''; ?>>
                    <?php 
                    if($rol['id'] == 1) echo '🍽️ ';
                    if($rol['id'] == 2) echo '👨‍🍳 ';
                    echo $rol['nombre_rol']; 
                    ?>
                </option>
            <?php endwhile; ?>
        </select>
        
        <button type="submit"> Guardar Cambios</button>
        
        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <a href="inicio_admin.php" style="flex: 1; text-align: center;">
                ← Volver al Panel
            </a>
            <a href="cambiar_contrasena_admin.php?id=<?php echo $id_usuario_editar; ?>" style="flex: 1; text-align: center;">
                 Cambiar Contraseña
            </a>
        </div>
    </form>

    <script>
        /
        document.getElementById('editarAdminForm').addEventListener('submit', function(e) {
            const usuario = document.querySelector('input[name="usuario"]').value;
            
            
            if (!/^[a-zA-Z0-9_]+$/.test(usuario)) {
                e.preventDefault();
                alert(' El nombre de usuario solo puede contener letras, números y guiones bajos');
                return;
            }
        });

       
        const inputs = document.querySelectorAll('input, select');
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