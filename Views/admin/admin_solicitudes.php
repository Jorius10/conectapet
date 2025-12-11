<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

// 🔒 Solo admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

// Obtener todas las solicitudes
$res = $conn->query("
    SELECT s.*, u.nombre AS usuario_nombre, u.correo AS usuario_correo
    FROM solicitudes_mascotas s
    LEFT JOIN usuarios u ON s.usuario_id = u.id
    ORDER BY s.fecha_solicitud DESC
");
$solicitudes = [];
while ($row = $res->fetch_assoc()) {
    $solicitudes[] = $row;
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
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f1f9fa;
    margin:0; padding:0;
}
header {
    background-color: #457b9d;
    color:white;
    padding:1rem;
    text-align:center;
}
.panel-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 2rem;
    background:white;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}
h1 { color:#fbfbfbff; text-align:center; }
.panel-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}
.panel-card {
    background:#a8dadc;
    padding:1.5rem;
    border-radius:10px;
    transition:0.3s;
    text-align:center;
}
.panel-card:hover {
    background:#89c2c4;
    transform:translateY(-5px);
}
a { text-decoration:none; color:#1d3557; font-weight:bold; }
.solicitudes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1rem;
}
.solicitud-card {
    background:#f8fafc;
    padding:1rem;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}
.solicitud-card h4 { margin:0 0 10px; color:#0ea5e9; }
.solicitud-card p { margin:3px 0; font-size:14px; }
.btn { padding:8px 12px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; margin-right:5px; }
.btn-aceptar { background:#22c55e; color:white; }
.btn-aceptar:hover { background:#16a34a; }
.btn-rechazar { background:#ef4444; color:white; }
.btn-rechazar:hover { background:#b91c1c; }
.filter-select {
    padding:8px 12px;
    border-radius:6px;
    border:1px solid #ccc;
    margin-bottom:20px;
    font-size:14px;
}
.solicitud-card img {
    border-radius:10px;
    margin-bottom:10px;
    width:100%;
    height:180px;
    object-fit:cover;
}

</style>
</head>
<body>

<header>
    <h1>Panel de Administración</h1>
</header>

<div class="panel-container">
    <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?> 👋</h2>
    
    <div class="panel-options">
        <div class="panel-card"><a href="admin_mascotas.php">🐶 Gestionar Mascotas</a></div>
        <div class="panel-card"><a href="admin_noticias.php">📰 Gestionar Noticias</a></div>
        <div class="panel-card"><a href="admin_contactos.php">📞 Gestionar Contactos</a></div>
        <div class="panel-card"><a href="admin_donaciones.php">$$Ver Donaciones$$</a></div>
        <div class="panel-card"><a href="mascotas_adoptadas.php">💖 Ver Adopciones</a></div>
        <div class="panel-card"><a href="#solicitudes">📋 Solicitudes de Mascotas</a></div>
        <div class="panel-card"><a href="panel_admin.php"><-Volver al Panel de administrador</a></div>
        <div class="panel-card"><a href="logout.php">🚪 Cerrar Sesión</a></div>
    </div>

    <h2 id="solicitudes">📋 Solicitudes para publicar Mascotas</h2>

    <select id="filtro_estado" class="filter-select">
        <option value="todas">Todas</option>
        <option value="pendiente">Pendientes</option>
        <option value="aprobado">Aprobadas</option>
        <option value="rechazado">Rechazadas</option>
    </select>

    <div class="solicitudes-grid" id="solicitudesGrid">
    <?php foreach($solicitudes as $s): ?>
    <div class="solicitud-card" data-estado="<?php echo $s['estado']; ?>">
        <!-- Foto -->
        <?php if(!empty($s['main_photo_url'])): ?>
<img src="/conectapet/public/img/solicitudes/<?php echo htmlspecialchars($s['main_photo_url']); ?>"
     alt="Foto de <?php echo htmlspecialchars($s['nombre']); ?>"
     style="width:180px; height:180px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
        <?php else: ?>
            <div style="width: 180px;0%; height:180px; background:#e2e8f0; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#94a3b8; margin-bottom:10px;">
                Sin imagen
            </div>
        <?php endif; ?>

        <h4><?php echo htmlspecialchars($s['nombre']); ?> (<?php echo $s['especie']; ?>)</h4>
        <p><strong>Usuario:</strong> <?php echo htmlspecialchars($s['usuario_nombre']); ?></p>
        <p><strong>Correo:</strong> <?php echo htmlspecialchars($s['usuario_correo']); ?></p>
        <p><strong>Raza:</strong> <?php echo htmlspecialchars($s['raza']); ?></p>
        <p><strong>Edad:</strong> <?php echo $s['edad_meses']; ?> meses</p>
        <p><strong>Estado:</strong> <span class="estado-text"><?php echo $s['estado']; ?></span></p>

<!-- BOTÓN ACEPTAR (solo si está pendiente) -->
<?php if ($s['estado'] === 'pendiente'): ?>
    <form style="display:inline-block;" method="POST" action="../../controllers/procesar_solicitud.php">
        <input type="hidden" name="solicitud_id" value="<?php echo $s['id']; ?>">
        <button type="submit" name="accion" value="aceptar" class="btn btn-aceptar">Aceptar</button>
    </form>

    <form style="display:inline-block;" method="POST" action="../../controllers/procesar_solicitud.php">
        <input type="hidden" name="solicitud_id" value="<?php echo $s['id']; ?>">
        <button type="submit" name="accion" value="rechazar" class="btn btn-rechazar">Rechazar</button>
    </form>
<?php endif; ?>

<!-- BOTÓN ELIMINAR (siempre visible) -->
<form style="display:inline-block;" method="POST" action="../../controllers/procesar_solicitud.php"
      onsubmit="return confirm('¿Seguro que quieres eliminar esta solicitud? Esto no se puede deshacer.');">
    <input type="hidden" name="solicitud_id" value="<?php echo $s['id']; ?>">
    <button type="submit" name="accion" value="eliminar" class="btn btn-rechazar" style="background:#6b7280;">
        Eliminar
    </button>
</form>

    </div>
    <?php endforeach; ?>
</div>

</div>

<script>
const filtro = document.getElementById('filtro_estado');
const grid = document.getElementById('solicitudesGrid');

filtro.addEventListener('change', () => {
    const valor = filtro.value;
    const cards = grid.querySelectorAll('.solicitud-card');
    cards.forEach(c => {
        if(valor === 'todas' || c.dataset.estado === valor){
            c.style.display = 'block';
        } else {
            c.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
