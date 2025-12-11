<?php
session_start();

// 🔒 Verificación: solo el admin puede acceder
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administración - ConectaPet</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* ========= MENÚ DE SECCIONES ========= */
    .menu-secciones {
      background-color:#114b4f;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      padding: 8px 0;
      flex-wrap: wrap;
    }

    .menu-item {
      background-color: #114b4f;
      color: white;
      font-weight: 600;
      padding: 10px 18px;
      border-radius: 3px;
      text-decoration: none;
      transition: 0.3s;
      font-size: 0.95rem;
    }

    .menu-item:hover {
      background-color: #e6a90f;
      color: #0a2d5f;
      transform: translateY(-2px);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f1f9fa;
      color: #1d3557;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #57b4ea;
      color: white;
      padding: 1rem;
      text-align: center;
    }

    .panel-container {
      max-width: 900px;
      margin: 50px auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 2rem;
      text-align: center;
    }

    h1 {
      font-family: 'Times new roman';
      color: #fbfbfbff;
    }

    .panel-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }

    .panel-card {
      background: #a8dadc;
      padding: 1.5rem;
      border-radius: 10px;
      transition: 0.3s;
    }

    .panel-card:hover {
      background: #89c2c4;
      transform: translateY(-5px);
    }

    a {
      text-decoration: none;
      color: #1d3557;
      font-weight: bold;
    }

    /* === TARJETA CERRAR SESIÓN CENTRADA === */
    .center-card {
      grid-column: 1 / -1;  /* ocupa toda la fila */
      justify-self: center; /* se centra */
      max-width: 250px;     /* opcional: evita que se estire de más */
    }
  </style>
</head>
<body>

<header>
  <h1>Panel de Administración</h1>
</header>

<!-- ================== MENÚ SECCIONES ================== -->
<section class="menu-secciones">
        <a href="/conectapet/public/index.php" class="menu-item">Inicio</a>
        <a href="/conectapet/views/mascotas/mascotas.php" class="menu-item">Mascotas</a>
        <a href="/conectapet/views/donaciones/donaciones.php" class="menu-item">Donaciones</a>
        <a href="/conectapet/views/contacto/contacto.php" class="menu-item">Contacto</a>
        <a href="/conectapet/views/noticias/noticias.php" class="menu-item">Noticias</a>
</section>

<div class="panel-container">
  <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?> 👋</h2>
  <p>Desde aquí puedes gestionar los principales módulos del sistema.</p>

  <div class="panel-options">
      <div class="panel-card">
          <a href="admin_mascotas.php">🐶 Gestionar Mascotas</a>
      </div>

      <div class="panel-card">
          <a href="admin_noticias.php">📰 Gestionar Noticias</a>
      </div>

      <div class="panel-card">
          <a href="admin_contactos.php">📞 Gestionar Contactos</a>
      </div>

      <div class="panel-card">
          <a href="admin_donaciones.php">💰 Ver Donaciones</a>
      </div>

      <div class="panel-card">
          <a href="mascotas_adoptadas.php">💖 Ver Solicitudes de Adopciones</a>
      </div>

      <div class="panel-card">
          <a href="admin_solicitudes.php">📋 Solicitudes para publicar Mascotas</a>
      </div>

      <div class="panel-card">
          <a href="reporte_adopciones.php">Reporte de Adopciones Aprobadas</a>
      </div>

      <!-- TARJETA CERRAR SESIÓN CENTRADA -->
      <div class="panel-card">
          <a href="/conectapet/views/auth/logout.php"">🚪 Cerrar Sesión</a>
      </div>
  </div>
</div>

</body>
</html>
