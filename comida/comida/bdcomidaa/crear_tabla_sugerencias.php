<?php
include('db.php');

echo "<h2>🔧 Configuración de Tabla de Sugerencias</h2>";


$verificar = "SHOW TABLES LIKE 'sugerencias'";
$resultado_verificar = mysqli_query($conexion, $verificar);

if (mysqli_num_rows($resultado_verificar) > 0) {
    echo " La tabla 'sugerencias' ya existe.<br>";
    
    
    $estructura = "DESCRIBE sugerencias";
    $resultado_estructura = mysqli_query($conexion, $estructura);
    
    echo "<h3> Estructura actual:</h3>";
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
    
    $crear_sugerencias = "CREATE TABLE sugerencias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        titulo VARCHAR(100) NOT NULL,
        mensaje TEXT NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        estado ENUM('pendiente', 'revisada', 'implementada') DEFAULT 'pendiente'
    )";

    if (mysqli_query($conexion, $crear_sugerencias)) {
        echo " Tabla de sugerencias creada correctamente.<br>";
        
       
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
            ],
            [
                'id_usuario' => 1,
                'titulo' => 'Modo oscuro',
                'mensaje' => 'Podrían agregar un modo oscuro para usar la aplicación por la noche.'
            ]
        ];
        
        echo "<h3> Insertando sugerencias de ejemplo...</h3>";
        foreach ($ejemplos as $ejemplo) {
            $sql_ejemplo = "INSERT INTO sugerencias (id_usuario, titulo, mensaje) 
                           VALUES ('" . $ejemplo['id_usuario'] . "', '" . 
                           mysqli_real_escape_string($conexion, $ejemplo['titulo']) . "', '" . 
                           mysqli_real_escape_string($conexion, $ejemplo['mensaje']) . "')";
            
            if (mysqli_query($conexion, $sql_ejemplo)) {
                echo " Sugerencia agregada: " . $ejemplo['titulo'] . "<br>";
            } else {
                echo " Error al agregar sugerencia: " . mysqli_error($conexion) . "<br>";
            }
        }
        
    } else {
        echo " Error al crear tabla de sugerencias: " . mysqli_error($conexion) . "<br>";
    }
}


$contar = "SELECT COUNT(*) as total FROM sugerencias";
$resultado_contar = mysqli_query($conexion, $contar);
if ($resultado_contar) {
    $fila = mysqli_fetch_assoc($resultado_contar);
    echo "<br> Total de sugerencias en la base de datos: <strong>" . $fila['total'] . "</strong><br>";
}

mysqli_close($conexion);

echo '<br><hr>';
echo '<h3> Enlaces útiles:</h3>';
echo '<a href="sugerencias.html"> Ir a formulario de sugerencias</a><br>';
echo '<a href="test_sugerencias.php"> Probar sistema de sugerencias</a><br>';
echo '<a href="../inicio.php"> Volver al inicio</a><br>';
?>