<?php
session_start();
include('db.php');

// Solo permitir acceso si es administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 2) {
    header("Location: login.html");
    exit();
}

// Eliminar usuario si se envía el ID
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    $sql = "DELETE FROM usuarios WHERE id = '$id_eliminar'";
    mysqli_query($conexion, $sql);
    header("Location: inicio_admin.php");
    exit();
}

// Consultar todos los usuarios
$consulta = "SELECT u.id, u.nombre, u.usuario, u.correo, r.nombre_rol, u.fecha_registro
             FROM usuarios u
             JOIN roles r ON u.id_rol = r.id";
$resultado = mysqli_query($conexion, $consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administrador</title>
  <link rel="stylesheet" href="panel.css">
</head>
<body>
  <div class="panel">
    <h2>🛠️ Panel de Administrador</h2>
    <p>Bienvenido, <strong><?php echo $_SESSION['nombre']; ?></strong>. Aquí puedes gestionar a los usuarios de Ñam Ñam.</p>

    <div class="table-container">
    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Usuario</th>
        <th>Correo</th>
        <th>Rol</th>
        <th>Fecha de Registro</th>
        <th>Acciones</th>
      </tr>
      <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
      <tr>
        <td><?php echo $fila['id']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['usuario']; ?></td>
        <td><?php echo $fila['correo']; ?></td>
        <td><?php echo $fila['nombre_rol']; ?></td>
        <td><?php echo $fila['fecha_registro']; ?></td>
        <td>
          <a href="editar_usuario_admin.php?id=<?php echo $fila['id']; ?>" 
             class="btn editar"> Editar</a>
          <a href="?eliminar=<?php echo $fila['id']; ?>" 
             onclick="return confirm('¿Seguro que deseas eliminar este usuario?')" 
             class="btn eliminar">Eliminar</a>
        </td>
      </tr>
      <?php } ?>
    </table>
    </div>

    <div class="botones">
      <a href="perfil_usuario.php" class="btn">👤 Mi Perfil</a>
      <a href="agregar_usuario_admin.php" class="btn">➕ Agregar Usuario</a>
      <a href="ver_sugerencias_admin.php" class="btn">💡 Ver Sugerencias</a>
      <a href="logout.php" class="btn salir">🚪 Cerrar sesión</a>
      <a href="../index.html" class="btn btn-login">🏠 Volver a la página inicial</a>
    </div>
  </div>
</body>
</html>
