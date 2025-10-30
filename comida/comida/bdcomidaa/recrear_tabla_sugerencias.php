<?php
include('db.php');

echo "<h2>🔄 Recrear Tabla de Sugerencias</h2>";
echo "<p><strong>⚠️ ADVERTENCIA:</strong> Esto eliminará todos los datos existentes en la tabla de sugerencias.</p>";

// Verificar si se confirmó la acción
if (isset($_GET['confirmar']) && $_GET['confirmar'] == 'si') {
    
    // Eliminar tabla existente si existe
    $eliminar_tabla = "DROP TABLE IF EXISTS sugerencias";
    if (mysqli_query($conexion, $eliminar_tabla)) {
        echo "✅ Tabla anterior eliminada (si existía)<br>";
    } else {
        echo "❌ Error al eliminar tabla anterior: " . mysqli_error($conexion) . "<br>";
    }
    
    // Crear nueva tabla con estructura correcta
    $crear_tabla = "CREATE TABLE sugerencias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        titulo VARCHAR(100) NOT NULL,
        mensaje TEXT NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        estado ENUM('pendiente', 'revisada', 'implementada') DEFAULT 'pendiente'
    )";
    
    if (mysqli_query($conexion, $crear_tabla)) {
        echo "✅ Nueva tabla 'sugerencias' creada correctamente<br>";
        
        // Insertar datos de ejemplo
        $ejemplos = [
            [
                'id_usuario' => 1,
                'titulo' => 'Receta de smoothie verde',
                'mensaje' => 'Me gustaría ver más recetas de smoothies verdes con espinaca y frutas.'
            ],
            [
                'id_usuario' => 1,
                'titulo' => 'Calculadora de macros',
                'mensaje' => 'Sería útil tener una calculadora que muestre los macronutrientes de las recetas.'
            ]
        ];
        
        echo "<br><h3>📝 Insertando datos de ejemplo:</h3>";
        foreach ($ejemplos as $ejemplo) {
            $sql_ejemplo = "INSERT INTO sugerencias (id_usuario, titulo, mensaje) 
                           VALUES ('" . $ejemplo['id_usuario'] . "', '" . 
                           mysqli_real_escape_string($conexion, $ejemplo['titulo']) . "', '" . 
                           mysqli_real_escape_string($conexion, $ejemplo['mensaje']) . "')";
            
            if (mysqli_query($conexion, $sql_ejemplo)) {
                echo "✅ Ejemplo agregado: " . $ejemplo['titulo'] . "<br>";
            } else {
                echo "❌ Error al agregar ejemplo: " . mysqli_error($conexion) . "<br>";
            }
        }
        
        // Mostrar estructura final
        echo "<br><h3>📋 Estructura de la nueva tabla:</h3>";
        $estructura = "DESCRIBE sugerencias";
        $resultado_estructura = mysqli_query($conexion, $estructura);
        
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Por defecto</th><th>Extra</th></tr>";
        
        while ($fila = mysqli_fetch_assoc($resultado_estructura)) {
            echo "<tr>";
            echo "<td>" . $fila['Field'] . "</td>";
            echo "<td>" . $fila['Type'] . "</td>";
            echo "<td>" . $fila['Null'] . "</td>";
            echo "<td>" . $fila['Key'] . "</td>";
            echo "<td>" . $fila['Default'] . "</td>";
            echo "<td>" . $fila['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test de inserción
        echo "<br><h3>🧪 Test de inserción:</h3>";
        $test_sql = "INSERT INTO sugerencias (id_usuario, titulo, mensaje) 
                     VALUES (1, 'Test final', 'Prueba después de recrear la tabla')";
        
        if (mysqli_query($conexion, $test_sql)) {
            $id_test = mysqli_insert_id($conexion);
            echo "✅ Test exitoso. ID: $id_test<br>";
            
            // Eliminar test
            $eliminar_test = "DELETE FROM sugerencias WHERE id = '$id_test'";
            mysqli_query($conexion, $eliminar_test);
            echo "✅ Registro de prueba eliminado<br>";
        } else {
            echo "❌ Error en test: " . mysqli_error($conexion) . "<br>";
        }
        
        echo "<br><div style='background: #d4edda; padding: 15px; border-radius: 5px; color: #155724;'>";
        echo "<h3>🎉 ¡Tabla recreada exitosamente!</h3>";
        echo "<p>La tabla de sugerencias ha sido recreada con la estructura correcta. Ahora puedes:</p>";
        echo "<ul>";
        echo "<li><a href='sugerencias.html'>📝 Enviar una sugerencia</a></li>";
        echo "<li><a href='test_sugerencias.php'>🧪 Probar el sistema</a></li>";
        echo "<li><a href='ver_sugerencias_admin.php'>👨‍🍳 Ver panel de admin</a></li>";
        echo "</ul>";
        echo "</div>";
        
    } else {
        echo "❌ Error al crear nueva tabla: " . mysqli_error($conexion) . "<br>";
    }
    
} else {
    // Mostrar confirmación
    echo "<div style='background: #fff3cd; padding: 20px; border-radius: 5px; color: #856404; margin: 20px 0;'>";
    echo "<h3>⚠️ Confirmación requerida</h3>";
    echo "<p>¿Estás seguro de que deseas recrear la tabla de sugerencias?</p>";
    echo "<p><strong>Esto eliminará todos los datos existentes.</strong></p>";
    echo "<div style='margin-top: 20px;'>";
    echo "<a href='?confirmar=si' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>✅ Sí, recrear tabla</a>";
    echo "<a href='reparar_tabla_sugerencias.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔧 Mejor reparar tabla</a>";
    echo "</div>";
    echo "</div>";
}

mysqli_close($conexion);

echo '<br><hr>';
echo '<h3>🔗 Enlaces útiles:</h3>';
echo '<a href="reparar_tabla_sugerencias.php">🔧 Reparar tabla (recomendado)</a><br>';
echo '<a href="test_sugerencias.php">🧪 Test del sistema</a><br>';
echo '<a href="../inicio.php">🏠 Volver al inicio</a><br>';
?>