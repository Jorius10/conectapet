<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: /conectapet/views/auth/login.php?redirect=formulario_adopcion.php?id=' . intval($_GET['id']));
exit;

}
include(__DIR__ . '/../../config/db_connect.php');


// Validar que venga el id de la mascota
if (!isset($_GET['id'])) {
  die("Mascota no especificada 😿");
}

$id = intval($_GET['id']);

// Obtener datos de la mascota
$sql = "SELECT * FROM mascotas WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
  die("Mascota no encontrada 😿");
}
$mascota = $result->fetch_assoc();
$conn->close();

$foto = $mascota['main_photo_url'];

if (!$foto) {
    // Foto por defecto
    $foto = "/conectapet/public/img/placeholder.png";
} else {
    // Si la foto no tiene http y no apunta ya a la carpeta pública
    if (strpos($foto, 'http') !== 0) {

        // Si ya viene con una carpeta dentro de /public/img/mascotas/ no lo tocamos
        if (strpos($foto, 'public/img/mascotas/') === false) {
            // Le agregamos la ruta pública correcta
            $foto = "/conectapet/public/img/mascotas/" . $foto;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Formulario de adopción - <?= htmlspecialchars($mascota['nombre']) ?></title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      background: url('img/fondo adoptar.jpg') center/cover no-repeat;
      font-family: Arial, sans-serif;
    }
    .form-wrapper {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
      color: #1e3d59;
      margin-bottom: 10px;
    }
    h3 {
      color: #444;
      margin-top: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    input, select, textarea {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1em;
    }
    button {
      background: #1e3d59;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 1.1em;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #14283d;
    }
    .mascota-info {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
      background: #f4f6f8;
      padding: 15px;
      border-radius: 10px;
    }
    .mascota-info img {
      width: 160px;
      height: 160px;
      object-fit: cover;
      border-radius: 10px;
    }
    .volver-btn {
      display: block;
      text-align: center;
      margin-top: 30px;
      padding: 10px 20px;
      background: #ccc;
      color: #000;
      text-decoration: none;
      border-radius: 8px;
    }
    .volver-btn:hover {
      background: #aaa;
    }
  </style>
</head>
<body>

  <div class="form-wrapper">

  <p style="margin-bottom: 20px; font-size: 1.1em; color:#333;">
    Gracias por tu interés en darle un hogar a <strong><?= htmlspecialchars($mascota['nombre']) ?></strong>.
    Este formulario nos permite conocer mejor tus condiciones, estilo de vida 
    y experiencia para asegurarnos de que la adopción será un éxito tanto para ti como para la mascota.
  </p>

  <div class="mascota-info">
    <img src="<?= $foto ?>" alt="<?= htmlspecialchars($mascota['nombre']) ?>">
    <div>
      <h2><?= htmlspecialchars($mascota['nombre']) ?></h2>
      <p><strong>Especie:</strong> <?= $mascota['especie'] ?></p>
      <p><strong>Sexo:</strong> <?= $mascota['sexo'] ?></p>
      <p><strong>Edad:</strong> <?= $mascota['edad_meses'] ?> meses</p>
      <p><strong>Tamaño:</strong> <?= ucfirst($mascota['tamano']) ?></p>
    </div>
  </div>

  <form action="/conectapet/controllers/procesar_adopcion.php" method="POST">

    <input type="hidden" name="mascota_id" value="<?= $mascota['id'] ?>">

    <h3>1. Datos Personales</h3>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
      <input type="text" name="nombre" placeholder="Nombres" required>
      <input type="text" name="apellidos" placeholder="Apellidos" required>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
      <input type="text" name="dni" placeholder="Documento de identidad (DNI)" required>
      <input type="date" name="fecha_nacimiento" required>
    </div>

    <h3>2. Información de Contacto</h3>

    <input type="email" name="correo" placeholder="Correo electrónico" required>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
      <input type="tel" name="telefono" placeholder="Número de teléfono" required>
      <input type="tel" name="telefono_alt" placeholder="Teléfono alternativo (opcional)">
    </div>

    <h3>3. Domicilio</h3>

    <input type="text" name="direccion" placeholder="Dirección (calle y número)" required>
    
    <input type="text" name="departamento" placeholder="Departamento/Región" required>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
      <input type="text" name="ciudad" placeholder="Provincia" required>
      <input type="text" name="distrito" placeholder="Distrito" required>
    </div>

    <select name="tipo_vivienda" required>
      <option value="">Tipo de vivienda</option>
      <option value="casa">Casa</option>
      <option value="departamento">Departamento</option>
      <option value="quinta">Quinta</option>
      <option value="otros">Otros</option>
    </select>

    <select name="vivienda_propia" required>
      <option value="">La vivienda es...</option>
      <option value="propia">Propia</option>
      <option value="alquilada">Alquilada</option>
      <option value="familiar">Familiar</option>
    </select>

    <h3>4. Sobre tu Hogar</h3>

    <select name="tiene_mascotas" required>
      <option value="">¿Tienes otras mascotas actualmente?</option>
      <option value="si">Sí</option>
      <option value="no">No</option>
    </select>

    <textarea name="experiencia" rows="3" placeholder="¿Tienes experiencia cuidando mascotas? Cuéntanos un poco." required></textarea>

    <textarea name="motivo" rows="4" placeholder="¿Por qué deseas adoptar a esta mascota?" required></textarea>

    <textarea name="tiempo_disponible" rows="3" placeholder="¿Cuánto tiempo al día podrás dedicarle?" required></textarea>

    <textarea name="responsables" rows="3" placeholder="¿Quién más en el hogar apoyará con su cuidado?" required></textarea>

    <h3>5. Confirmación</h3>

    <label style="display:flex; align-items:center; gap:10px;">
      <input type="checkbox" required>
      Me comprometo a brindarle cuidados veterinarios, alimentación adecuada, tiempo y amor.
    </label>

    <label style="display:flex; align-items:center; gap:10px;">
      <input type="checkbox" required>
      Declaro que toda la información proporcionada es verdadera.
    </label>

    <button type="submit">Enviar solicitud</button>
  </form>

    <a href="mascotas.php" class="volver-btn">⬅ Volver a Mascotas</a>
  </div>

</body>
</html>
