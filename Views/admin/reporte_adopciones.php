<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

/* =============================================================
   📌 DATOS COMPLETOS DE ADOPCIONES APROBADAS
============================================================= */
$sql = "
SELECT 
    m.id,
    m.nombre AS mascota,
    m.especie,
    m.raza,
    m.sexo,
    m.tamano,
    m.edad_meses,
    m.main_photo_url AS foto,

    -- DATOS DEL FORMULARIO DEL ADOPTANTE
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

    a.fecha_solicitud,
    a.tipo_vivienda,
    a.vivienda_propia,
    a.tiene_mascotas,
    a.experiencia,
    a.motivo
FROM adopciones a
INNER JOIN mascotas m ON m.id = a.mascota_id
WHERE a.estado = 'aprobado'
ORDER BY a.fecha_solicitud DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Adopciones Aprobadas</title>
<style>
body { font-family: Arial; background:#eef1f5; }
.container { max-width:1100px; margin:40px auto; background:white; padding:2rem; border-radius:12px; box-shadow:0 0 12px rgba(0,0,0,0.1); }
table { width:100%; border-collapse: collapse; margin-top:20px; font-size:14px; }
th, td { padding:10px; border:1px solid #ccc; text-align:left; vertical-align: top; }
th { background:#3498db; color:white; }
img { width:70px; height:70px; object-fit:cover; border-radius:8px; }
.btn { display:inline-block; padding:10px 15px; background:#2ecc71; color:white; border-radius:8px; text-decoration:none; font-weight:bold; margin-top:20px; }
.btn:hover { background:#27ae60; }
.btn-back { background:#3498db; }
</style>
</head>
<body>
<div class="container">

<h1>🐾 Reporte de Adopciones Aprobadas</h1>

<a href="panel_admin.php" class="btn btn-back">⬅ Volver</a>
<a href="/conectapet/exports/exportar_adopciones_excel.php" class="btn">📊 Exportar Tabla a Excel</a>

<table>
<tr>
    <th>Foto</th>
    <th>Mascota</th>
    <th>Datos del Adoptante</th>
    <th>Datos del Hogar</th>
    <th>Información Adicional</th>
    <th>Fecha</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>

    <!-- FOTO -->
<?php
$foto = !empty($row['foto'])
    ? "/conectapet/public/img/mascotas/" . $row['foto']
    : "/conectapet/public/img/no-image.jpg";
?>
<td><img src="<?= $foto ?>" alt="Foto de <?= htmlspecialchars($row['mascota']) ?>"></td>


    <!-- MASCOTA -->
    <td>
        <strong>Nombre:</strong> <?= $row['mascota'] ?><br>
        <strong>Especie:</strong> <?= $row['especie'] ?><br>
        <strong>Raza:</strong> <?= $row['raza'] ?><br>
        <strong>Sexo:</strong> <?= $row['sexo'] ?><br>
        <strong>Tamaño:</strong> <?= $row['tamano'] ?><br>
        <strong>Edad:</strong> <?= $row['edad_meses'] ?> meses
    </td>

    <!-- ADOPTANTE -->
    <td>
        <strong>Nombre:</strong> <?= $row['nombre'] . ' ' . $row['apellidos'] ?><br>
        <strong>DNI:</strong> <?= $row['dni'] ?><br>
        <strong>Correo:</strong> <?= $row['correo'] ?><br>
        <strong>Teléfono:</strong> <?= $row['telefono'] ?><?php if($row['telefono_alt']) echo " / ".$row['telefono_alt']; ?><br>
        <strong>Dirección:</strong> <?= $row['direccion'] ?>, <?= $row['distrito'] ?>, <?= $row['ciudad'] ?>, <?= $row['departamento'] ?><br>
        <strong>Fecha Nacimiento:</strong> <?= $row['fecha_nacimiento'] ?>
    </td>

    <!-- CASA -->
    <td>
        <strong>Tipo Vivienda:</strong> <?= $row['tipo_vivienda'] ?><br>
        <strong>Tipo de Vivienda:</strong> <?= $row['vivienda_propia'] ?><br>
        <strong>¿Tiene Mascotas?</strong> <?= $row['tiene_mascotas'] ?>
    </td>

    <!-- INFO EXTRA -->
    <td>
        <strong>Experiencia:</strong><br><?= $row['experiencia'] ?><br><br>
        <strong>Motivo:</strong><br><?= $row['motivo'] ?>
    </td>

    <!-- FECHA -->
    <td><?= $row['fecha_solicitud'] ?></td>

</tr>
<?php endwhile; ?>

</table>
</div>
</body>
</html>
