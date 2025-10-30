<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es"> <!--- solo usuario--->
<head>
  <meta charset="UTF-8">
  <title>Bienvenido Usuario</title>
  <link rel="stylesheet" href="panel.css">
</head>
<body>
  <div class="panel">
    <h2>¡Bienvenido, <?php echo $_SESSION['nombre']; ?>! 🥗</h2>
    <p>Nos alegra tenerte aquí. Explora más sobre comidas saludables.</p>
    
    <div class="botones">
      <a href="perfil_usuario.php" class="btn volver">👤 Mi Perfil</a>
      <a href="../inicio.php" class="btn volver">Conocer más</a>
      <a href="logout.php" class="btn salir">Cerrar sesión</a>
    </div>
  </div>
</body>
</html>
