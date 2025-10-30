<?php
include('db.php');

echo "<h2>🔍 Test de Sistema de Sugerencias</h2>";

// 1. Verificar conexión a la base de datos
if ($conexion) {
    echo " Conexión a la base de datos: OK<br>";
} else {
    echo " Error de conexión: " . mysqli_connect_error() . "<br>";
    exit();
}

/
$verificar_tabla = "SHOW TABLES LIKE 'sugerencias'";
$resultado_tabla = mysqli_query($conexion, $verificar_tabla);

if (mysqli_num_rows($resultado_tabla) > 0) {
    echo " Tabla 'sugerencias' existe<br>";
    
    // Mostrar estructura de la tabla
    $estructura = "DESCRIBE sugerencias";
    $resultado_estructura = mysqli_query($conexion, $estructura);
    
    echo "<h3> Estructura de la tabla:</h3>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Por defecto</th></tr>";
    
    while ($fila = mysqli_fetch_assoc($resultado_estructura)) {
        echo "<tr>";
        echo "<td>" . $fila['Field'] . "</td>";
        echo "<td>" . $fila['Type'] . "</td>";
        echo "<td>" . $fila['Null'] . "</td>";
        echo "<td>" . $fila['Key'] . "</td>";
        echo "<td>" . $fila['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} else {
    echo " Tabla 'sugerencias' no existe. Creándola...<br>";
    
    $crear_tabla = "CREATE TABLE sugerencias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        titulo VARCHAR(100) NOT NULL,
        mensaje TEXT NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        estado ENUM('pendiente', 'revisada', 'implementada') DEFAULT 'pendiente'
    )";
    
    if (mysqli_query($conexion, $crear_tabla)) {
        echo " Tabla 'sugerencias' creada correctamente<br>";
    } else {
        echo " Error al crear tabla: " . mysqli_error($conexion) . "<br>";
    }
}

// 3. Verificar si hay sugerencias existentes
$contar_sugerencias = "SELECT COUNT(*) as total FROM sugerencias";
$resultado_contar = mysqli_query($conexion, $contar_sugerencias);

if ($resultado_contar) {
    $fila = mysqli_fetch_assoc($resultado_contar);
    echo " Total de sugerencias en la base de datos: " . $fila['total'] . "<br>";
    
    if ($fila['total'] > 0) {
        echo "<h3> Últimas 5 sugerencias:</h3>";
        $ultimas = "SELECT * FROM sugerencias ORDER BY fecha_creacion DESC LIMIT 5";
        $resultado_ultimas = mysqli_query($conexion, $ultimas);
        
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0; width: 100%;'>";
        echo "<tr><th>ID</th><th>Usuario</th><th>Título</th><th>Mensaje</th><th>Fecha</th><th>Estado</th></tr>";
        
        while ($sugerencia = mysqli_fetch_assoc($resultado_ultimas)) {
            echo "<tr>";
            echo "<td>" . $sugerencia['id'] . "</td>";
            echo "<td>" . $sugerencia['id_usuario'] . "</td>";
            echo "<td>" . htmlspecialchars($sugerencia['titulo']) . "</td>";
            echo "<td>" . htmlspecialchars(substr($sugerencia['mensaje'], 0, 50)) . "...</td>";
            echo "<td>" . $sugerencia['fecha_creacion'] . "</td>";
            echo "<td>" . $sugerencia['estado'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} else {
    echo " Error al contar sugerencias: " . mysqli_error($conexion) . "<br>";
}


echo "<h3> Test de inserción:</h3>";
$test_titulo = "Test de sugerencia - " . date('Y-m-d H:i:s');
$test_mensaje = "Esta es una sugerencia de prueba para verificar que el sistema funciona correctamente.";
$test_usuario = 1;

$sql_test = "INSERT INTO sugerencias (id_usuario, titulo, mensaje, fecha_creacion)
             VALUES ('$test_usuario', '$test_titulo', '$test_mensaje', NOW())";

if (mysqli_query($conexion, $sql_test)) {
    $id_insertado = mysqli_insert_id($conexion);
    echo " Test de inserción exitoso. ID: $id_insertado<br>";
    
   
    $eliminar_test = "DELETE FROM sugerencias WHERE id = '$id_insertado'";
    if (mysqli_query($conexion, $eliminar_test)) {
        echo " Registro de prueba eliminado correctamente<br>";
    }
} else {
    echo " Error en test de inserción: " . mysqli_error($conexion) . "<br>";
}

mysqli_close($conexion);

echo "<br><hr>";
echo "<h3> Enlaces útiles:</h3>";
echo "<a href='sugerencias.html'> Ir a formulario de sugerencias</a><br>";
echo "<a href='crear_tabla_sugerencias.php'> Crear tabla de sugerencias</a><br>";
echo "<a href='../inicio.php'> Volver al inicio</a><br>";
?>