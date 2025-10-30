<?php
include('db.php');

echo "<h2> Diagnóstico Rápido - Sistema de Sugerencias</h2>";


if ($conexion) {
    echo " Conexión a base de datos: OK<br>";
} else {
    echo " Error de conexión: " . mysqli_connect_error() . "<br>";
    exit();
}


$verificar_tabla = "SHOW TABLES LIKE 'sugerencias'";
$resultado_tabla = mysqli_query($conexion, $verificar_tabla);

if (mysqli_num_rows($resultado_tabla) > 0) {
    echo "Tabla 'sugerencias' existe<br>";
    
    /
    $estructura = "DESCRIBE sugerencias";
    $resultado_estructura = mysqli_query($conexion, $estructura);
    
    $columnas = [];
    while ($fila = mysqli_fetch_assoc($resultado_estructura)) {
        $columnas[] = $fila['Field'];
    }
    
    echo "<br><strong> Columnas encontradas:</strong> " . implode(', ', $columnas) . "<br>";
    
    
    $necesarias = ['id', 'id_usuario', 'titulo', 'mensaje'];
    $opcionales = ['fecha_creacion', 'estado'];
    
    $faltantes = [];
    foreach ($necesarias as $col) {
        if (!in_array($col, $columnas)) {
            $faltantes[] = $col;
        }
    }
    
    if (empty($faltantes)) {
        echo " Todas las columnas necesarias están presentes<br>";
        
       
        echo "<br><h3> Test de inserción:</h3>";
        $test_sql = "INSERT INTO sugerencias (id_usuario, titulo, mensaje) 
                     VALUES (1, 'Test diagnóstico', 'Prueba rápida del sistema')";
        
        if (mysqli_query($conexion, $test_sql)) {
            $id_test = mysqli_insert_id($conexion);
            echo " Inserción exitosa. ID: $id_test<br>";
            
            // Eliminar test
            $eliminar = "DELETE FROM sugerencias WHERE id = '$id_test'";
            if (mysqli_query($conexion, $eliminar)) {
                echo " Registro de prueba eliminado<br>";
            }
            
            echo "<br><div style='background: #d4edda; padding: 15px; border-radius: 5px; color: #155724;'>";
            echo "<h3> Sistema funcionando correctamente</h3>";
            echo "<p>El sistema de sugerencias está listo para usar.</p>";
            echo "<a href='sugerencias.html' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📝 Probar formulario</a>";
            echo "</div>";
            
        } else {
            echo " Error en inserción: " . mysqli_error($conexion) . "<br>";
            echo "<br><div style='background: #f8d7da; padding: 15px; border-radius: 5px; color: #721c24;'>";
            echo "<h3> Problema detectado</h3>";
            echo "<p>Error: " . mysqli_error($conexion) . "</p>";
            echo "<a href='reparar_tabla_sugerencias.php' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔧 Reparar tabla</a>";
            echo "</div>";
        }
        
    } else {
        echo " Faltan columnas: " . implode(', ', $faltantes) . "<br>";
        echo "<br><div style='background: #fff3cd; padding: 15px; border-radius: 5px; color: #856404;'>";
        echo "<h3> Reparación necesaria</h3>";
        echo "<p>La tabla existe pero le faltan columnas necesarias.</p>";
        echo "<a href='reparar_tabla_sugerencias.php' style='background: #ffc107; color: #212529; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔧 Reparar tabla</a>";
        echo "</div>";
    }
    
} else {
    echo " Tabla 'sugerencias' no existe<br>";
    echo "<br><div style='background: #f8d7da; padding: 15px; border-radius: 5px; color: #721c24;'>";
    echo "<h3> Tabla no encontrada</h3>";
    echo "<p>La tabla de sugerencias no existe y debe ser creada.</p>";
    echo "<a href='crear_tabla_sugerencias.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>🏗️ Crear tabla</a>";
    echo "<a href='recrear_tabla_sugerencias.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔄 Recrear tabla</a>";
    echo "</div>";
}

mysqli_close($conexion);

echo '<br><hr>';
echo '<h3> Herramientas disponibles:</h3>';
echo '<a href="reparar_tabla_sugerencias.php">🔧 Reparar tabla</a> | ';
echo '<a href="recrear_tabla_sugerencias.php">🔄 Recrear tabla</a> | ';
echo '<a href="test_sugerencias.php"> Test completo</a> | ';
echo '<a href="../inicio.php"> Inicio</a>';
?>