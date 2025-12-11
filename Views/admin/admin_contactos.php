<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

/* ============================================================
   CRUD CONTACTOS
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    if ($accion === 'agregar' || $accion === 'editar') {
        $nombre = trim($_POST['nombre']);
        $tipo = trim($_POST['tipo']);
        $telefono = trim($_POST['telefono']);
        $correo = trim($_POST['correo']);
        $direccion = trim($_POST['direccion']);
        $redes = trim($_POST['redes']);
        $lat = !empty($_POST['lat']) ? floatval($_POST['lat']) : NULL;
        $lng = !empty($_POST['lng']) ? floatval($_POST['lng']) : NULL;

        $imagen_url = NULL;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $carpetaServidor = __DIR__ . '/../../public/img/contactos/';
            if (!is_dir($carpetaServidor)) mkdir($carpetaServidor, 0777, true);

            $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
            $rutaDestino = $carpetaServidor . $nombreImagen;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
                $imagen_url = "public/img/contactos/" . $nombreImagen;
            }
        }

        if ($accion === 'agregar') {
            $stmt = $conn->prepare("
                INSERT INTO contactos (nombre, tipo, telefono, correo, direccion, redes, imagen, lat, lng)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssssssdd",
                $nombre, $tipo, $telefono, $correo, $direccion, $redes, $imagen_url, $lat, $lng
            );
            $stmt->execute();
        }

        if ($accion === 'editar' && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            if ($imagen_url) {
                $stmt = $conn->prepare("
                    UPDATE contactos
                    SET nombre=?, tipo=?, telefono=?, correo=?, direccion=?, redes=?, imagen=?, lat=?, lng=?
                    WHERE id=?
                ");
                $stmt->bind_param("sssssssddi",
                    $nombre, $tipo, $telefono, $correo, $direccion, $redes, $imagen_url, $lat, $lng, $id
                );
            } else {
                $stmt = $conn->prepare("
                    UPDATE contactos
                    SET nombre=?, tipo=?, telefono=?, correo=?, direccion=?, redes=?, lat=?, lng=?
                    WHERE id=?
                ");
                $stmt->bind_param("ssssssddi",
                    $nombre, $tipo, $telefono, $correo, $direccion, $redes, $lat, $lng, $id
                );
            }
            $stmt->execute();
        }

        header("Location: admin_contactos.php");
        exit();
    }

    if ($accion === 'eliminar' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $res = $conn->query("SELECT imagen FROM contactos WHERE id=$id");
        if ($res && $row = $res->fetch_assoc()) {
            $img = $row['imagen'];
            if ($img && file_exists(__DIR__ . '/../../' . $img)) unlink(__DIR__ . '/../../' . $img);
        }
        $conn->query("DELETE FROM contactos WHERE id=$id");
        header("Location: admin_contactos.php");
        exit();
    }
}

/* ============================================================
   TRAER CONTACTOS
============================================================ */
$contactos = $conn->query("SELECT * FROM contactos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin - Contactos</title>

<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background:#ecf2f3;
    margin:0;
    padding:0;
}

.container {
    max-width:1200px;
    margin:40px auto;
    background:white;
    padding:2.5rem;
    border-radius:16px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

h1 {
    text-align:center;
    margin-bottom:1rem;
    color:#234044;
}

.section-title {
    margin-top:40px;
    color:#234044;
}

/* FORMULARIO AGREGAR */
form {
    margin-bottom:30px;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(240px,1fr));
    gap:15px;
}

input,select,textarea {
    padding:10px;
    border-radius:8px;
    border:1px solid #b7d4d6;
    background:#f8ffff;
    font-size:0.95rem;
}

button {
    padding:10px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    transition:0.2s;
}

button.agregar {
    background:#22c55e;
    color:white;
}

button.agregar:hover {
    background:#18a34a;
}

button.eliminar {
    background:#ef4444;
    color:white;
}

button.eliminar:hover {
    background:#c62828;
}

.back-btn {
    display:inline-block;
    padding:10px 18px;
    background:#3498db;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    margin-right:10px;
}

.back-btn:hover {
    background:#2176b8;
}

/* TARJETAS */
.contactos-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 🔥 Máximo 3 */
    gap: 1.6rem;
    margin-top: 20px;
}

@media (max-width: 1000px) {
    .contactos-grid {
        grid-template-columns: repeat(2, 1fr); /* pantallas medianas */
    }
}

@media (max-width: 680px) {
    .contactos-grid {
        grid-template-columns: 1fr; /* celulares */
    }
}

.contact-card {
    background:#ffffff;
    border-radius:14px;
    padding:1.2rem;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    transition:0.2s;
}

.contact-card:hover {
    transform:translateY(-3px);
}

.contact-card img {
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:10px;
}

.contact-card h4 {
    margin:10px 0;
    color:#234044;
    font-size:1.1rem;
    font-weight:600;
}

.contact-card p {
    background:#f1f9fa;
    padding:8px;
    border-radius:8px;
    font-size:0.9rem;
    border:1px solid #dceaea;
}

/* FORM EDITAR */
.contact-card form {
    grid-template-columns:1fr;
    margin-top:10px;
}

</style>

</head>
<body>
<div class="container">

<h1>Gestionar Contactos 📇</h1>

<h2 class="section-title">➕ Agregar Nuevo Contacto</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="agregar">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <select name="tipo" required>
        <option value="">Seleccione tipo</option>
        <option value="veterinaria">Veterinaria</option>
        <option value="albergue">Albergue</option>
        <option value="encargado">Encargado</option>
    </select>
    <input type="text" name="telefono" placeholder="Teléfono">
    <input type="email" name="correo" placeholder="Correo">
    <input type="text" name="direccion" placeholder="Dirección">
    <input type="text" name="redes" placeholder="Redes (URL)">
    <input type="text" name="lat" placeholder="Latitud">
    <input type="text" name="lng" placeholder="Longitud">
    <input type="file" name="imagen" accept="image/*">
    <button type="submit" class="agregar">Agregar Contacto</button>
</form>

<h2 class="section-title">📋 Listado de Contactos</h2>

<a href="panel_admin.php" class="back-btn">⬅ Volver al Panel</a>
<a href="/conectapet/views/contacto/contacto.php" class="back-btn">👁 Ver Contactos</a>

<div class="contactos-grid">

<?php while ($c = $contactos->fetch_assoc()): ?>

    <?php
        $defaultImg = '/conectapet/public/img/mascotas/default.jpg';
        if (!empty($c['imagen'])) {
            $clean = ltrim($c['imagen'], '/');
            if (str_starts_with($clean, "public/")) {
                $img = "/conectapet/" . $clean;
            } else {
                $img = "/conectapet/public/" . $clean;
            }
        } else {
            $img = $defaultImg;
        }
    ?>

    <div class="contact-card">
        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($c['nombre']) ?>">

        <h4><?= htmlspecialchars($c['nombre']); ?> (<?= htmlspecialchars($c['tipo']); ?>)</h4>

        <p><strong>Tel:</strong> <?= htmlspecialchars($c['telefono']); ?></p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($c['correo']); ?></p>
        <p><strong>Dirección:</strong> <?= htmlspecialchars($c['direccion']); ?></p>
        <p><strong>Redes:</strong> <a href="<?= htmlspecialchars($c['redes']); ?>" target="_blank"><?= htmlspecialchars($c['redes']); ?></a></p>
        <p><strong>Lat:</strong> <?= $c['lat']; ?> | <strong>Lng:</strong> <?= $c['lng']; ?></p>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $c['id']; ?>">

            <input type="text" name="nombre" value="<?= $c['nombre']; ?>" required>
            <select name="tipo">
                <option value="veterinaria" <?= $c['tipo']=='veterinaria'?'selected':'' ?>>Veterinaria</option>
                <option value="albergue" <?= $c['tipo']=='albergue'?'selected':'' ?>>Albergue</option>
                <option value="encargado" <?= $c['tipo']=='encargado'?'selected':'' ?>>Encargado</option>
            </select>
            <input type="text" name="telefono" value="<?= $c['telefono']; ?>">
            <input type="email" name="correo" value="<?= $c['correo']; ?>">
            <input type="text" name="direccion" value="<?= $c['direccion']; ?>">
            <input type="text" name="redes" value="<?= $c['redes']; ?>">
            <input type="text" name="lat" value="<?= $c['lat']; ?>">
            <input type="text" name="lng" value="<?= $c['lng']; ?>">
            <input type="file" name="imagen">

            <button type="submit" class="agregar">Guardar Cambios</button>
        </form>

        <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este contacto?');">
            <input type="hidden" name="accion" value="eliminar">
            <input type="hidden" name="id" value="<?= $c['id']; ?>">
            <button type="submit" class="eliminar">Eliminar</button>
        </form>

    </div>

<?php endwhile; ?>

</div>

</div>
</body>
</html>
