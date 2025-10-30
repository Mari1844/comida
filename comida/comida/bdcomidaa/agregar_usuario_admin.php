<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 2) {
    header("Location: login.html");
    exit();
}


$consulta_roles = "SELECT * FROM roles";
$resultado_roles = mysqli_query($conexion, $consulta_roles);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $usuario = mysqli_real_escape_string($conexion, trim($_POST['usuario']));
    $correo = mysqli_real_escape_string($conexion, trim($_POST['correo']));
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $id_rol = (int)$_POST['id_rol'];
    
   
    $verificar = "SELECT id FROM usuarios WHERE usuario = '$usuario' OR correo = '$correo'";
    $resultado_verificar = mysqli_query($conexion, $verificar);
    
    if (mysqli_num_rows($resultado_verificar) > 0) {
        $error = "El nombre de usuario o correo ya están en uso.";
    } else {
        
        $insertar = "INSERT INTO usuarios (nombre, usuario, correo, contrasena, id_rol)
                     VALUES ('$nombre', '$usuario', '$correo', '$contrasena', '$id_rol')";
        
        if (mysqli_query($conexion, $insertar)) {
            $exito = "¡Usuario creado correctamente!";
            // Limpiar campos después del éxito
            $_POST = array();
        } else {
            $error = "Error al crear el usuario. Inténtalo de nuevo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Usuario - Admin - Ñam Ñam</title>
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
    </style>
</head>
<body>
    <form action="agregar_usuario_admin.php" method="POST" id="agregarAdminForm">
        <div class="admin-header">
            <h2> Panel de Administrador</h2>
            <p>Agregar nuevo usuario</p>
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
               value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" 
               placeholder="Nombre completo del usuario"
               required 
               minlength="2" 
               maxlength="50">
        
        <label for="usuario"> Nombre de usuario:</label>
        <input type="text" 
               name="usuario" 
               id="usuario"
               value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>" 
               placeholder="Nombre de usuario único"
               required 
               minlength="3" 
               maxlength="20" 
               pattern="[a-zA-Z0-9_]+">
        
        <label for="correo"> Correo electrónico:</label>
        <input type="email" 
               name="correo" 
               id="correo"
               value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>" 
               placeholder="correo@ejemplo.com"
               required>
        
        <label for="contrasena"> Contraseña:</label>
        <input type="password" 
               name="contrasena" 
               id="contrasena"
               placeholder="Mínimo 6 caracteres"
               required 
               minlength="6" 
               maxlength="50">
        
        <label for="id_rol"> Rol del usuario:</label>
        <select name="id_rol" id="id_rol" required>
            <option value="">-- Selecciona un rol --</option>
            <?php while($rol = mysqli_fetch_assoc($resultado_roles)): ?>
                <option value="<?php echo $rol['id']; ?>" 
                        <?php echo (isset($_POST['id_rol']) && $_POST['id_rol'] == $rol['id']) ? 'selected' : ''; ?>>
                    <?php 
                    if($rol['id'] == 1) echo '🍽️ ';
                    if($rol['id'] == 2) echo '👨‍🍳 ';
                    echo $rol['nombre_rol']; 
                    ?>
                </option>
            <?php endwhile; ?>
        </select>
        
        <button type="submit">➕ Crear Usuario</button>
        
        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <a href="inicio_admin.php" style="flex: 1; text-align: center;">
                ← Volver al Panel
            </a>
        </div>
    </form>

    <script>
        
        document.getElementById('agregarAdminForm').addEventListener('submit', function(e) {
            const usuario = document.querySelector('input[name="usuario"]').value;
            const contrasena = document.querySelector('input[name="contrasena"]').value;
            
           
            if (!/^[a-zA-Z0-9_]+$/.test(usuario)) {
                e.preventDefault();
                alert(' El nombre de usuario solo puede contener letras, números y guiones bajos');
                return;
            }
            
            
            if (contrasena.length < 6) {
                e.preventDefault();
                alert(' La contraseña debe tener al menos 6 caracteres');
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