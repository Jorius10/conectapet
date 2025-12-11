<?php
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'alimentos';

$titulos = [
  'alimentos' => ['Donar Alimentos 🦴', 'Tu apoyo asegura que nuestros peludos tengan siempre un plato lleno.'],
  'medicinas' => ['Donar Medicinas 💊', 'Ayuda a cubrir tratamientos y vacunas vitales.'],
  'refugios'  => ['Apoyar Refugios 🏠', 'Tu ayuda mejora los espacios donde viven y se recuperan.']
];

$etiquetas_montos = [
  'alimentos' => ['Donación Croquetas', 'Donación latitas de comida', 'Donacion bolsita grande', 'Otro aporte'],
  'medicinas' => ['Desparasitante', 'Vacunas básicas', 'Tratamiento completo', 'Otro aporte'],
  'refugios'  => ['Mantas y camas', 'Materiales de limpieza', 'Mejoras del refugio', 'Otro aporte']
];

$titulo = $titulos[$tipo][0] ?? 'Donar a ConectaPet ❤️';
$descripcion = $titulos[$tipo][1] ?? 'Tu apoyo será usado donde más se necesite.';
$etiquetas = $etiquetas_montos[$tipo] ?? ['Aporte 1', 'Aporte 2', 'Aporte 3', 'Otro'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?php echo $titulo; ?> | ConectaPet</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body { 
      font-family: 'Poppins', sans-serif; 
      background: url('img/fondoDonarAlimentos.jpg') center/cover no-repeat;
      margin: 0; 
    }

    .donar-form {
      max-width: 650px;
      margin: 50px auto;
      background: #fff;
      border-radius: 15px;
      padding: 30px 40px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    h1 { text-align: center; color: #1e3d59; }
    p { text-align: center; margin-bottom: 30px; color: #555; }
    label { font-weight: bold; color: #333; display: block; margin-bottom: 5px; }
    input, select, textarea {
      width: 100%; padding: 10px; margin-bottom: 20px;
      border-radius: 8px; border: 1px solid #ccc; font-size: 16px;
    }

    .monto-opciones {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
      margin-bottom: 20px;
      text-align: center;
    }
    .monto-opcion {
      background: #f1f5f9;
      border-radius: 10px;
      padding: 10px;
      transition: 0.3s;
      border: 2px solid transparent;
    }
    .monto-opcion:hover { border-color: #366fa0; background: #e6f0fa; }
    .monto-opcion input[type="radio"] { display: none; }
    .monto-opcion label { display: block; cursor: pointer; color: #333; font-weight: 600; }
    .monto-opcion span { display: block; font-size: 14px; color: #666; margin-bottom: 6px; }
    .monto-opcion input[type="radio"]:checked + label { color: #366fa0; }

    #monto_otro { display:none; margin-bottom:20px; }

    .btn-enviar {
      background: #366fa0; color: #fff; border: none; padding: 12px 20px;
      border-radius: 8px; font-size: 18px; cursor: pointer; width: 100%; transition: 0.3s;
    }
    .btn-enviar:hover { background: #2a517b; }
    .volver { text-align: center; display: block; margin-top: 20px; color: #1e3d59; text-decoration: none; }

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
    <h1><?php echo $titulo; ?></h1>
    <p><?php echo $descripcion; ?></p>

    <form action="/conectapet/controllers/procesar_donacion.php" method="POST">
      <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
      <input type="hidden" name="mascota_id" value="">

      <label>Tu nombre</label>
      <input type="text" name="nombre" required>

      <label>Correo electrónico</label>
      <input type="email" name="correo" required>

      <label>Monto</label>
      <div class="monto-opciones">
        <?php for ($i=0; $i<4; $i++): ?>
          <div class="monto-opcion">
            <span><?php echo $etiquetas[$i]; ?></span>
            <input type="radio" id="m<?php echo $i+1; ?>" name="monto" value="<?php echo $i<3 ? [10,25,50][$i] : 'otro'; ?>" <?php echo $i==0?'required':''; ?>>
            <label for="m<?php echo $i+1; ?>"><?php echo $i<3 ? 'S/'.[10,25,50][$i] : 'Otro'; ?></label>
          </div>
        <?php endfor; ?>
      </div>

      <input type="number" step="0.1" name="monto_otro" id="monto_otro" placeholder="Ingresa otro monto (S/)">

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

    <a href="donaciones.php" class="volver">← Volver a Donaciones</a>
  </div>

  <script>
    // Mostrar "Otro monto" solo si se selecciona "Otro"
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

    // Mostrar info de pago centrada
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
