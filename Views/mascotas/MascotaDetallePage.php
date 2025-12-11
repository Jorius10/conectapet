<?php
// pages/MascotaDetallePage.php

require_once __DIR__ . '/../layouts/BaseTemplate.php';
require_once __DIR__ . '/../../config/db_connect.php';

class MascotaDetallePage extends BaseTemplate {

    private $mascota;
    private $fotos;
    private $foto_principal;

    // BASE PUBLIC — RUTA QUE SIEMPRE DEBE IR PRIMERO
    private $BASE = "/conectapet/public";

    public function __construct() {

        if (!isset($_GET['id'])) {
            die("Mascota no especificada 😿");
        }

        $id = intval($_GET['id']);
        $this->loadMascota($id);

        parent::__construct(htmlspecialchars($this->mascota['nombre']) . ' | ConectaPet');

        $this->styles[] = "
            body { background: url('img/patitas.jpg') center/cover no-repeat; font-family: Arial, sans-serif; }
            .detalle-wrapper {
                display: flex; gap: 40px; padding: 40px;
                max-width: 1200px; margin: auto;
                background: white; border-radius: 15px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            .galeria img { border-radius: 10px; }
            .galeria-principal img { width: 400px; height: auto; }
            .miniaturas { display: flex; gap: 10px; margin-top: 10px; }
            .miniaturas img {
                width: 70px; height: 70px; object-fit: cover;
                border-radius: 5px; cursor: pointer;
                border: 2px solid transparent; transition: 0.2s;
            }
            .miniaturas img:hover { border-color: #d62828; }
            .btn-volver {
                display: inline-block; margin-top: 10px;
                background: #d62828; color: white;
                padding: 10px 20px; border-radius: 8px;
                text-decoration: none;
            }
            .btn-volver:hover { background: #b71c1c; }
            .opciones-box {
    margin-top: 25px;
    padding: 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.12);
    display: flex;
    align-items: center;
    gap: 15px;
    width: fit-content;
}

.opciones-box label {
    font-weight: 700;
    color: #444;
}

.opciones-box select {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    background: #f8f8f8;
    cursor: pointer;
    transition: .2s;
}

.opciones-box select:hover {
    border-color: #888;
}

.opciones-box button {
    padding: 8px 15px;
    border: none;
    background: #093498ff;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: .2s;
}

.opciones-box button:hover {
    background: #141c46ff;
}

        ";

$this->scripts[] = "
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('continuar');
    if (btn) {
        btn.addEventListener('click', () => {
            const opcion = document.getElementById('opcion').value;
            const mascotaId = {$this->mascota['id']};

            let BASE = '/conectapet/views';

            if (opcion === 'adoptar') {
                window.location.href = BASE + '/adopciones/formulario_adopcion.php?id=' + mascotaId;
            } else if (opcion === 'donar') {
                window.location.href = BASE + '/donaciones/form_donacion_mascota.php?id=' + mascotaId;
            } else {
                alert('Selecciona una opción antes de continuar 🐾');
            }
        });
    }
});
</script>
";


    }

    private function loadMascota($id) {
        global $conn;

        // Datos de la mascota
        $sql = "SELECT * FROM mascotas WHERE id = $id";
        $result = $conn->query($sql);
        if ($result->num_rows == 0) {
            die("Mascota no encontrada 😿");
        }

        $this->mascota = $result->fetch_assoc();

        // -----------------------------
        // FOTOS ADICIONALES (miniaturas)
        // -----------------------------
        $this->fotos = [];

        $fotoQuery = $conn->query("SELECT foto_url FROM mascota_fotos WHERE mascota_id = $id");

        while ($f = $fotoQuery->fetch_assoc()) {

    // 1. Limpia todo lo que NO debe venir
    $url = $f['foto_url'];
    $url = ltrim($url, '/');

    // elimina cualquier basura guardada por error
    $url = str_replace([
        'conectapet/public/',
        'img/mascotas/',
        '/mascotas/',
        'mascotas/'
    ], '', $url);

    // 2. Ruta final correcta
    $url = $this->BASE . "/img/mascotas/" . $url;

    $this->fotos[] = $url;
}


        // -----------------------------
        // FOTO PRINCIPAL
        // -----------------------------
        if (empty($this->mascota['main_photo_url'])) {

            $this->foto_principal = "https://via.placeholder.com/400x300";

        } else {

            $main = ltrim($this->mascota['main_photo_url'], '/');
            $main = str_replace('conectapet/public/', '', $main);

            $this->foto_principal = $this->BASE . "/img/mascotas/" . $main;
        }

        $conn->close();
    }

    protected function content() {
        ?>
        <section class="detalle-wrapper">

            <div class="galeria">
                <div class="galeria-principal">
                    <img id="foto-principal"
                         src="<?= $this->foto_principal ?>"
                         alt="<?= htmlspecialchars($this->mascota['nombre']) ?>">
                </div>

                <div class="miniaturas">
                    <?php foreach ($this->fotos as $f): ?>
                        <img src="<?= $f ?>"
                             onclick="document.getElementById('foto-principal').src=this.src;">
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="detalle-info">
                <h1><?= htmlspecialchars($this->mascota['nombre']) ?></h1>
                <p><strong>Sexo:</strong> <?= $this->mascota['sexo'] == 'M' ? 'Macho' : 'Hembra' ?></p>
                <p><strong>Tamaño:</strong> <?= ucfirst($this->mascota['tamano']) ?></p>
                <p><strong>Especie:</strong> <?= ucfirst($this->mascota['especie']) ?></p>
                <p><strong>Raza:</strong> <?= ucfirst($this->mascota['raza']) ?></p>
                <p><strong>Edad:</strong> <?= $this->mascota['edad_meses'] ?> meses</p>
                <p><strong>Estado:</strong> <?= ucfirst($this->mascota['estado']) ?></p>
                <p><?= nl2br(htmlspecialchars($this->mascota['descripcion'])) ?></p>

                <div class="opciones-box">
    <label for="opcion"><strong>Opciones:</strong></label>
    <select id="opcion" required>
        <option value="">Elegir</option>
        <option value="donar">Donar para su cuidado</option>
        <option value="adoptar">Adoptar</option>
    </select>
    <button id="continuar">Continuar</button>
</div>
                <a href="mascotas.php" class="btn-volver">⬅ Volver a mascotas</a>
            </div>

        </section>

        <?php
    }
}
