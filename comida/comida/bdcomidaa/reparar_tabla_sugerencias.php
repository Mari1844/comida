<?php
include('db.php');

echo "<h2>🔧 Reparar Tabla de Sugerencias</h2>";

// Verificar si la tabla existe
$verificar_tabla = "SHOW TABLES LIKE 'sugerencias'";
$resultado_tabla = mysqli_query($conexion, $verificar_tabla);

if (mysqli_num_rows($resultado_tabla) > 0) {
    echo " La tabla 'sugerencias' existe.<br><br>";
    
    // Mostrar estructura actual
    echo "<h3> Estructura actual de la tabla:</h3>";
    $estructura = "DESCRIBE sugerencias";
    $resultado_estructura = mysqli_query($conexion, $estructura);
    
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Por defecto</th><th>Extra</th></tr>";
    
    $columnas_existentes = [];
    while ($fila = mysqli_fetch_assoc($resultado_estructura)) {
        $columnas_existentes[] = $fila['Field'];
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
    
   
    $columnas_necesarias = [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'id_usuario' => 'INT NOT NULL',
        'titulo' => 'VARCHAR(100) NOT NULL',
        'mensaje' => 'TEXT NOT NULL',
        'fecha_creacion' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        'estado' => "ENUM('pendiente', 'revisada', 'implementada') DEFAULT 'pendiente'"
    ];
    
    echo "<h3> Verificando columnas necesarias:</h3>";
    $columnas_faltantes = [];
    
    foreach ($columnas_necesarias as $columna => $definicion) {
        if (in_array($columna, $columnas_existentes)) {
            echo " Columna '$columna' existe<br>";
        } else {
            echo " Columna '$columna' NO existe<br>";
            $columnas_faltantes[$columna] = $definicion;
        }
    }
    
   
    if (!empty($columnas_faltantes)) {
        echo "<h3> Agregando columnas faltantes:</h3>";
        
        foreach ($columnas_faltantes as $columna => $definicion) {
            $sql_agregar = "ALTER TABLE sugerencias ADD COLUMN $columna $definicion";
            
            if (mysqli_query($conexion, $sql_agregar)) {
                echo " Columna '$columna' agregada correctamente<br>";
            } else {
                echo " Error al agregar columna '$columna': " . mysqli_error($conexion) . "<br>";
            }
        }
        
        echo "<br><h3> Estructura actualizada:</h3>";
        $estructura_nueva = "DESCRIBE sugerencias";
        $resultado_nueva = mysqli_query($conexion, $estructura_nueva);
        
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Por defecto</th><th>Extra</th></tr>";
        
        while ($fila = mysqli_fetch_assoc($resultado_nueva)) {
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
    } else {
        echo "<br> Todas las columnas necesarias están presentes.";
    }
    
} else {
    echo " La tabla 'sugerencias' no existe. Creándola...<br>";
    
    $crear_tabla = "CREATE TABLE sugerencias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        titulo VARCHAR(100) NOT NULL,
        mensaje TEXT NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        estado ENUM('pendiente', 'revisada', 'implementada') DEFAULT 'pendiente'
    )";
    
    if (mysqli_query($conexion, $crear_tabla)) {
        echo " Tabla 'sugerencias' creada correctamente.<br>";
    } else {
        echo " Error al crear tabla: " . mysqli_error($conexion) . "<br>";
    }
}


echo "<br><h3> Test de inserción:</h3>";
$test_sql = "INSERT INTO sugerencias (id_usuario, titulo, mensaje) 
             VALUES (1, 'Test de reparación', 'Esta es una prueba después de reparar la tabla.')";

if (mysqli_query($conexion, $test_sql)) {
    $id_test = mysqli_insert_id($conexion);
    echo " Test de inserción exitoso. ID: $id_test<br>";
    
    // Eliminar el registro de prueba
    $eliminar_test = "DELETE FROM sugerencias WHERE id = '$id_test'";
    if (mysqli_query($conexion, $eliminar_test)) {
        echo " Registro de prueba eliminado<br>";
    }
} else {
    echo " Error en test de inserción: " . mysqli_error($conexion) . "<br>";
}

mysqli_close($conexion);

echo '<br><hr>';
echo '<h3> Enlaces útiles:</h3>';
echo '<a href="sugerencias.html"> Probar formulario de sugerencias</a><br>';
echo '<a href="test_sugerencias.php"> Test completo del sistema</a><br>';
echo '<a href="../inicio.php"> Volver al inicio</a><br>';
?>