<?php
session_start();
require __DIR__ . "/../config/db_connect.php"; // Conexión DB

// 🔒 Validar sesión
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

// Validar POST
if (!isset($_POST['id'], $_POST['estado'])) {
    exit("Error: datos incompletos.");
}

$id = intval($_POST['id']);
$estado = $_POST['estado'];

// ================================
// 1️⃣ Obtener INFO de la adopción antes de actualizar
// ================================
$stmt = $conn->prepare("SELECT mascota_id FROM adopciones WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    exit("Error: adopción no encontrada.");
}

$mascota_id = $res->fetch_assoc()['mascota_id'];

// ================================
// 2️⃣ Actualizar estado de adopción
// ================================
$stmt2 = $conn->prepare("UPDATE adopciones SET estado = ? WHERE id = ?");
$stmt2->bind_param("si", $estado, $id);
$stmt2->execute();

// ================================
// 3️⃣ Calcular nuevo estado de mascota
// ================================
switch ($estado) {
    case "Aprobado":
        $nuevo_estado_mascota = "adoptado";
        break;

    case "Rechazada":
        $nuevo_estado_mascota = "disponible";
        break;

    default:
        $nuevo_estado_mascota = "en_proceso";
}

// ================================
// 4️⃣ Actualizar estado de la mascota
// ================================
$stmt3 = $conn->prepare("UPDATE mascotas SET estado = ? WHERE id = ?");
$stmt3->bind_param("si", $nuevo_estado_mascota, $mascota_id);
$stmt3->execute();


// ================================
// 5️⃣ Redirigir
// ================================
header("Location: /conectapet/views/admin/mascotas_adoptadas.php");
exit();
?>
