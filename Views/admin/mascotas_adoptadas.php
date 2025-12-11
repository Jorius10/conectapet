<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

/* =============================================================
   📌 PAGINACIÓN
============================================================= */
$por_pagina = 2; 
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $por_pagina;

/* =============================================================
   📌 FILTRO DE ESTADO (aprobado / en_proceso / rechazado)
============================================================= */
$estadoFiltro = isset($_GET['estado']) ? strtolower($_GET['estado']) : '';
$estadoFiltro = $conn->real_escape_string($estadoFiltro);

$filtroSQL = "";

if (!empty($estadoFiltro)) {
    $filtroSQL = " AND LOWER(a.estado) = '$estadoFiltro' ";
}

/* =============================================================
   📌 CONSULTA PRINCIPAL DE ADOPCIONES
============================================================= */

$sql = "
SELECT 
    m.id,
    m.nombre AS mascota,
    m.especie,
    m.raza,
    m.sexo,
    m.tamano,
    m.main_photo_url AS foto,
    m.edad_meses,
    a.estado,
    a.id AS adopcion_id,
    a.fecha_solicitud,

a.nombre,
a.apellidos,
a.dni,
a.fecha_nacimiento,
a.correo,
a.telefono,
a.telefono_alt,
a.direccion,
a.departamento,
a.ciudad,
a.distrito,


    a.tipo_vivienda,
    a.vivienda_propia,
    a.tiene_mascotas,
    a.experiencia,
    a.motivo

FROM adopciones a
LEFT JOIN mascotas m ON m.id = a.mascota_id
LEFT JOIN usuarios u ON a.usuario_id = u.id
WHERE m.estado IN ('adoptado','en_proceso')
$filtroSQL
ORDER BY a.fecha_solicitud DESC
LIMIT $inicio, $por_pagina
";

$result = $conn->query($sql);

/* =============================================================
   📌 TOTAL PARA PAGINACIÓN
============================================================= */

$sql_total = "
SELECT COUNT(*) AS total
FROM adopciones a
LEFT JOIN mascotas m ON m.id = a.mascota_id
WHERE m.estado IN ('adoptado','en_proceso')
$filtroSQL
";

$total = $conn->query($sql_total)->fetch_assoc()['total'];
$total_paginas = ceil($total / $por_pagina);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mascotas en Proceso / Adoptadas</title>

<style>
body { font-family: Arial; background:#eef1f5; }
.container { max-width:900px; margin:40px auto; background:white; padding:2rem; border-radius:12px; box-shadow:0 0 12px rgba(0,0,0,0.1); }
.card { background:#fff; border-radius:12px; padding:18px; margin-bottom:25px; border:1px solid #ddd; }
.card-header { display:flex; gap:20px; align-items:flex-start; border-bottom:1px solid #ddd; padding-bottom:15px; }
.card img { width:120px; height:120px; object-fit:cover; border-radius:12px; border:2px solid #ddd; }

.badge { padding:4px 10px; border-radius:6px; font-weight:bold; font-size:12px; }
.en_proceso { background: #f1c40f; color:white; }
.Aprobado { background: #2ecc71; color:white; }
.Rechazado { background: #e74c3c; color:white; }

.section-title { font-size:16px; font-weight:bold; margin-top:20px; padding-bottom:6px; border-bottom:2px solid #3498db; color: #2c3e50; }
.field-grid { display:grid; grid-template-columns: repeat(2, 1fr); gap:12px; margin-top:10px; }
.field { display:flex; flex-direction:column; background:#f8f9fc; padding:10px; border-radius:6px; border:1px solid #dcdfe6; font-size:14px; }
.field label { font-weight:bold; color:#2c3e50; margin-bottom:2px; }
.field span { color:#555; }

.btn { padding:8px 14px; border-radius:6px; text-decoration:none; font-weight:bold; cursor:pointer; font-size:14px; border:none; }
.btn-volver { background:#3498db; color:white; }
.btn-aceptar { background:#2ecc71; color:white; }
.btn-rechazar { background:#e74c3c; color:white; }
.btn-eliminar { background:#555; color:white; }

.btn-container { margin-top:15px; display:flex; gap:10px; }

.paginacion a { margin:0 6px; padding:4px 8px; text-decoration:none; color:#333; }
.paginacion a.active { font-weight:bold; color:#114b4f; text-decoration:underline; }

.filtro-card {
    background: #ffffff;
    padding: 18px 25px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: fit-content;
}

.filtro-card select {
    padding: 10px 14px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

</style>

</head>
<body>

<div class="container">

<h1>🐾 Solicitudes de Adopción</h1>
<a href="panel_admin.php" class="btn btn-volver">⬅ Volver</a>
<br><br>

<!-- FILTRO -->
<div class="filtro-card">
<form method="GET">
<label>Filtrar por estado:</label>
<select name="estado" onchange="this.form.submit()">
    <option value="">Todos</option>
    <option value="aprobado" <?= ($estadoFiltro=='aprobado')?'selected':'' ?>>Aprobado</option>
    <option value="en_proceso" <?= ($estadoFiltro=='en_proceso')?'selected':'' ?>>En Proceso</option>
    <option value="rechazado" <?= ($estadoFiltro=='rechazado')?'selected':'' ?>>Rechazado</option>
</select>
</form>
</div>

<?php while ($m = $result->fetch_assoc()): ?>

<div class="card">

<div class="card-header">

<?php 
$foto = !empty($m['foto'])
    ? "/conectapet/public/img/mascotas/" . $m['foto']
    : "/conectapet/public/img/no-image.jpg";
?>

<img src="<?= $foto ?>" alt="Mascota">

<div style="flex:1;">
    <h2 style="margin:0; font-size:20px;"><?= htmlspecialchars($m['mascota']) ?></h2>

    <span class="badge <?= ucfirst($m['estado']) ?>">
        <?= strtoupper($m['estado']) ?>
    </span>

    <p style="margin-top:8px;">
        <strong>Fecha Solicitud:</strong> <?= $m['fecha_solicitud'] ?>

</div>

</div>

<!-- SECCIÓN DATOS -->
<div class="section-title">🐶 Datos de la Mascota</div>

<div class="field-grid">
    <div class="field"><label>Especie</label><span><?= $m['especie'] ?></span></div>
    <div class="field"><label>Raza</label><span><?= $m['raza'] ?></span></div>
    <div class="field"><label>Edad</label><span><?= intval($m['edad_meses']) ?> meses</span></div>
    <div class="field"><label>Sexo</label><span><?= $m['sexo'] ?></span></div>
    <div class="field"><label>Tamaño</label><span><?= $m['tamano'] ?></span></div>
</div>

<div class="section-title">👤 Datos del Adoptante</div>

<div class="field-grid">
<div class="field"><label>Nombre</label>
    <span><?= $m['nombre'] . " " . $m['apellidos'] ?></span>
</div>
<div class="field"><label>DNI</label>
    <span><?= $m['dni'] ?></span>
</div>
<div class="field"><label>Fecha de Nacimiento</label>
    <span><?= $m['fecha_nacimiento'] ?></span>
</div>
<div class="field"><label>Correo</label><span><?= $m['correo'] ?></span></div>
    <div class="field"><label>Teléfono</label><span><?= $m['telefono'] ?></span></div>
    <div class="field"><label>Teléfono Alternativo</label><span><?= $m['telefono_alt'] ?></span></div>
    <div class="field"><label>Dirección</label><span><?= $m['direccion'] ?></span></div>
    <div class="field"><label>Departamento</label><span><?= $m['departamento'] ?></span></div>
    <div class="field"><label>Ciudad</label><span><?= $m['ciudad'] ?></span></div>
    <div class="field"><label>Distrito</label><span><?= $m['distrito'] ?></span></div>
</div>

<div class="section-title">📄 Información Adicional</div>

<div class="field-grid">
    <div class="field"><label>Tipo de Vivienda</label><span><?= $m['tipo_vivienda'] ?></span></div>
    <div class="field"><label>Tipo de vivienda</label><span><?= $m['vivienda_propia'] ?></span></div>
    <div class="field"><label>¿Tiene Mascotas?</label><span><?= $m['tiene_mascotas'] ?></span></div>
    <div class="field"><label>Experiencia</label><span><?= $m['experiencia'] ?></span></div>
    <div class="field" style="grid-column:1/3;"><label>Motivo</label><span><?= $m['motivo'] ?></span></div>
</div>

<!-- BOTONES -->
<div class="btn-container">
    <form method="POST" action="/conectapet/controllers/actualizar_estado.php">
        <input type="hidden" name="id" value="<?= $m['adopcion_id'] ?>">

        <?php if ($m['estado'] === "en_proceso"): ?>
            <button name="estado" value="aprobado" class="btn btn-aceptar">✔ Aprobar</button>
            <button name="estado" value="rechazado" class="btn btn-rechazar">✘ Rechazar</button>
        <?php endif; ?>

        <button name="eliminar" value="1" formaction="/conectapet/controllers/eliminar_adopcion.php"
        class="btn btn-eliminar">🗑 Eliminar</button>
    </form>
</div>

</div>

<?php endwhile; ?>

<!-- PAGINACIÓN -->
<div class="paginacion" style="text-align:center; margin-top:25px;">

<?php if ($pagina > 1): ?>
    <a href="?pagina=<?= $pagina - 1 ?>&estado=<?= $estadoFiltro ?>">⬅️</a>
<?php endif; ?>

<?php for ($i = 1; $i <= $total_paginas; $i++): ?>
    <a href="?pagina=<?= $i ?>&estado=<?= $estadoFiltro ?>" class="<?= $i == $pagina ? 'active' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>

<?php if ($pagina < $total_paginas): ?>
    <a href="?pagina=<?= $pagina + 1 ?>&estado=<?= $estadoFiltro ?>">➡️</a>
<?php endif; ?>

</div>

</div>

</body>
</html>
