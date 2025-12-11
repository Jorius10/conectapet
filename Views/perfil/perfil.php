<?php
session_start();
require_once __DIR__ . '/../../config/db_connect.php';

// =====================
// VERIFICAR SESIÓN
// =====================
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /conectapet/views/auth/login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// =====================
// OBTENER DATOS DEL USUARIO
// =====================
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

$foto_nombre = $usuario['foto'] ?? "default.png";
$foto_actual = "/conectapet/public/img/perfiles/" . $foto_nombre . "?t=" . time();

// =====================
// SECCIÓN
// =====================
$seccion = $_GET['seccion'] ?? "editar";
$success = "";
$error = "";

// =====================
// PROCESO ACTUALIZAR DATOS PERSONALES
// =====================
if(isset($_POST['actualizar_datos'])){
    $nuevoNombre = trim($_POST['nombre']);
    $nuevoCorreo = trim($_POST['correo']);

    // Verificar si el correo ya existe para otro usuario
    $check = $conn->prepare("SELECT id FROM usuarios WHERE correo=? AND id!=?");
    $check->bind_param("si", $nuevoCorreo, $usuario_id);
    $check->execute();
    $resultado = $check->get_result();

    if($resultado->num_rows > 0){
        $error = "Ese correo ya está en uso.";
    } else {
        $upd = $conn->prepare("UPDATE usuarios SET nombre=?, correo=? WHERE id=?");
        $upd->bind_param("ssi", $nuevoNombre, $nuevoCorreo, $usuario_id);
        if($upd->execute()){
            $_SESSION['usuario_nombre'] = $nuevoNombre;
            $_SESSION['usuario_correo'] = $nuevoCorreo;
            $usuario['nombre'] = $nuevoNombre;
            $usuario['correo'] = $nuevoCorreo;
            $success = "Datos actualizados correctamente.";
        } else {
            $error = "Error al guardar cambios.";
        }
    }
}

// =====================
// PROCESO GUARDAR PREFERENCIAS
// =====================
if(isset($_POST['guardar_preferencias'])){
    $telefono   = $_POST['telefono'] ?? '';
    $direccion  = $_POST['direccion'] ?? '';
    $biografia  = $_POST['biografia'] ?? '';
    $facebook   = $_POST['facebook'] ?? '';
    $instagram  = $_POST['instagram'] ?? '';
    $ciudad     = $_POST['ciudad'] ?? '';

    $upd = $conn->prepare("UPDATE usuarios SET telefono=?, direccion=?, biografia=?, facebook=?, instagram=?, ciudad=? WHERE id=?");
    $upd->bind_param("ssssssi", $telefono, $direccion, $biografia, $facebook, $instagram, $ciudad, $usuario_id);
    if($upd->execute()){
        $usuario['telefono'] = $telefono;
        $usuario['direccion'] = $direccion;
        $usuario['biografia'] = $biografia;
        $usuario['facebook'] = $facebook;
        $usuario['instagram'] = $instagram;
        $usuario['ciudad'] = $ciudad;
        $success = "Preferencias guardadas correctamente.";
    } else {
        $error = "Error al actualizar preferencias.";
    }
}

// =====================
// ACTUALIZAR FOTO DE PERFIL
// =====================
if(isset($_POST['actualizar_foto']) && isset($_FILES['foto'])){
    $archivo = $_FILES['foto'];
    if($archivo['error'] === UPLOAD_ERR_OK){
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','gif'];

        if(in_array($ext, $permitidas)){
            $nuevo_nombre = "user_" . $usuario_id . "." . $ext;
            $ruta_destino = __DIR__ . "/../../public/img/perfiles/" . $nuevo_nombre;

            if(move_uploaded_file($archivo['tmp_name'], $ruta_destino)){
                // Actualizar en DB
                $upd = $conn->prepare("UPDATE usuarios SET foto=? WHERE id=?");
                $upd->bind_param("si", $nuevo_nombre, $usuario_id);
                if($upd->execute()){
                    $usuario['foto'] = $nuevo_nombre;
                    $foto_actual = "/conectapet/public/img/perfiles/" . $nuevo_nombre . "?t=" . time();
                    $_SESSION['usuario_foto'] = $nuevo_nombre; // <-- ACTUALIZAR SESIÓN
                    $success = "Foto de perfil actualizada correctamente.";
                } else {
                    $error = "Error al actualizar la foto en la base de datos.";
                }
            } else {
                $error = "Error al subir el archivo.";
            }
        } else {
            $error = "Formato no permitido. Usa jpg, jpeg, png o gif.";
        }
    } else {
        $error = "Error al subir archivo. Código: " . $archivo['error'];
    }
}


// =====================
// ELIMINAR FOTO DE PERFIL
// =====================
if(isset($_POST['eliminar_foto'])){
    if($usuario['foto'] && $usuario['foto'] !== 'default.png'){
        $ruta_actual = __DIR__ . "/../../public/img/perfiles/" . $usuario['foto'];
        if(file_exists($ruta_actual)){
            unlink($ruta_actual);
        }
    }
    $upd = $conn->prepare("UPDATE usuarios SET foto='default.png' WHERE id=?");
    $upd->bind_param("i", $usuario_id);
    if($upd->execute()){
        $usuario['foto'] = 'default.png';
        $foto_actual = "/conectapet/public/img/perfiles/default.png?t=" . time();
        $_SESSION['usuario_foto'] = 'default.png'; // <-- ACTUALIZAR SESIÓN
        $success = "Foto eliminada correctamente.";
    } else {
        $error = "Error al eliminar la foto.";
    }
}

// =====================
// ESTADÍSTICAS
// =====================
if ($seccion === "actividad") {
    $periodo = $_GET['periodo'] ?? 'dia';

    // Contar adopciones
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM adopciones WHERE usuario_id=?");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $adoptadas = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

    // Sumar donaciones
    $stmt = $conn->prepare("SELECT SUM(monto) AS total FROM donaciones WHERE id_usuario=?");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $donaciones = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

    // Preparar datos para gráfico según periodo
    switch($periodo){
        case 'semana':
            $sql = "SELECT YEARWEEK(fecha_donacion) AS periodo, SUM(monto) AS total 
                    FROM donaciones WHERE id_usuario=? 
                    GROUP BY periodo ORDER BY periodo ASC";
            break;
        case 'mes':
            $sql = "SELECT DATE_FORMAT(fecha_donacion,'%Y-%m') AS periodo, SUM(monto) AS total 
                    FROM donaciones WHERE id_usuario=? 
                    GROUP BY periodo ORDER BY periodo ASC";
            break;
        default:
            $sql = "SELECT DATE(fecha_donacion) AS periodo, SUM(monto) AS total 
                    FROM donaciones WHERE id_usuario=? 
                    GROUP BY periodo ORDER BY periodo ASC";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $totales = [];
    while($row = $result->fetch_assoc()){
        $labels[] = $row['periodo'];
        $totales[] = $row['total'];
    }

    $labels_json = json_encode($labels);
    $totales_json = json_encode($totales);
}

// =====================
// SUBIR MASCOTA
// =====================
if(isset($_POST['subir_mascota'])){
    $nombre     = trim($_POST['nombre']);
    $especie    = $_POST['especie'];
    $raza       = trim($_POST['raza']);
    $sexo       = $_POST['sexo'] ?? 'Desconocido';
    $edad       = (int)($_POST['edad_meses'] ?? 0);
    $tamano     = $_POST['tamano'] ?? 'mediano';

    $foto_nombre = 'default_pet.png'; // Imagen por defecto
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK){
        $archivo = $_FILES['foto'];
        $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','gif'];

        if(in_array($ext, $permitidas)){
            $foto_nombre = "pet_" . time() . "." . $ext;
            $ruta_destino = __DIR__ . "/../../public/img/solicitudes/" . $foto_nombre;
            move_uploaded_file($archivo['tmp_name'], $ruta_destino);
        }
    }

    // Insertar en DB
$stmt = $conn->prepare("INSERT INTO solicitudes_mascotas (usuario_id, nombre, especie, raza, sexo, edad_meses, tamano, main_photo_url) VALUES (?,?,?,?,?,?,?,?)");
$stmt->bind_param("isssisss", $usuario_id, $nombre, $especie, $raza, $sexo, $edad, $tamano, $foto_nombre);


    if($stmt->execute()){
        $success = "Mascota subida correctamente.";
    } else {
        $error = "Error al subir la mascota.";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil - ConectaPet</title>
<style>
/* ===================== ESTILOS ===================== */
* { box-sizing:border-box; margin:0; padding:0; font-family:'Segoe UI', sans-serif; }
body { background:#f3f4f6; color:#111; }
.container { display:flex; min-height:100vh; }
.sidebar { width:260px; background:#0ea5e9; color:white; padding:30px 20px; display:flex; flex-direction:column; border-radius:0 20px 20px 0; box-shadow:4px 0 12px rgba(0,0,0,0.15); }
.avatar { width:120px; height:120px; border-radius:50%; margin:0 auto 15px; object-fit:cover; border:4px solid white; box-shadow:0 0 10px rgba(0,0,0,0.2); }
.welcome { text-align:center; margin-bottom:25px; font-size:18px; font-weight:600; }
.menu a { display:block; color:white; text-decoration:none; padding:12px 16px; margin-bottom:10px; border-radius:10px; transition:0.3s; }
.menu a:hover { background:rgba(255,255,255,0.25); transform:translateX(4px); }
.menu a.active { background:rgba(255,255,255,0.35); font-weight:bold; border-left:4px solid white; padding-left:14px; }
.content { flex:1; padding:40px; overflow-y:auto; }
.panel { background:white; padding:30px; border-radius:15px; margin-bottom:30px; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
h2 { color:#0ea5e9; margin-bottom:20px; }
h3 { margin-top:20px; margin-bottom:15px; color:#0ea5e9; }
input, select, textarea { width:100%; padding:12px; margin-bottom:15px; border:1px solid #d1d5db; border-radius:10px; background:#f8fafc; font-size:14px; }
textarea { resize:vertical; min-height:80px; }
button { background:#0ea5e9; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer; transition:0.3s; }
button:hover { background:#0284c7; }
.success { padding:12px; background:#d1fae5; color:#065f46; border-radius:10px; margin-bottom:15px; }
.error { padding:12px; background:#fee2e2; color:#991b1b; border-radius:10px; margin-bottom:15px; }
.stats { display:flex; gap:20px; margin-top:30px; flex-wrap:wrap; }
.stat-card { flex:1; min-width:150px; background:#e0f2fe; padding:20px; border-radius:15px; text-align:center; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
.stat-card h4 { margin-bottom:10px; color:#0369a1; }
.stat-card p { font-size:20px; font-weight:bold; color:#0c4a6e; }
@media (max-width:900px){ .container{flex-direction:column;} .sidebar{width:100%; border-radius:0 0 20px 20px; box-shadow:none; padding:20px;} .content{padding:20px;} .stats{flex-direction:column;} }
</style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <img src="<?php echo $foto_actual; ?>" class="avatar" alt="Avatar">
        <div class="welcome">Hola, <?php echo htmlspecialchars($usuario['nombre']); ?></div>
        <div class="menu">
            <a href="?seccion=editar" class="<?php if($seccion==='editar') echo 'active'; ?>">Editar Perfil</a>
            <a href="?seccion=actividad" class="<?php if($seccion==='actividad') echo 'active'; ?>">Mi Actividad</a>
            <a href="?seccion=config" class="<?php if($seccion==='config') echo 'active'; ?>">Configuración</a>
            <a href="?seccion=subir_mascota" class="<?php if($seccion==='subir_mascota') echo 'active'; ?>">Subir Mascota</a>
            <a href="/conectapet/public/index.php">Volver al Inicio</a>
            <a href="/conectapet/views/auth/logout.php">Cerrar Sesión</a>
        </div>
    </div>

    <div class="content">
        <?php if($success) echo "<div class='success'>$success</div>"; ?>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>

        <?php if($seccion==="editar"): ?>
            <div class="panel">
                <h2>Editar Perfil</h2>
                <form method="post">
                    <label>Nombre</label>
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    <label>Correo</label>
                    <input type="email" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                    <button type="submit" name="actualizar_datos">Actualizar Datos</button>
                </form>

                <h3 style="margin-top:30px;">Preferencias</h3>
                <form method="post">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>">
                    <label>Dirección</label>
                    <input type="text" name="direccion" value="<?php echo htmlspecialchars($usuario['direccion'] ?? ''); ?>">
                    <label>Biografía</label>
                    <textarea name="biografia"><?php echo htmlspecialchars($usuario['biografia'] ?? ''); ?></textarea>
                    <label>Facebook</label>
                    <input type="text" name="facebook" value="<?php echo htmlspecialchars($usuario['facebook'] ?? ''); ?>">
                    <label>Instagram</label>
                    <input type="text" name="instagram" value="<?php echo htmlspecialchars($usuario['instagram'] ?? ''); ?>">
                    <label>Ciudad</label>
                    <input type="text" name="ciudad" value="<?php echo htmlspecialchars($usuario['ciudad'] ?? ''); ?>">
                    <button type="submit" name="guardar_preferencias">Guardar Preferencias</button>
                </form>
            </div>
        <?php elseif($seccion==="actividad"): ?>
            <div class="panel">
                <h2>Mi Actividad</h2>
                <div class="stats">
                    <div class="stat-card">
                        <h4>Solicitud de adopciones</h4>
                        <p><?php echo $adoptadas; ?></p>
                    </div>
                    <div class="stat-card">
                        <h4>Total Donaciones</h4>
                        <p>S/ <?php echo $donaciones ?? 0; ?></p>
                    </div>
                </div>

                <label for="periodo-select" style="margin-top:20px;">Ver donaciones por:</label>
                <select id="periodo-select">
                    <option value="dia" <?php if($periodo=='dia') echo 'selected'; ?>>Día</option>
                    <option value="semana" <?php if($periodo=='semana') echo 'selected'; ?>>Semana</option>
                    <option value="mes" <?php if($periodo=='mes') echo 'selected'; ?>>Mes</option>
                </select>

                <canvas id="donacionesChart" width="600" height="400" style="max-width:100%; margin-top:20px;"></canvas>
            </div>


        <?php elseif($seccion === "config"): ?>


<div class="panel">
    <h2>Configuración de Perfil</h2>

    <!-- Cambiar Foto -->
    <h3>Foto de Perfil</h3>
    <form method="post" enctype="multipart/form-data">
        <img src="<?php echo $foto_actual; ?>" alt="Avatar" class="avatar" style="width:100px; height:100px; margin-bottom:10px;">
        <input type="file" name="foto" accept="image/*">
        <button type="submit" name="actualizar_foto">Actualizar Foto</button>
        <button type="submit" name="eliminar_foto" style="background:#f87171;">Eliminar Foto</button>
    </form>

<?php elseif($seccion === "subir_mascota"): ?>
<div class="panel">
    <h2>Subir Nueva Mascota</h2>
    <form method="post" enctype="multipart/form-data">
        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Especie</label>
        <select name="especie" required>
            <option value="">Seleccione especie</option>
            <option value="perro">Perro</option>
            <option value="gato">Gato</option>
            <option value="otro">Otro</option>
        </select>

<?php
$razas = [
    'perro' => ['Labrador', 'Bulldog', 'Pastor Alemán', 'Poodle', 'Otro'],
    'gato'  => ['Siames', 'Persa', 'Maine Coon', 'Otro'],
    'otro'  => ['Conejo', 'Hamster', 'Otro']
];
?>
<label>Raza</label>
<select name="raza" id="raza-select" required>
    <option value="">Seleccione raza</option>
    <!-- Opciones se llenarán con JS -->
</select>

<script>
const razas = <?php echo json_encode($razas); ?>;
const especieSelect = document.querySelector('select[name="especie"]');
const razaSelect = document.getElementById('raza-select');

especieSelect.addEventListener('change', () => {
    const especie = especieSelect.value;
    razaSelect.innerHTML = '<option value="">Seleccione raza</option>';
    if(razas[especie]){
        razas[especie].forEach(r => {
            const option = document.createElement('option');
            option.value = r;
            option.textContent = r;
            razaSelect.appendChild(option);
        });
    }
});
</script>


        <label>Sexo</label>
        <select name="sexo">
            <option value="M">Macho</option>
            <option value="F">Hembra</option>
            <option value="Desconocido" selected>Desconocido</option>
        </select>

        <label>Edad (meses)</label>
        <input type="number" name="edad_meses" min="0" value="0">

        <label>Tamaño</label>
        <select name="tamano">
            <option value="pequeño">Pequeño</option>
            <option value="mediano" selected>Mediano</option>
            <option value="grande">Grande</option>
        </select>

        <label>Foto</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit" name="subir_mascota">Subir Mascota</button>
    </form>
</div>
<?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if($seccion==="actividad"): ?>
<script>
const ctx = document.getElementById('donacionesChart').getContext('2d');
const data = {
    labels: <?php echo $labels_json; ?>,
    datasets: [{
        label: 'Total Donaciones (S/)',
        data: <?php echo $totales_json; ?>,
        backgroundColor: 'rgba(14,165,233,0.5)',
        borderColor: 'rgba(14,165,233,1)',
        borderWidth: 2,
        fill: true,
        tension: 0.3
    }]
};
const config = { type:'line', data:data, options:{ responsive:true, plugins:{legend:{display:true}}, scales:{y:{beginAtZero:true}} } };
new Chart(ctx, config);

document.getElementById('periodo-select').addEventListener('change', function(){
    window.location.href = '?seccion=actividad&periodo=' + this.value;
});
</script>
<?php endif; ?>
</body>
</html>