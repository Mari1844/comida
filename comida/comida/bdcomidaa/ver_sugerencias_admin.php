<?php
session_start();
include('db.php');


if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 2) {
    header("Location: login.html");
    exit();
}


if (isset($_POST['actualizar_estado'])) {
    $id_sugerencia = (int)$_POST['id_sugerencia'];
    $nuevo_estado = mysqli_real_escape_string($conexion, $_POST['estado']);
    
    $actualizar = "UPDATE sugerencias SET estado = '$nuevo_estado' WHERE id = '$id_sugerencia'";
    if (mysqli_query($conexion, $actualizar)) {
        $mensaje_exito = "Estado actualizado correctamente.";
    } else {
        $mensaje_error = "Error al actualizar el estado.";
    }
}


if (isset($_GET['eliminar'])) {
    $id_eliminar = (int)$_GET['eliminar'];
    $eliminar = "DELETE FROM sugerencias WHERE id = '$id_eliminar'";
    if (mysqli_query($conexion, $eliminar)) {
        $mensaje_exito = "Sugerencia eliminada correctamente.";
    } else {
        $mensaje_error = "Error al eliminar la sugerencia.";
    }
}


$consulta = "SELECT s.*, u.nombre, u.usuario 
             FROM sugerencias s 
             LEFT JOIN usuarios u ON s.id_usuario = u.id 
             ORDER BY s.fecha_creacion DESC";
$resultado = mysqli_query($conexion, $consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Sugerencias - Admin - Ñam Ñam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="panel.css">
    <style>
        .sugerencia-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #A8D87E;
        }
        
        .sugerencia-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .sugerencia-titulo {
            color: #2E5939;
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            flex: 1;
        }
        
        .sugerencia-meta {
            color: #666;
            font-size: 0.9rem;
            text-align: right;
        }
        
        .sugerencia-mensaje {
            color: #555;
            line-height: 1.6;
            margin: 15px 0;
            padding: 15px;
            background: rgba(168, 216, 126, 0.05);
            border-radius: 8px;
        }
        
        .sugerencia-acciones {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .estado-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .estado-pendiente {
            background: #fff3cd;
            color: #856404;
        }
        
        .estado-revisada {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .estado-implementada {
            background: #d4edda;
            color: #155724;
        }
        
        .form-inline {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .form-inline select {
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 0.9rem;
        }
        
        .btn-small {
            padding: 5px 12px;
            font-size: 0.85rem;
            border-radius: 5px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2E5939;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        .sugerencias-lista {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }
        
        .sugerencias-lista::-webkit-scrollbar {
            width: 8px;
        }
        
        .sugerencias-lista::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .sugerencias-lista::-webkit-scrollbar-thumb {
            background: #A8D87E;
            border-radius: 10px;
        }
        
        .sugerencias-lista::-webkit-scrollbar-thumb:hover {
            background: #2E5939;
        }
    </style>
</head>
<body>
    <div class="panel">
        <h2>📋 Gestión de Sugerencias</h2>
        <p>Administra las sugerencias enviadas por los usuarios</p>
        
        <?php if (isset($mensaje_exito)): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo $mensaje_exito; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($mensaje_error)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                ❌ <?php echo $mensaje_error; ?>
            </div>
        <?php endif; ?>
        
        <?php
        // Calcular estadísticas
        $stats_query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                        SUM(CASE WHEN estado = 'revisada' THEN 1 ELSE 0 END) as revisadas,
                        SUM(CASE WHEN estado = 'implementada' THEN 1 ELSE 0 END) as implementadas
                        FROM sugerencias";
        $stats_result = mysqli_query($conexion, $stats_query);
        $stats = mysqli_fetch_assoc($stats_result);
        ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total de Sugerencias</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['pendientes']; ?></div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['revisadas']; ?></div>
                <div class="stat-label">Revisadas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['implementadas']; ?></div>
                <div class="stat-label">Implementadas</div>
            </div>
        </div>
        
        <?php if (mysqli_num_rows($resultado) > 0): ?>
            <div class="sugerencias-lista">
            <?php while($sugerencia = mysqli_fetch_assoc($resultado)): ?>
                <div class="sugerencia-card">
                    <div class="sugerencia-header">
                        <h3 class="sugerencia-titulo">
                            💡 <?php echo htmlspecialchars($sugerencia['titulo']); ?>
                        </h3>
                        <div class="sugerencia-meta">
                            <strong>👤 <?php echo $sugerencia['nombre'] ? htmlspecialchars($sugerencia['nombre']) : 'Usuario eliminado'; ?></strong><br>
                            <small>📅 <?php echo date('d/m/Y H:i', strtotime($sugerencia['fecha_creacion'])); ?></small>
                        </div>
                    </div>
                    
                    <div class="sugerencia-mensaje">
                        <?php echo nl2br(htmlspecialchars($sugerencia['mensaje'])); ?>
                    </div>
                    
                    <div class="sugerencia-acciones">
                        <span class="estado-badge estado-<?php echo $sugerencia['estado']; ?>">
                            <?php echo ucfirst($sugerencia['estado']); ?>
                        </span>
                        
                        <form method="POST" class="form-inline">
                            <input type="hidden" name="id_sugerencia" value="<?php echo $sugerencia['id']; ?>">
                            <select name="estado">
                                <option value="pendiente" <?php echo $sugerencia['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="revisada" <?php echo $sugerencia['estado'] == 'revisada' ? 'selected' : ''; ?>>Revisada</option>
                                <option value="implementada" <?php echo $sugerencia['estado'] == 'implementada' ? 'selected' : ''; ?>>Implementada</option>
                            </select>
                            <button type="submit" name="actualizar_estado" class="btn btn-small">Actualizar</button>
                        </form>
                        
                        <a href="?eliminar=<?php echo $sugerencia['id']; ?>" 
                           onclick="return confirm('¿Seguro que deseas eliminar esta sugerencia?')" 
                           class="btn eliminar btn-small">🗑️ Eliminar</a>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #666; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <h3>📭 No hay sugerencias</h3>
                <p>Aún no se han enviado sugerencias por parte de los usuarios.</p>
            </div>
        <?php endif; ?>
        
        <div class="botones">
            <a href="inicio_admin.php" class="btn">🏠 Volver al Panel</a>
 
        </div>
    </div>
</body>
</html>

<?php mysqli_close($conexion); ?>