<?php
session_start();
include('../../config/db_connect.php');


// Procesar login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST['correo'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if ($correo === '' || $contrasena === '') {
        $error = "⚠️ Completa correo y contraseña.";
    } else {
        // Buscar usuario por correo
        $sql = "SELECT id, nombre, correo, contrasena, tipo FROM usuarios WHERE correo = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Error en la consulta: " . $conn->error);
        }
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $user = $res->fetch_assoc();

            // Verificar contraseña (debe estar guardada con password_hash)
            if (password_verify($contrasena, $user['contrasena'])) {
                // ✅ Inicio de sesión exitoso
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                $_SESSION['usuario_foto'] = $user['foto'];
                $_SESSION['usuario_tipo'] = $user['tipo'];

               if ($user['tipo'] === 'administrador') {
    header("Location: /conectapet/views/admin/panel_admin.php"); // si tu panel está ahí
} else {
    header("Location: /conectapet/public/index.php"); // ruta correcta
}

                exit();
            } else {
                $error = "⚠️ Contraseña incorrecta.";
            }
        } else {
            $error = "⚠️ Usuario no encontrado.";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Iniciar sesión | ConectaPet</title>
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

/* 🎨 Diseño con tu color base #a8dadc */
body {
  background: #f1f7f8;
  font-family: 'Poppins', sans-serif;
  margin: 0;
}

.login-container {
  background: #fff;
  width: 400px;
  margin: 80px auto;
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
  text-align: center;
}

.login-container h2 {
  color: #1d3557;
  margin-bottom: 18px;
}

.login-container input {
  width: 90%;
  padding: 10px;
  margin: 8px 0;
  border: 1px solid #dfeff0;
  border-radius: 10px;
}

.login-container button {
  background: #a8dadc;
  border: none;
  color: #1d3557;
  padding: 10px 18px;
  border-radius: 10px;
  cursor: pointer;
  transition: background 0.3s;
}

.login-container button:hover {
  background: #98c9ca;
}

.error {
  color: #b00020;
  margin-bottom: 10px;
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
  
<div class="login-container">
  <h2>Iniciar sesión</h2>

  <?php if (!empty($error)): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <input type="email" name="correo" placeholder="Correo electrónico" required>
    <input type="password" name="contrasena" placeholder="Contraseña" required>
    <button type="submit">Entrar</button>
  </form>

  <p style="margin-top:12px;">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
</div>

  <footer>
    <p>&copy; 2025 ConectaPet - Todos los derechos reservados.</p>
  </footer>

</body>
</html>
