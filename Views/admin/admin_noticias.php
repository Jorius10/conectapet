<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

// 🔒 Solo administradores
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

/* ============================================================
   🔧 AGREGAR / EDITAR / ELIMINAR NOTICIAS
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    
    if ($accion === 'agregar' || $accion === 'editar') {
        $titulo = trim($_POST['titulo']);
        $resumen = trim($_POST['resumen']);
        $contenido = trim($_POST['contenido']);
        $categoria = trim($_POST['categoria']);
        $fecha = $_POST['fecha_publicacion'] ?? date('Y-m-d');

        // -------------------------
        //   PROCESAR IMAGEN
        // -------------------------
        $imagen_url = NULL;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $carpetaServidor = __DIR__ . '/../../public/img/noticias/'; // ruta absoluta

            if (!is_dir($carpetaServidor)) {
                mkdir($carpetaServidor, 0777, true);
            }

            $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
            $rutaDestino = $carpetaServidor . $nombreImagen;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                $imagen_url = "public/img/noticias/" . $nombreImagen;
            }
        }

        /* ---- AGREGAR ---- */
        if ($accion === 'agregar') {
            $stmt = $conn->prepare("
                INSERT INTO noticias (titulo, resumen, contenido, categoria, fecha_publicacion, imagen)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssssss", $titulo, $resumen, $contenido, $categoria, $fecha, $imagen_url);
            $stmt->execute();
        }

        /* ---- EDITAR ---- */
        if ($accion === 'editar' && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            if ($imagen_url) {
                $stmt = $conn->prepare("
                    UPDATE noticias
                    SET titulo=?, resumen=?, contenido=?, categoria=?, fecha_publicacion=?, imagen=?
                    WHERE id=?
                ");
                $stmt->bind_param("ssssssi", $titulo, $resumen, $contenido, $categoria, $fecha, $imagen_url, $id);
            } else {
                $stmt = $conn->prepare("
                    UPDATE noticias
                    SET titulo=?, resumen=?, contenido=?, categoria=?, fecha_publicacion=?
                    WHERE id=?
                ");
                $stmt->bind_param("sssssi", $titulo, $resumen, $contenido, $categoria, $fecha, $id);
            }
            $stmt->execute();
        }

        header("Location: admin_noticias.php");
        exit();
    }

    /* ---- ELIMINAR ---- */
    if ($accion === 'eliminar' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $res = $conn->query("SELECT imagen FROM noticias WHERE id=$id");
        if ($res && $row = $res->fetch_assoc()) {
            $img = $row['imagen'];
            if ($img && file_exists(__DIR__ . '/../../' . $img)) unlink(__DIR__ . '/../../' . $img);
        }
        $conn->query("DELETE FROM noticias WHERE id=$id");
        header("Location: admin_noticias.php");
        exit();
    }
}

/* ============================================================
   📌 TRAER TODAS LAS NOTICIAS
============================================================ */
$noticias = $conn->query("SELECT * FROM noticias ORDER BY id DESC");

/* ============================================================
   📌 FUNCION PARA NORMALIZAR LA RUTA DE IMAGEN
============================================================ */
function rutaImagenWeb($rutaDB) {
    if (empty($rutaDB)) {
        return "https://via.placeholder.com/300x160?text=Sin+Imagen";
    }

    // Si ya empieza con / o /conectapet, dejamos como está
    if (str_starts_with($rutaDB, '/') || str_starts_with($rutaDB, '/conectapet')) {
        return $rutaDB;
    }

    // Si empieza con public/, agregamos /conectapet/
    if (str_starts_with($rutaDB, 'public/')) {
        return "/conectapet/" . $rutaDB;
    }

    // Caso por defecto
    return "/conectapet/public/" . $rutaDB;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin - Noticias</title>
<style>
body { font-family: Arial, sans-serif; background:#f1f9fa; margin:0; padding:0; }
.container { max-width: 1150px; margin:50px auto; background:white; padding:2rem; border-radius:12px; }
h1 { text-align:center; margin-bottom:2rem; }
.noticias-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.5rem; }
.noticia-card { background:#d1ecf1; padding:1rem; border-radius:10px; text-align:center; }
.noticia-card img { width:100%; height:160px; object-fit:cover; border-radius:10px; margin-bottom:10px; }
input, select, textarea { width:100%; padding:6px; margin:4px 0; border-radius:6px; border:1px solid #ccc; }
button { padding:8px 12px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; margin-top:5px; }
button.agregar { background:#22c55e; color:white; }
button.eliminar { background:#ef4444; color:white; }
</style>
</head>
<body>
<div class="container">

<h1>Gestionar Noticias 📰</h1>

<!-- FORM AGREGAR -->
<h2>Agregar Nueva Noticia</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="agregar">
    <input type="text" name="titulo" placeholder="Título" required>
    <textarea name="resumen" placeholder="Resumen breve" required></textarea>
    <textarea name="contenido" placeholder="Contenido completo" required></textarea>
    <select name="categoria" required>
        <option value="">Seleccione categoría</option>
        <option value="destacada">Destacada</option>
        <option value="campaña">Campaña</option>
        <option value="actividad">Actividad</option>
    </select>
    <input type="date" name="fecha_publicacion" value="<?= date('Y-m-d'); ?>" required>
    <input type="file" name="imagen" accept="image/*">
    <button type="submit" class="agregar">Agregar Noticia</button>
</form>

<!-- LISTADO -->
<h2>Listado de Noticias</h2>
<a href="panel_admin.php" style="display:inline-block;padding:10px 18px;background:#3498db;color:white;text-decoration:none;border-radius:8px;font-weight:bold;margin-bottom:20px;">⬅ Volver al Panel Admin</a>
<a href="/conectapet/views/noticias/noticias.php" style="display:inline-block;padding:10px 18px;background:#3498db;color:white;text-decoration:none;border-radius:8px;font-weight:bold;margin-bottom:20px;">Ir a ver noticias</a>

<div class="noticias-grid">
<?php while ($n = $noticias->fetch_assoc()): ?>
<div class="noticia-card">
<?php $foto = rutaImagenWeb($n['imagen']); ?>
<img src="<?= htmlspecialchars($foto); ?>" alt="<?= htmlspecialchars($n['titulo']); ?>">

<h4><?= htmlspecialchars($n['titulo']); ?></h4>
<p><strong>Categoría:</strong> <?= htmlspecialchars($n['categoria']); ?></p>
<p><strong>Fecha:</strong> <?= htmlspecialchars($n['fecha_publicacion']); ?></p>
<p><?= htmlspecialchars($n['resumen']); ?></p>

<!-- FORM EDITAR -->
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?= $n['id']; ?>">

    <input type="text" name="titulo" value="<?= htmlspecialchars($n['titulo']); ?>" required>
    <textarea name="resumen"><?= htmlspecialchars($n['resumen']); ?></textarea>
    <textarea name="contenido"><?= htmlspecialchars($n['contenido']); ?></textarea>

    <select name="categoria" required>
        <option value="destacada" <?= $n['categoria']=='destacada'?'selected':'' ?>>Destacada</option>
        <option value="campaña" <?= $n['categoria']=='campaña'?'selected':'' ?>>Campaña</option>
        <option value="actividad" <?= $n['categoria']=='actividad'?'selected':'' ?>>Actividad</option>
    </select>

    <input type="date" name="fecha_publicacion" value="<?= $n['fecha_publicacion']; ?>">
    <input type="file" name="imagen" accept="image/*">

    <button type="submit" class="agregar">Guardar Cambios</button>
</form>

<!-- FORM ELIMINAR -->
<form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta noticia?');">
    <input type="hidden" name="accion" value="eliminar">
    <input type="hidden" name="id" value="<?= $n['id']; ?>">
    <button type="submit" class="eliminar">Eliminar</button>
</form>
</div>
<?php endwhile; ?>
</div>
</div>
</body>
</html>
