<?php
session_start();
require __DIR__ . "/../config/db_connect.php"; // Conexión DB

// Solo acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acceso inválido.");
}

// ===============================
// 1) Variables
// ===============================
$nombre     = trim($_POST['nombre'] ?? '');
$correo     = trim($_POST['correo'] ?? '');
$tipo       = trim($_POST['tipo'] ?? 'general');
$metodo     = trim($_POST['metodo_pago'] ?? '');
$comentario = trim($_POST['comentario'] ?? '');
$usuario_id = $_SESSION['usuario_id'] ?? null; // Si hay usuario logueado

// Manejar mascota_id: NULL si no hay mascota específica
$mascota_id = isset($_POST['mascota_id']) && $_POST['mascota_id'] !== '' 
              ? intval($_POST['mascota_id']) 
              : null;

// Monto (maneja el caso "otro")
if (isset($_POST['monto']) && $_POST['monto'] === 'otro') {
    $monto = floatval($_POST['monto_otro'] ?? 0);
} else {
    $monto = floatval($_POST['monto'] ?? 0);
}

// ===============================
// 2) Validación
// ===============================
if ($nombre === '' || $correo === '' || $monto <= 0 || $metodo === '') {
    die("Completa todos los campos correctamente.");
}

// ===============================
// 3) Insertar donación
// ===============================
try {
    // Preparar SQL con mysqli
    if ($mascota_id === null) {
        // Donación general (mascota_id = NULL)
        $stmt = $conn->prepare("
            INSERT INTO donaciones (mascota_id, tipo, nombre, correo, monto, comentario, metodo_pago, id_usuario, fecha_donacion)
            VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("sssdsis", $tipo, $nombre, $correo, $monto, $comentario, $metodo, $usuario_id);
    } else {
        // Donación a mascota específica
        $stmt = $conn->prepare("
            INSERT INTO donaciones (mascota_id, tipo, nombre, correo, monto, comentario, metodo_pago, id_usuario, fecha_donacion)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("isssdsis", $mascota_id, $tipo, $nombre, $correo, $monto, $comentario, $metodo, $usuario_id);
    }

    $stmt->execute();

} catch (Throwable $e) {
    die("Ocurrió un error al registrar tu donación: " . $e->getMessage());
}

// ===============================
// 4) (Opcional) Enviar correo
// ===============================
try {
    require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
    require_once __DIR__ . '/../PHPMailer/src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'tu_correo@gmail.com';
    $mail->Password = 'tu_contraseña'; 
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('tu_correo@gmail.com', 'ConectaPet');
    $mail->addAddress($correo, $nombre);

    $mail->isHTML(true);
    $mail->Subject = "Gracias por tu donación ❤️";
    $mail->Body = "
        <h2>¡Gracias por tu apoyo, $nombre!</h2>
        <p>Hemos recibido tu donación de <strong>S/$monto</strong>.</p>
        <p>Tu aporte ayuda muchísimo a nuestras mascotas 🐾</p>
        <br>
        <p>Con cariño,<br>ConectaPet 💙</p>
    ";

    $mail->send();

} catch (Throwable $e) {
    error_log("Error correo donación: " . $e->getMessage());
}

// ===============================
// 5) Mensaje final con CSS
// ===============================
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Donación Registrada | ConectaPet</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.donacion-mensaje {
    background: #ffffffcc;
    padding: 40px 50px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    max-width: 500px;
    text-align: center;
    animation: fadeIn 0.6s ease-out;
}
.donacion-mensaje h2 {
    color: #1e3d59;
    font-size: 28px;
    margin-bottom: 15px;
}
.donacion-mensaje p {
    font-size: 18px;
    color: #333;
    margin-bottom: 25px;
}
.donacion-mensaje a {
    display: inline-block;
    background: #366fa0;
    color: #fff;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 600;
    transition: 0.3s;
}
.donacion-mensaje a:hover { background: #2a517b; }
@keyframes fadeIn { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }
</style>
</head>
<body>
<div class="donacion-mensaje">
    <h2>¡Gracias por tu donación, <?php echo htmlspecialchars($nombre); ?>! 💙</h2>
    <p>Se registró correctamente tu aporte de S/<?php echo htmlspecialchars($monto); ?>.</p>
    <a href='/conectapet/views/mascotas/mascotas.php'>← Volver a Mascotas</a>
</div>
</body>
</html>
