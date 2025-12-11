<?php
include(__DIR__ . '/../../config/db_connect.php');

$mascota_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mascota = null;

if ($mascota_id > 0) {
    $res = $conn->query("SELECT * FROM mascotas WHERE id = $mascota_id");
    $mascota = $res->fetch_assoc();
}

if (!$mascota) { die("⚠️ Mascota no encontrada."); }

$foto = $mascota['main_photo_url'];

if (!$foto) {
    $foto = "../../public/img/default.jpg";
} else {
    if (strpos($foto, 'http') === 0) {
        // es url completa
    } else {
        $foto = "../../public/img/mascotas/" . $foto;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Donar a <?php echo htmlspecialchars($mascota['nombre']); ?> | ConectaPet</title>
  <link rel="stylesheet" href="../../public/styles.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('../../public/img/fondoDonar.jpg') center/cover no-repeat;
      margin: 0;
      padding: 0;
    }

    .donar-form {
      max-width: 650px;
      margin: 50px auto;
      background: #fff;
      border-radius: 15px;
      padding: 30px 40px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      color: #1e3d59;
    }

    .mascota-info {
      text-align: center;
      margin-bottom: 25px;
    }

    .mascota-info img {
      width: 160px;
      height: 160px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 10px;
    }

    label {
      font-weight: bold;
      color: #333;
      display: block;
      margin-bottom: 5px;
    }

    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .monto-opciones {
      display: flex;
      justify-content: space-around;
      margin-bottom: 20px;
    }

    .monto-opciones label {
      cursor: pointer;
      background: #e6f2ff;
      padding: 10px 20px;
      border-radius: 10px;
      border: 2px solid transparent;
      transition: 0.2s;
    }

    .monto-opciones input:checked + label {
      background: #366fa0;
      color: #fff;
      border-color: #366fa0;
    }

    .btn-enviar {
      background: #366fa0;
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 18px;
      cursor: pointer;
      width: 100%;
      transition: 0.3s;
    }

    .btn-enviar:hover {
      background: #2a517b;
    }

    .volver {
      text-align: center;
      display: block;
      margin-top: 20px;
      color: #1e3d59;
      text-decoration: none;
    }

    #info-pago img {
      display: block;
      margin: 10px auto;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      max-width: 70%;
    }
  </style>
</head>
<body>

  <div class="donar-form">
    <h1>Donar a <?php echo htmlspecialchars($mascota['nombre']); ?> 💙</h1>

    <div class="mascota-info">
      <img src="<?php echo htmlspecialchars($foto); ?>" 
           alt="<?php echo htmlspecialchars($mascota['nombre']); ?>">
      <p>Tu donación ayudará a mejorar la vida de <?php echo htmlspecialchars($mascota['nombre']); ?> 🐾</p>
    </div>

    <form action="/conectapet/controllers/procesar_donacion.php" method="POST">
      <input type="hidden" name="mascota_id" value="<?php echo $mascota['id']; ?>">
      <input type="hidden" name="tipo" value="mascota">

      <label>Tu nombre</label>
      <input type="text" name="nombre" required>

      <label>Correo electrónico</label>
      <input type="email" name="correo" required>

      <label>Monto</label>
      <div class="monto-opciones" id="monto-opciones">
        <input type="radio" id="m1" name="monto" value="10" required>
        <label for="m1">S/10</label>

        <input type="radio" id="m2" name="monto" value="25">
        <label for="m2">S/25</label>

        <input type="radio" id="m3" name="monto" value="50">
        <label for="m3">S/50</label>

        <input type="radio" id="otro" name="monto" value="otro">
        <label for="otro">Otro</label>
      </div>

      <input type="number" step="0.1" name="monto_otro" id="monto_otro"
             placeholder="Ingresa otro monto (S/)" style="display:none;">

      <label>Método de pago</label>
      <select name="metodo_pago" required>
        <option value="">Elige un método de pago</option>
        <option value="Yape">Yape</option>
        <option value="Plin">Plin</option>
        <option value="Transferencia">Transferencia</option>
      </select>

      <div id="info-pago" style="display:none; margin-top:10px; padding:15px; background:#f4f6f8; border-radius:10px;"></div>

      <label>Comentario (opcional)</label>
      <textarea name="comentario" rows="3" placeholder="Escribe un mensaje o dedicatoria..."></textarea>

      <button type="submit" class="btn-enviar">Donar ahora</button>
</form>


    <a href="../mascotas/mascotas.php" class="volver">← Volver a Mascotas</a>
  </div>

  <script>
    // Mostrar campo "otro monto"
    const montoRadios = document.querySelectorAll('input[name="monto"]');
    const montoOtroInput = document.getElementById('monto_otro');

    function actualizarCampoOtro() {
      const seleccionado = document.querySelector('input[name="monto"]:checked');
      if (seleccionado && seleccionado.value === 'otro') {
        montoOtroInput.style.display = 'block';
        montoOtroInput.required = true;
        montoOtroInput.focus();
      } else {
        montoOtroInput.style.display = 'none';
        montoOtroInput.required = false;
        montoOtroInput.value = '';
      }
    }

    montoRadios.forEach(r => r.addEventListener('change', actualizarCampoOtro));
    document.addEventListener('DOMContentLoaded', actualizarCampoOtro);

    // Mostrar info de pago
    const metodoSelect = document.querySelector('select[name="metodo_pago"]');
    const infoPagoDiv = document.getElementById('info-pago');

    function mostrarInfoPago(metodo) {
      let contenido = "";

      if (metodo === "Yape") {
        contenido = `
          <h3>Pago por Yape</h3>
          <p>Escanea este código QR para realizar la donación:</p>
          <img src="../../public/img/qr_yape.jpg" alt="QR Yape">
          <p style="text-align:center;"><strong>Número:</strong> 999 999 999</p>
        `;
      } else if (metodo === "Plin") {
        contenido = `
          <h3>Pago por Plin</h3>
          <p>Escanea este QR:</p>
          <img src="../../public/img/qr_plin.png" alt="QR Plin">
          <p style="text-align:center;"><strong>Número:</strong> 999 888 777</p>
        `;
      } else if (metodo === "Transferencia") {
        contenido = `
          <h3>Transferencia Bancaria</h3>
          <p><strong>Banco:</strong> BCP</p>
          <p><strong>N° Cuenta:</strong> 123-45678901-0-12</p>
          <p><strong>CCI:</strong> 00212345678901234567</p>
          <p><strong>Titular:</strong> ConectaPet Asociación</p>
        `;
      }

      infoPagoDiv.innerHTML = contenido;
      infoPagoDiv.style.display = contenido ? "block" : "none";
    }

    metodoSelect.addEventListener('change', function () {
      mostrarInfoPago(this.value);
    });

    document.addEventListener('DOMContentLoaded', () => {
      if (metodoSelect.value) mostrarInfoPago(metodoSelect.value);
    });
  </script>
</body>
</html>
