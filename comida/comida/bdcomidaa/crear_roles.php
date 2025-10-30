<?php
include('db.php');


$crear_roles = "CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
)";

if (mysqli_query($conexion, $crear_roles)) {
    echo "Tabla roles creada o ya existe.<br>";
    
   
    $verificar_roles = "SELECT COUNT(*) as total FROM roles";
    $resultado = mysqli_query($conexion, $verificar_roles);
    $fila = mysqli_fetch_assoc($resultado);
    
    if ($fila['total'] == 0) {
        $insertar_roles = "INSERT INTO roles (id, nombre_rol) VALUES 
                          (1, 'Usuario'),
                          (2, 'Administrador')";
        
        if (mysqli_query($conexion, $insertar_roles)) {
            echo "Roles insertados correctamente.<br>";
        } else {
            echo "Error al insertar roles: " . mysqli_error($conexion) . "<br>";
        }
    } else {
        echo "Los roles ya existen en la base de datos.<br>";
    }
} else {
    echo "Error al crear tabla roles: " . mysqli_error($conexion) . "<br>";
}

mysqli_close($conexion);

echo '<br><a href="perfil_usuario.php">Ir al perfil de usuario</a>';
?>