<?php
session_start();
include('db.php');


if (!isset($_POST['titulo']) || !isset($_POST['mensaje'])) {
    die(" Error: Datos incompletos.");
}


$id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : (int)$_POST['id_usuario'];
$titulo = mysqli_real_escape_string($conexion, trim($_POST['titulo']));
$mensaje = mysqli_real_escape_string($conexion, trim($_POST['mensaje']));


if (empty($titulo) || empty($mensaje)) {
    $error = "Todos los campos son obligatorios.";
} elseif (strlen($titulo) < 5) {
    $error = "El título debe tener al menos 5 caracteres.";
} elseif (strlen($mensaje) < 10) {
    $error = "La sugerencia debe tener al menos 10 caracteres.";
} else {
    
    $verificar_tabla = "SHOW TABLES LIKE 'sugerencias'";
    $resultado_tabla = mysqli_query($conexion, $verificar_tabla);
    
    if (mysqli_num_rows($resultado_tabla) == 0) {
       
        $crear_tabla = "CREATE TABLE sugerencias (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_usuario INT NOT NULL,
            titulo VARCHAR(100) NOT NULL,
            mensaje TEXT NOT NULL,
            fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            estado ENUM('pendiente', 'revisada', 'implementada') DEFAULT 'pendiente'
        )";
        
        if (!mysqli_query($conexion, $crear_tabla)) {
            $error = "Error al crear la tabla de sugerencias: " . mysqli_error($conexion);
        }
    }
    
    if (!isset($error)) {
        
        $sql = "INSERT INTO sugerencias (id_usuario, titulo, mensaje)
                VALUES ('$id_usuario', '$titulo', '$mensaje')";
        
        if (mysqli_query($conexion, $sql)) {
            $exito = true;
            $id_sugerencia = mysqli_insert_id($conexion);
        } else {
            $error = "Error al guardar la sugerencia: " . mysqli_error($conexion);
            
            $debug_info = "SQL: $sql | Error: " . mysqli_error($conexion);
        }
    }
}

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($exito) ? 'Sugerencia Enviada' : 'Error'; ?> - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        .result-container {
            max-width: 500px;
            margin: 50px auto;
            text-align: center;
        }
        
        .success-icon, .error-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .success-icon {
            color: #28a745;
        }
        
        .error-icon {
            color: #dc3545;
        }
        
        .result-message {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(168, 216, 126, 0.3);
        }
        
        .result-message h2 {
            color: #2E5939;
            margin-bottom: 15px;
        }
        
        .result-message p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid;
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
    </style>
</head>
<body>
    <div class="result-container">
        <div class="result-message">
            <?php if (isset($exito)): ?>
                <div class="success-icon">🎉</div>
                <h2>¡Sugerencia Enviada!</h2>
                <p>
                    Gracias por compartir tu idea con nosotros. Tu sugerencia "<strong><?php echo htmlspecialchars($titulo); ?></strong>" ha sido recibida correctamente.
                </p>
                <p>
                    Nuestro equipo revisará tu propuesta y la tendrá en cuenta para futuras mejoras de Ñam Ñam.
                </p>
                <?php if (isset($id_sugerencia)): ?>
                <p style="font-size: 0.9em; color: #999;">
                    ID de sugerencia: #<?php echo $id_sugerencia; ?>
                </p>
                <?php endif; ?>
            <?php else: ?>
                <div class="error-icon">❌</div>
                <h2>Error al Enviar</h2>
                <div class="mensaje error">
                    <?php echo $error; ?>
                </div>
                <?php if (isset($debug_info)): ?>
                <details style="margin-top: 15px; text-align: left;">
                    <summary style="cursor: pointer; color: #666;">Información de debug</summary>
                    <pre style="background: #f8f9fa; padding: 10px; border-radius: 5px; font-size: 0.8em; margin-top: 10px; overflow-x: auto;">
<?php echo htmlspecialchars($debug_info); ?>
                    </pre>
                </details>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="btn-group">
                <a href="../inicio.php" class="btn btn-primary">
                     Volver al Inicio
                </a>
                <a href="sugerencias.html" class="btn btn-secondary">
                     Nueva Sugerencia
                </a>
            </div>
        </div>
    </div>

    <script>
        
        <?php if (isset($exito)): ?>
        setTimeout(function() {
            const countdown = document.createElement('p');
            countdown.style.cssText = 'color: #666; font-size: 0.9em; margin-top: 15px;';
            countdown.textContent = 'Redirigiendo al inicio en 5 segundos...';
            document.querySelector('.result-message').appendChild(countdown);
            
            let seconds = 5;
            const interval = setInterval(function() {
                seconds--;
                countdown.textContent = `Redirigiendo al inicio en ${seconds} segundos...`;
                if (seconds <= 0) {
                    clearInterval(interval);
                    window.location.href = '../inicio.php';
                }
            }, 1000);
        }, 2000);
        <?php endif; ?>
    </script>
</body>
</html>
