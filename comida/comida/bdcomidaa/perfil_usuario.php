<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];


$consulta = "SELECT u.*, r.nombre_rol FROM usuarios u 
             JOIN roles r ON u.id_rol = r.id 
             WHERE u.id = '$id_usuario'";
$resultado = mysqli_query($conexion, $consulta);
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        .perfil-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .perfil-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(168, 216, 126, 0.1);
            border-radius: 15px;
            border: 2px solid #A8D87E;
        }
        
        .perfil-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2E5939, #A8D87E);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 15px;
        }
        
        .info-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: 1px solid rgba(168, 216, 126, 0.3);
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #2E5939;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-value {
            color: #666;
            font-weight: 500;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2E5939, #A8D87E);
            color: white;
            border-color: #2E5939;
        }
        
        .btn-secondary {
            background: transparent;
            color: #2E5939;
            border-color: #A8D87E;
        }
        
        .btn-danger {
            background: transparent;
            color: #dc3545;
            border-color: #dc3545;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #A8D87E, #2E5939);
        }
        
        .btn-secondary:hover {
            background: #A8D87E;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc3545;
            color: white;
        }
        
        .rol-badge {
            background: linear-gradient(135deg, #2E5939, #A8D87E);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        @media (max-width: 480px) {
            .btn-group {
                flex-direction: column;
            }
            
            .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="perfil-container">
        <div class="perfil-header">
            <div class="perfil-avatar">
                <?php echo strtoupper(substr($usuario['nombre'], 0, 1)); ?>
            </div>
            <h1 style="color: #2E5939; margin: 0;">Mi Perfil</h1>
            <p style="color: #666; margin: 5px 0 0;">Gestiona tu información personal</p>
        </div>
        
        <div class="info-card">
            <h3 style="color: #2E5939; margin-bottom: 20px;"> Información Personal</h3>
            
            <div class="info-row">
                <span class="info-label"> Nombre completo:</span>
                <span class="info-value"><?php echo htmlspecialchars($usuario['nombre']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label"> Usuario:</span>
                <span class="info-value"><?php echo htmlspecialchars($usuario['usuario']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label"> Correo:</span>
                <span class="info-value"><?php echo htmlspecialchars($usuario['correo']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label"> Rol:</span>
                <span class="rol-badge"><?php echo htmlspecialchars($usuario['nombre_rol']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label"> Miembro desde:</span>
                <span class="info-value"><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></span>
            </div>
        </div>
        
        <div class="btn-group">
            <a href="editar_perfil.php" class="btn btn-primary">
                 Editar Perfil
            </a>
            <a href="cambiar_contrasena.php" class="btn btn-secondary">
                 Cambiar Contraseña
            </a>
            <a href="../inicio.php" class="btn btn-secondary">
                 Volver al Inicio
            </a>
            <a href="eliminar_cuenta.php" class="btn btn-danger" onclick="return confirm(' ¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')">
                 Eliminar Cuenta
            </a>
        </div>
    </div>
</body>
</html>

<?php mysqli_close($conexion); ?>