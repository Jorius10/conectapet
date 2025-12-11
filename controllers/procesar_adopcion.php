<?php
session_start();
require __DIR__ . "/../config/db_connect.php"; // Conexión DB

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mascotas.php');
    exit;
}

// ===============================
// 1. Capturar datos del formulario
// ===============================
$mascota_id        = intval($_POST['mascota_id']);
$nombre            = trim($_POST['nombre']);
$apellidos         = trim($_POST['apellidos']);
$dni               = trim($_POST['dni']);
$fecha_nacimiento  = trim($_POST['fecha_nacimiento']);
$correo            = trim($_POST['correo']);
$telefono          = trim($_POST['telefono']);
$telefono_alt      = trim($_POST['telefono_alt']);
$direccion         = trim($_POST['direccion']);
$ciudad            = trim($_POST['ciudad']);
$distrito          = trim($_POST['distrito']);
$departamento      = trim($_POST['departamento']);
$tipo_vivienda     = trim($_POST['tipo_vivienda']);
$vivienda_propia   = trim($_POST['vivienda_propia']);
$tiene_mascotas    = trim($_POST['tiene_mascotas']);
$experiencia       = trim($_POST['experiencia']);
$motivo            = trim($_POST['motivo']);
$tiempo_disponible = trim($_POST['tiempo_disponible']);
$responsables      = trim($_POST['responsables']);

$usuario_id = isset($_SESSION['usuario_id']) ? intval($_SESSION['usuario_id']) : null;

// ===============================
// 2. Validación básica
// ===============================
if (!$mascota_id || !$nombre || !$apellidos || !$dni || !$fecha_nacimiento || !$correo || !$telefono || !$direccion) {
    die("Por favor completa todos los campos requeridos 😿");
}

// ===============================
// 3. Insertar TODOS los campos
// ===============================

$sql = "INSERT INTO adopciones (
    mascota_id,
    usuario_id,
    nombre,
    apellidos,
    dni,
    fecha_nacimiento,
    correo,
    telefono,
    telefono_alt,
    direccion,
    ciudad,
    distrito,
    departamento,
    tipo_vivienda,
    vivienda_propia,
    tiene_mascotas,
    experiencia,
    motivo,
    tiempo_disponible,
    responsables,
    estado
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'en_proceso')";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparando consulta: " . $conn->error);
}

$stmt->bind_param(
    "iissssssssssssssssss",
    $mascota_id,
    $usuario_id,
    $nombre,
    $apellidos,
    $dni,
    $fecha_nacimiento,
    $correo,
    $telefono,
    $telefono_alt,
    $direccion,
    $ciudad,
    $distrito,
    $departamento,
    $tipo_vivienda,
    $vivienda_propia,
    $tiene_mascotas,
    $experiencia,
    $motivo,
    $tiempo_disponible,
    $responsables
);

$mensaje = "";

if ($stmt->execute()) {

    // ===============================
    // 4. Actualizar estado de mascota
    // ===============================
    $update = $conn->prepare("UPDATE mascotas SET estado='en_proceso' WHERE id=?");
    $update->bind_param("i", $mascota_id);
    $update->execute();
    $update->close();

    $mensaje = "🎉 Tu solicitud de adopción ha sido enviada con éxito. Nos pondremos en contacto contigo pronto.";

} else {
    $mensaje = "⚠️ Ocurrió un error al enviar tu solicitud. Inténtalo nuevamente.";
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Confirmación de adopción</title>
  <style>
    body {
      background: #f4f6f8;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .mensaje {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 600px;
    }
    .btn {
      display: inline-block;
      margin-top: 25px;
      background: #1e3d59;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <div class="mensaje">
    <h1>¡Gracias por adoptar con ConectaPet! 🐾</h1>
    <p><?= htmlspecialchars($mensaje) ?></p>
    <a href="/conectapet/views/mascotas/mascotas.php" class="btn">Volver a Mascotas</a>
  </div>

</body>
</html>
