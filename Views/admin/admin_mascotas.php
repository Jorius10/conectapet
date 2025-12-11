<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

// 🔒 Solo administradores
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'administrador') {
    header("Location: login.php");
    exit();
}

// Razas por especie
$razas_por_especie = [
    'perro' => ['Labrador','Husky Siberiano','Mestizo','Pitbull','Golden Retriever', 'Bulldog', 'Beagle', 'Otro'],
    'gato' => ['Mestizo','Bombay','Siames', 'Persa', 'Maine Coon', 'Otro'],
    'otro' => ['Conejo', 'Loro', 'Hamster', 'Otro']
];

/* ============================================================
   🔧 AGREGAR / EDITAR / ELIMINAR MASCOTAS
============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    // Campos comunes
    $nombre = trim($_POST['nombre']);
    $especie = trim($_POST['especie']);
    $raza = trim($_POST['raza']);
    $sexo = trim($_POST['sexo']);
    $edad_meses = intval($_POST['edad_meses']);
    $tamano = trim($_POST['tamano']);
    $estado = trim($_POST['estado']);
    $descripcion = trim($_POST['descripcion'] ?? '');

    // -------------------------
    //   PROCESAR FOTO
    // -------------------------
    $main_photo_url = NULL;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $carpeta = __DIR__ . "/../../public/img/mascotas/"; // carpeta absoluta
        if (!is_dir($carpeta)) mkdir($carpeta, 0777, true);

        $nombreFoto = "pet_" . time() . "_" . basename($_FILES['foto']['name']);
        $rutaDestino = $carpeta . $nombreFoto;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $rutaDestino)) {
            $main_photo_url = $nombreFoto;
        }
    }

    /* ---- AGREGAR ---- */
    if ($accion === 'agregar') {
        $stmt = $conn->prepare("
            INSERT INTO mascotas (nombre, especie, raza, sexo, edad_meses, tamano, estado, descripcion, main_photo_url)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssssiisss",
            $nombre, $especie, $raza, $sexo, $edad_meses, $tamano, $estado, $descripcion, $main_photo_url
        );
        $stmt->execute();
    }

    /* ---- EDITAR ---- */
    if ($accion === 'editar' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        if ($main_photo_url) {
            $stmt = $conn->prepare("
                UPDATE mascotas
                SET nombre=?, especie=?, raza=?, sexo=?, edad_meses=?, tamano=?, estado=?, descripcion=?, main_photo_url=?
                WHERE id=?
            ");
            $stmt->bind_param("ssssiisssi",
                $nombre, $especie, $raza, $sexo, $edad_meses, $tamano, $estado, $descripcion, $main_photo_url, $id
            );
        } else {
            $stmt = $conn->prepare("
                UPDATE mascotas
                SET nombre=?, especie=?, raza=?, sexo=?, edad_meses=?, tamano=?, estado=?, descripcion=?
                WHERE id=?
            ");
            $stmt->bind_param("ssssisssi",
                $nombre, $especie, $raza, $sexo, $edad_meses, $tamano, $estado, $descripcion, $id
            );
        }
        $stmt->execute();
    }

    /* ---- ELIMINAR ---- */
    if ($accion === 'eliminar' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $res = $conn->query("SELECT main_photo_url FROM mascotas WHERE id=$id");
        if ($res && $row = $res->fetch_assoc()) {
            $foto = $row['main_photo_url'];
            if ($foto && file_exists(__DIR__ . "/../../public/img/mascotas/" . $foto)) {
                unlink(__DIR__ . "/../../public/img/mascotas/" . $foto);
            }
        }
        $conn->query("DELETE FROM mascotas WHERE id=$id");
    }

    header("Location: admin_mascotas.php");
    exit();
}
// Paginación
$por_pagina = 6;
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$offset = ($pagina - 1) * $por_pagina;

// Total de mascotas
$total_result = $conn->query("SELECT COUNT(*) AS total FROM mascotas");
$total_fila = $total_result->fetch_assoc();
$total = $total_fila['total'];

$total_paginas = ceil($total / $por_pagina);

/* ============================================================
   📌 TRAER TODAS LAS MASCOTAS
============================================================ */
$mascotas = $conn->query("
    SELECT * 
    FROM mascotas 
    ORDER BY id DESC 
    LIMIT $por_pagina 
    OFFSET $offset
");


?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin - Mascotas</title>
<style>
body { 
    font-family: Arial, sans-serif; 
    background:#e8f3f5; 
    margin:0; 
    padding:0; 
}

.container { 
    max-width: 1100px; 
    margin:50px auto; 
    background:white; 
    padding:2rem; 
    border-radius:16px; 
    box-shadow:0 4px 12px rgba(0,0,0,0.08); 
}

/* Títulos */
h1, h2 { 
    text-align:center; 
    margin-bottom:1.8rem; 
    font-weight:800; 
    color:#333; 
}

/* FORM CON ESTILO (igual que admin_contactos) */
form {
    background:#ffffff;
    padding:20px;
    border-radius:12px;
    margin-bottom:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.12);
    border-left:6px solid #3498db;
}

form input, 
form select, 
form textarea { 
    width:100%; 
    padding:10px; 
    margin:6px 0 12px; 
    border-radius:8px; 
    border:1px solid #cfe2e6; 
    background:#f9fdfd; 
    transition:0.2s;
}

form input:focus, 
form select:focus, 
form textarea:focus {
    border-color:#3498db;
    outline:none;
    background:white;
}

/* GRID */
.mascotas-grid { 
    display:grid; 
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); 
    gap:1.6rem; 
}

/* TARJETAS */
.mascota-card { 
    background:#ffffff; 
    padding:1.3rem; 
    border-radius:14px; 
    text-align:center; 
    box-shadow:0 4px 14px rgba(0,0,0,0.1);
    border-top:5px solid #3498db;
    transition:0.25s;
}

.mascota-card:hover {
    transform: translateY(-4px);
    box-shadow:0 6px 18px rgba(0,0,0,0.15);
}

/* IMÁGENES */
.mascota-card img { 
    width:200px; 
    height:200px; 
    object-fit:cover; 
    border-radius:14px; 
    margin-bottom:10px; 
    box-shadow:0 2px 10px rgba(0,0,0,0.15);
}

/* BOTONES */
button { 
    padding:10px 14px; 
    border:none; 
    border-radius:8px; 
    cursor:pointer; 
    font-weight:bold; 
    margin-top:5px; 
    transition:0.25s;
}

button.agregar { background:#22c55e; color:white; }
button.agregar:hover { background:#1ea34e; }

button.eliminar { background:#ef4444; color:white; }
button.eliminar:hover { background:#d12f2f; }

a.boton-volver {
    display:inline-block; 
    padding:10px 18px; 
    background:#3498db; 
    color:white; 
    text-decoration:none; 
    border-radius:8px; 
    font-weight:bold; 
    margin-bottom:20px;
    transition:0.25s;
}

a.boton-volver:hover {
    background:#1f75b6;
}
.paginacion {
    text-align:center;
    margin-top:30px;
}
.pagina-btn, .pagina-num {
    display:inline-block;
    margin:0 5px;
    padding:8px 14px;
    background:#3498db;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
    transition:0.2s;
}
.pagina-btn:hover, .pagina-num:hover { background:#267cb7; }
.pagina-num.activa { background:#1e5f8d; }
</style>
</style>
</head>
<body>
<div class="container">

<h1>Gestionar Mascotas 🐶</h1>

<!-- FORM AGREGAR -->
<h2>Agregar Nueva Mascota</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="agregar">

    <input type="text" name="nombre" placeholder="Nombre" required>

    <select name="especie" id="especie" required>
        <option value="">Seleccione especie</option>
        <option value="perro">Perro</option>
        <option value="gato">Gato</option>
    </select>

    <select name="raza" id="raza" required>
        <option value="">Seleccione raza</option>
    </select>

    <select name="sexo" required>
        <option value="">Seleccione sexo</option>
        <option value="M">Macho</option>
        <option value="F">Hembra</option>
        <option value="Desconocido">Desconocido</option>
    </select>

    <input type="number" name="edad_meses" placeholder="Edad en meses" min="0" required>

    <select name="tamano" required>
        <option value="">Seleccione tamaño</option>
        <option value="pequeño">Pequeño</option>
        <option value="mediano">Mediano</option>
        <option value="grande">Grande</option>
    </select>

    <select name="estado">
        <option value="disponible">Disponible</option>
        <option value="en_proceso">En proceso</option>
        <option value="adoptado">Adoptado</option>
    </select>

    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <input type="file" name="foto" accept="image/*">

    <button type="submit" class="agregar">Agregar Mascota</button>
</form>

<h2>Listado de Mascotas</h2>
<a href="panel_admin.php" style=" display:inline-block; 
padding:10px 18px; 
background:#3498db; 
color:white; 
text-decoration:none; 
border-radius:8px; 
font-weight:bold; 
margin-bottom:20px; "> ⬅ Volver al Panel Admin </a> 

<a href="/conectapet/views/mascotas/mascotas.php" style=" display:inline-block; 
padding:10px 18px; 
background:#3498db; 
color:white; 
text-decoration:none; 
border-radius:8px; 
font-weight:bold; 
margin-bottom:20px; "> Ir a ver Mascotas </a>

<div class="mascotas-grid">
<?php while ($m = $mascotas->fetch_assoc()): ?>
<div class="mascota-card">
<?php
$foto = $m['main_photo_url'] ? "/conectapet/public/img/mascotas/" . $m['main_photo_url'] : "https://via.placeholder.com/300x200?text=Mascota";
?>
<img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($m['nombre']) ?>">

<h4><?= htmlspecialchars($m['nombre']) ?></h4>
<p><?= htmlspecialchars($m['especie'] . ' - ' . $m['raza']) ?></p>
<p>Edad: <?= intval($m['edad_meses']) ?> meses</p>
<p>Tamaño: <?= htmlspecialchars($m['tamano']) ?></p>
<p>Estado: <?= htmlspecialchars($m['estado']) ?></p>

<!-- FORM EDITAR -->
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?= $m['id'] ?>">

    <input type="text" name="nombre" value="<?= htmlspecialchars($m['nombre']) ?>" required>
    <select name="especie" class="especie">
        <option value="perro" <?= $m['especie']=='perro'?'selected':'' ?>>Perro</option>
        <option value="gato" <?= $m['especie']=='gato'?'selected':'' ?>>Gato</option>
        <option value="otro" <?= $m['especie']=='otro'?'selected':'' ?>>Otro</option>
    </select>
    <select name="raza" class="raza" data-valor="<?= htmlspecialchars($m['raza']) ?>"></select>

    <select name="sexo">
        <option value="M" <?= $m['sexo']=='M'?'selected':'' ?>>Macho</option>
        <option value="F" <?= $m['sexo']=='F'?'selected':'' ?>>Hembra</option>
        <option value="Desconocido" <?= $m['sexo']=='Desconocido'?'selected':'' ?>>Desconocido</option>
    </select>

    <input type="number" name="edad_meses" value="<?= intval($m['edad_meses']) ?>" required>
    <!-- Tamaño (SELECT) -->
<select name="tamano" required>
    <option value="">Seleccione tamaño</option>
    <option value="pequeño" <?= $m['tamano']=='pequeño' ? 'selected' : '' ?>>Pequeño</option>
    <option value="mediano" <?= $m['tamano']=='mediano' ? 'selected' : '' ?>>Mediano</option>
    <option value="grande"  <?= $m['tamano']=='grande'  ? 'selected' : '' ?>>Grande</option>
</select>


    <select name="estado">
        <option value="disponible" <?= $m['estado']=='disponible'?'selected':'' ?>>Disponible</option>
        <option value="en_proceso" <?= $m['estado']=='en_proceso'?'selected':'' ?>>En proceso</option>
        <option value="adoptado" <?= $m['estado']=='adoptado'?'selected':'' ?>>Adoptado</option>
    </select>

    <textarea name="descripcion"><?= htmlspecialchars($m['descripcion']) ?></textarea>
    <input type="file" name="foto" accept="image/*">

    <button type="submit" class="agregar">Guardar Cambios</button>
</form>

<!-- FORM ELIMINAR -->
<form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta mascota?');">
    <input type="hidden" name="accion" value="eliminar">
    <input type="hidden" name="id" value="<?= $m['id'] ?>">
    <button type="submit" class="eliminar">Eliminar</button>
</form>
</div>
<?php endwhile; ?>
</div>
<!-- =======================================================
     🔥 PAGINACIÓN VISUAL
======================================================= -->
<div class="paginacion">

    <?php if ($pagina > 1): ?>
        <a class="pagina-btn" href="?pagina=<?= $pagina - 1 ?>">← Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
        <a class="pagina-num <?= $i == $pagina ? 'activa' : '' ?>" 
           href="?pagina=<?= $i ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($pagina < $total_paginas): ?>
        <a class="pagina-btn" href="?pagina=<?= $pagina + 1 ?>">Siguiente →</a>
    <?php endif; ?>

<script>
// Razas
const razas = <?= json_encode($razas_por_especie) ?>;

// Agregar
const selectAgregar = document.getElementById('raza');
document.getElementById('especie').addEventListener('change', () => {
    const especie = document.getElementById('especie').value;
    selectAgregar.innerHTML = '<option value="">Seleccione raza</option>';
    if (razas[especie]) {
        razas[especie].forEach(r => {
            const opt = document.createElement('option');
            opt.value = r;
            opt.textContent = r;
            selectAgregar.appendChild(opt);
        });
    }
});

// Editar
document.querySelectorAll('.raza').forEach(select => {
    const form = select.closest('form');
    const especieSelect = form.querySelector('.especie');
    function actualizar() {
        const especie = especieSelect.value;
        select.innerHTML = '<option value="">Seleccione raza</option>';
        if (razas[especie]) {
            razas[especie].forEach(r => {
                const opt = document.createElement('option');
                opt.value = r;
                opt.textContent = r;
                select.appendChild(opt);
            });
        }
        select.value = select.dataset.valor;
    }
    actualizar();
    especieSelect.addEventListener('change', actualizar);
});
</script>
</body>
</html>
