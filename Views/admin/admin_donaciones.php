<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

// ===============================
// 🔥 Eliminar donación
// ===============================
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["eliminar_id"])) {
    $id = intval($_POST["eliminar_id"]);
    $conn->query("DELETE FROM donaciones WHERE id = $id");

    // ✔️ Verificar si quedó vacía la tabla y resetear ID
    $check = $conn->query("SELECT COUNT(*) AS total FROM donaciones");
    $row = $check->fetch_assoc();

    if ($row['total'] == 0) {
        $conn->query("ALTER TABLE donaciones AUTO_INCREMENT = 1");
    }

    header("Location: admin_donaciones.php");
    exit();
}

// ===============================
// 🔐 Solo administradores
// ===============================
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

// ===============================
// 📥 Obtener donaciones
// ===============================
$sql = "SELECT d.*, u.nombre AS usuario_nombre, m.nombre AS mascota_nombre
        FROM donaciones d
        LEFT JOIN usuarios u ON d.id_usuario = u.id
        LEFT JOIN mascotas m ON d.mascota_id = m.id
        ORDER BY d.fecha_donacion DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Donaciones</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f1f9fa;
        margin: 0;
        padding: 20px;
    }

    h1 {
        text-align: center;
        color: #114b4f;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background: #114b4f;
        color: white;
        padding: 12px;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    tr:hover {
        background: #e6f3f3;
    }

    .btn-back {
        display: inline-block;
        margin-top: 20px;
        background: #114b4f;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #0b3236;
    }

    .btn-delete {
        background:#d93737; 
        color:white; 
        padding:6px 10px; 
        border:none; 
        border-radius:6px; 
        cursor:pointer;
    }

    .btn-delete:hover {
        background:#b22a2a;
    }
</style>

</head>
<body>

<h1>💖 Reporte de Donaciones</h1>

<a href="panel_admin.php" class="btn-back">⬅ Volver al Panel</a>

<table>
<tr>
    <th>ID</th>
    <th>Usuario</th>
    <th>Tipo</th>
    <th>Nombre</th>
    <th>Monto</th>
    <th>Método Pago</th>
    <th>Mascota (si aplica)</th>
    <th>Comentario</th>
    <th>Fecha</th>
    <th>Acciones</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['usuario_nombre']) ?></td>
    <td><?= $row['tipo'] ?></td>
    <td><?= htmlspecialchars($row['nombre']) ?></td>
    <td>S/ <?= number_format($row['monto'], 2) ?></td>
    <td><?= $row['metodo_pago'] ?></td>
    <td><?= $row['mascota_nombre'] ? $row['mascota_nombre'] : '-' ?></td>
    <td><?= nl2br(htmlspecialchars($row['comentario'])) ?></td>
    <td><?= $row['fecha_donacion'] ?></td>

    <td>
        <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta donación?');">
            <input type="hidden" name="eliminar_id" value="<?= $row['id'] ?>">
            <button type="submit" class="btn-delete">Eliminar</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

<div style="text-align:center; margin-bottom:20px;">
    <a href="/conectapet/exports/export_donaciones_excel.php" class="btn-back">Exportar Excel</a>
</div>

</body>
</html>
