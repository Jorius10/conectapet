<?php
include('../../config/db_connect.php');
session_start();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);
    $confirmar = trim($_POST['confirmar']);

    if ($contrasena !== $confirmar) {
        $mensaje = "⚠️ Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, correo, contrasena, tipo) VALUES (?, ?, ?, 'usuario')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre, $correo, $hash);

        if ($stmt->execute()) {
            $mensaje = "✅ Registro exitoso. ¡Ahora puedes iniciar sesión!";
        } else {
            $mensaje = "❌ El correo ya está registrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - ConectaPet</title>
  <link rel="stylesheet" href="styles.css">
  <style>
        /* ======== MENÚ DE SECCIONES ======== */
    .menu-secciones {
      background-color: #5190b7ff;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      padding: 8px 0;
      flex-wrap: wrap;
    }

    .menu-item {
      background-color: #5190b7ff;
      color: white;
      font-weight: 600;
      padding: 10px 18px;
      border-radius: 3px;
      text-decoration: none;
      transition: background-color 0.3s, transform 0.2s;
      font-size: 0.95rem;
    }

    .menu-item:hover {
      background-color:#a8dadc;
      color: #0a2d5f;
      transform: translateY(-2px);
    }

    /* Paleta base */
    :root {
      --primary:  #457b9d;
      --secondary: #457b9d;
      --accent: #1d3557;
      --light-bg: #f1faee;
      --text-color: #333;
      --white: #fff;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: var(--light-bg);
      color: var(--text-color);
    }

    header {
      background-color: var(--primary);
      color: var(--accent);
      padding: 15px 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    header img {
      height: 50px;
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 20px;
    }

    nav a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: var(--secondary);
    }

    /* 🔹 Estilo del formulario */
    .form-section {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 85vh;
      background: linear-gradient(135deg, #caf0f8, #a8dadc);
    }

    .form {
      background: var(--white);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 400px;
      border-top: 8px solid var(--secondary);
    }

    .form h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--accent);
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: 0.3s;
    }

    input:focus {
      border-color: var(--secondary);
      outline: none;
      box-shadow: 0 0 5px var(--primary);
    }

    .btn-form {
      width: 100%;
      background-color: var(--secondary);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s;
    }

    .btn-form:hover {
      background-color: var(--accent);
    }

    .mensaje {
      text-align: center;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .form p {
      text-align: center;
    }

    .form a {
      color: var(--secondary);
      text-decoration: none;
      font-weight: 600;
    }

    .form a:hover {
      text-decoration: underline;
    }

    footer {
      background-color: var(--accent);
      color: #f1faee;
      text-align: center;
      padding: 15px;
      font-size: 0.9em;
    }
  </style>
</head>
<body>

  <!-- 🔹 MENÚ DE SECCIONES ABAJO (CUADRITOS PEQUEÑOS) -->
  <section class="menu-secciones">
    <a href="/conectapet/public/index.php" class="menu-item">Inicio</a>
    <a href="/conectapet/views/mascotas/mascotas.php" class="menu-item">Mascotas</a>
    <a href="donaciones.php" class="menu-item">Donaciones</a>
    <a href="contacto.php" class="menu-item">Contacto</a>
    <a href="noticias.php" class="menu-item">Noticias</a>
  </section>

  <section class="form-section">
    <form method="POST" action="registro.php" class="form">
      <h2>Registro de Usuario</h2>

      <?php if ($mensaje): ?>
        <p class="mensaje"><?= $mensaje ?></p>
      <?php endif; ?>

      <label>Nombre completo:</label>
      <input type="text" name="nombre" required>

      <label>Correo electrónico:</label>
      <input type="email" name="correo" required>

      <label>Contraseña:</label>
      <input type="password" name="contrasena" required>

      <label>Confirmar contraseña:</label>
      <input type="password" name="confirmar" required>

      <button type="submit" class="btn-form">Registrarse</button>
      <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </form>
  </section>

  <footer>
    <p>&copy; 2025 ConectaPet - Todos los derechos reservados.</p>
  </footer>
</body>
</html>
