<?php
// pages/ContactoPage.php

require_once __DIR__ . '/../layouts/BaseTemplate.php';
require_once __DIR__ . '/../../config/db_connect.php';

class ContactoPage extends BaseTemplate {
    private $contactos = [];

    public function __construct() {
        parent::__construct('Contacto | ConectaPet');

        // Estilos de la página
        $this->styles[] = "
            .contact-hero { position: relative; background: url('https://petandvetveterinarios.es/wp-content/uploads/2015/10/Collage-fotos.png') center/cover no-repeat; padding: 80px 20px; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; overflow: hidden; }
            .contact-hero::before { content: ''; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 1; }
            .contact-hero-inner { position: relative; z-index: 2; max-width: 900px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 20px; }
            .contact-text h1 { font-size: 2.8rem; color: #fff; margin-bottom: 15px; font-weight: 700; }
            .contact-text .lead { color: #fff; font-size: 1.1rem; margin-bottom: 20px; line-height: 1.6; max-width: 750px; }
            .contact-ctas { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 10px; }
            .btn-primary { background: #366fa0; color: #fff; padding: 12px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; transition: background 0.3s ease; }
            .btn-primary:hover { background: #2a517b; }
            .btn-outline { border: 2px solid #fff; color: #fff; padding: 10px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
            .btn-outline:hover { background: #366fa0; }
            .contact-list { background: #fff; padding: 60px 20px; text-align: center; }
            .contact-list h2 { font-size: 2.2rem; font-weight: 800; color: #1e3d59; margin-bottom: 30px; text-transform: uppercase; }
            .contact-cards { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
            .contact-card { background: #f1f5f9; border-radius: 12px; padding: 20px; width: 300px; text-align: left; box-shadow: 0 6px 14px rgba(0,0,0,0.07); transition: transform 0.2s ease, box-shadow 0.2s ease; }
            .contact-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.12); }
            .contact-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; margin-bottom: 12px; }
            .contact-card h3 { color: #1e3d59; margin-bottom: 10px; }
            .contact-map { padding: 60px 20px; background: #f8fafc; text-align: center; }
            .contact-map h2 { font-size: 2.2rem; font-weight: 800; color: #1e3d59; margin-bottom: 30px; }
            .map-container iframe { border-radius: 12px; box-shadow: 0 6px 14px rgba(0,0,0,0.08); width: 100%; max-width: 900px; height: 450px; }
        ";

        $this->loadContactos();
    }

    private function loadContactos() {
        global $conn;

        $query = "SELECT * FROM contactos";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $this->contactos[] = $row;
            }
        }
    }

    protected function content() {
        ?>
        <!-- HERO -->
        <section class="contact-hero">
            <div class="contact-hero-inner">
                <div class="contact-text">
                    <h1>Contacta con nuestros aliados 🐾</h1>
                    <p class="lead">Encuentra veterinarias, refugios y encargados que colaboran con ConectaPet. ¡Unidos ayudamos mejor!</p>
                    <div class="contact-ctas">
                        <a href="#centros" class="btn-outline">Ver aliados</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACTOS -->
        <section class="contact-list" id="centros">
            <h2>Nuestros Aliados</h2>
            <div class="contact-cards">
                <?php if (!empty($this->contactos)): ?>

<?php foreach ($this->contactos as $contacto): ?>

<?php
    // RUTA PÚBLICA (para el src del <img>)
    $basePath = '/conectapet/public/img/contactos/';

    // RUTA FÍSICA REAL DEL SERVIDOR
    $serverPath = $_SERVER['DOCUMENT_ROOT'] . '/conectapet/public/img/contactos/';

    // Imagen por defecto
    $imagen = $basePath . 'default.jpg';

    if (!empty($contacto['imagen'])) {
        // Asegurar que NO se repita la ruta
        $nombreArchivo = basename($contacto['imagen']);

        $rutaCompleta = $serverPath . $nombreArchivo;

        if (file_exists($rutaCompleta)) {
            $imagen = $basePath . $nombreArchivo;
        }
    }
?>
<div class="contact-card">
    <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($contacto['nombre']) ?>">
    <h3>🐾 <?= htmlspecialchars($contacto['nombre']) ?> (<?= htmlspecialchars($contacto['tipo']) ?>)</h3>
    <p><strong>Teléfono:</strong> <?= htmlspecialchars($contacto['telefono']) ?></p>
    <p><strong>Correo:</strong> <?= htmlspecialchars($contacto['correo']) ?></p>
    <p><strong>Dirección:</strong> <?= htmlspecialchars($contacto['direccion']) ?></p>
    <p><strong>Redes:</strong>
        <a href="<?= htmlspecialchars($contacto['redes']) ?>" target="_blank">
            <?= htmlspecialchars($contacto['redes']) ?>
        </a>
    </p>
</div>

<?php endforeach; ?>



                <?php else: ?>
                    <p>No hay aliados registrados aún 🐶</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- MAPA -->
        <section class="contact-map" id="mapa-centros">
            <h2>Ubicación de Centros Aliados</h2>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15831.971087679965!2d-79.48097716139418!3d-7.241659947559761!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x904d36a0e28cfa59%3A0x338dd138e9ed012c!2sGuadalupe%2013841!5e0!3m2!1ses!2spe!4v1762108206190!5m2!1ses!2spe"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>
        <?php
    }
}
?>
