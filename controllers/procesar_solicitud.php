<?php
session_start();
require_once __DIR__ . '/../config/db_connect.php';

// Solo admins
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: /conectapet/views/login.php");
    exit();
}

if (!isset($_POST['solicitud_id'], $_POST['accion'])) {
    header("Location: /conectapet/views/admin/admin_solicitudes.php");
    exit();
}

$solicitud_id = intval($_POST['solicitud_id']);
$accion = $_POST['accion'];

// Verificar solicitud
$stmt = $conn->prepare("SELECT * FROM solicitudes_mascotas WHERE id=?");
$stmt->bind_param("i", $solicitud_id);
$stmt->execute();
$solicitud = $stmt->get_result()->fetch_assoc();

if (!$solicitud) {
    header("Location: /conectapet/views/admin/admin_solicitudes.php");
    exit();
}

if ($accion === 'aceptar') {
    $nuevo_estado = 'aprobado';
    $stmt = $conn->prepare("UPDATE solicitudes_mascotas SET estado=? WHERE id=?");
    $stmt->bind_param("si", $nuevo_estado, $solicitud_id);
    $stmt->execute();

} elseif ($accion === 'rechazar') {
    $nuevo_estado = 'rechazado';
    $stmt = $conn->prepare("UPDATE solicitudes_mascotas SET estado=? WHERE id=?");
    $stmt->bind_param("si", $nuevo_estado, $solicitud_id);
    $stmt->execute();

} elseif ($accion === 'eliminar') {
    $stmt = $conn->prepare("DELETE FROM solicitudes_mascotas WHERE id=?");
    $stmt->bind_param("i", $solicitud_id);
    $stmt->execute();
}

header("Location: /conectapet/views/admin/admin_solicitudes.php");
exit();
