<?php
// pages/NoticiasPage.php

require_once __DIR__ . '/../layouts/BaseTemplate.php';
require_once __DIR__ . '/../../config/db_connect.php';
require_once __DIR__ . '/../../models/Noticia.php'; // Modelo Noticia
require_once __DIR__ . '/../../factories/NoticiaFactory.php'; // Factory Noticia

class NoticiasPage extends BaseTemplate {
    private $destacadas = [];
    private $campanas = [];
    private $actividades = [];

    public function __construct() {
        parent::__construct('Noticias | ConectaPet');

        // Agregar estilos específicos para esta página
        $this->styles[] = "
            body { font-family: Arial, sans-serif; background: #f5f7f8; color: #222; margin: 0; }
            .news-hero { position: relative; background: url('https://thumbs.dreamstime.com/b/fila-de-perros-diferente-tama%C3%B1o-y-raza-sobre-gradiente-azul-amarillo-medio-social-horizontal-o-banner-web-con-espacio-copia-para-275050442.jpg') center/cover no-repeat; padding: 80px 20px; color: white; text-align: center; }
            .news-hero::before { content: ''; position: absolute; inset: 0; background: rgba(0,0,0,.42); }
            .news-hero-inner { position: relative; z-index: 1; }
            .news-hero h1 { margin: 0 0 10px; font-size: 2.6rem; }
            .section-wrap { max-width: 1150px; margin: 40px auto; padding: 0 18px; }
            .section-title { color: #114b4f; font-size: 1.6rem; font-weight: 800; margin-bottom: 16px; }
            .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px,1fr)); gap: 20px; }
            .card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,.08); transition: .2s; display: flex; flex-direction: column; }
            .card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,.12); }
            .card img { width: 100%; height: 170px; object-fit: cover; }
            .card-body { padding: 14px; display: flex; flex-direction: column; }
            .card h3 { margin: 0 0 8px; }
            .card small { color: #6b7280; margin-bottom: 8px; display: block; }
            .card p { flex: 1; color: #444; }
            .card a { background: #114b4f; color: white; padding: 8px 12px; border-radius: 8px; text-decoration: none; font-weight: 700; }
            .card a:hover { background: #0a2d5f; }
            .chip { display: inline-block; background: #ffe9b3; color: #8a5b00; padding: 6px 10px; border-radius: 20px; margin-bottom: 8px; font-weight: 700; font-size: .8rem; }
            .empty { text-align: center; color: #666; padding: 20px 0; }
            @media(max-width:600px) { .news-hero { padding: 60px 12px; } .news-hero h1 { font-size: 1.8rem; } }
        ";

        // Cargar datos de noticias
        $this->loadNoticias();
    }

    private function loadNoticias() {
        global $conn;

        // Destacadas
        $sql_dest = "SELECT * FROM noticias WHERE categoria = 'destacada' ORDER BY fecha_publicacion DESC";
        $res_dest = mysqli_query($conn, $sql_dest);
        if ($res_dest && mysqli_num_rows($res_dest) > 0) {
            while ($row = mysqli_fetch_assoc($res_dest)) {
                $this->destacadas[] = NoticiaFactory::crearDesdeArray($row);
            }
        }

        // Campañas
        $sql_camp = "SELECT * FROM noticias WHERE categoria = 'campaña' ORDER BY fecha_publicacion DESC";
        $res_camp = mysqli_query($conn, $sql_camp);
        if ($res_camp && mysqli_num_rows($res_camp) > 0) {
            while ($row = mysqli_fetch_assoc($res_camp)) {
                $this->campanas[] = $row;
            }
        }

        // Actividades
        $sql_act = "SELECT * FROM noticias WHERE categoria = 'actividad' ORDER BY fecha_publicacion DESC";
        $res_act = mysqli_query($conn, $sql_act);
        if ($res_act && mysqli_num_rows($res_act) > 0) {
            while ($row = mysqli_fetch_assoc($res_act)) {
                $this->actividades[] = $row;
            }
        }
    }

protected function content() {
    // Función para normalizar ruta de imagen
    function rutaImagenWeb($rutaDB) {
        if (empty($rutaDB)) {
            return "https://via.placeholder.com/300x160?text=Sin+Imagen";
        }
        if (str_starts_with($rutaDB, '/') || str_starts_with($rutaDB, '/conectapet')) {
            return $rutaDB;
        }
        if (str_starts_with($rutaDB, 'public/')) {
            return "/conectapet/" . $rutaDB;
        }
        return "/conectapet/public/" . $rutaDB;
    }
    ?>

    <section class="news-hero">
        <div class="news-hero-inner">
            <h1>Noticias y Actualidad 🐶</h1>
            <p>Entérate de nuestras últimas actividades, rescates y eventos.</p>
        </div>
    </section>

    <!-- ========================= DESTACADAS ========================= -->
    <div class="section-wrap">
        <h2 class="section-title">Noticias Destacadas</h2>
        <?php if (!empty($this->destacadas)): ?>
            <div class="cards-grid">
                <?php foreach ($this->destacadas as $noticia): 
                    $imagen = rutaImagenWeb($noticia->obtenerImagen());
                ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($noticia->titulo) ?>">
                    <div class="card-body">
                        <span class="chip">DESTACADA</span>
                        <h3><?= htmlspecialchars($noticia->titulo) ?></h3>
                        <small>📅 <?= htmlspecialchars($noticia->fecha_publicacion) ?></small>
                        <p><?= htmlspecialchars($noticia->resumen) ?></p>
                        <a href="noticia_detalle.php?id=<?= $noticia->id ?>">Ver más</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">No hay noticias destacadas por ahora.</div>
        <?php endif; ?>
    </div>

    <!-- ========================= CAMPAÑAS ========================= -->
    <div class="section-wrap">
        <h2 class="section-title">Campañas</h2>
        <?php if (!empty($this->campanas)): ?>
            <div class="cards-grid">
                <?php foreach ($this->campanas as $row): 
                    $imagen = rutaImagenWeb($row['imagen']);
                ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($row['titulo']) ?>">
                    <div class="card-body">
                        <h3><?= htmlspecialchars($row['titulo']) ?></h3>
                        <small>📅 <?= htmlspecialchars($row['fecha_publicacion']) ?></small>
                        <p><?= htmlspecialchars($row['resumen']) ?></p>
                        <a href="noticia_detalle.php?id=<?= $row['id'] ?>">Ver más</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">No hay campañas publicadas aún.</div>
        <?php endif; ?>
    </div>

    <!-- ========================= ACTIVIDADES ========================= -->
    <div class="section-wrap">
        <h2 class="section-title">Actividades</h2>
        <?php if (!empty($this->actividades)): ?>
            <div class="cards-grid">
                <?php foreach ($this->actividades as $row): 
                    $imagen = rutaImagenWeb($row['imagen']);
                ?>
                <article class="card">
                    <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($row['titulo']) ?>">
                    <div class="card-body">
                        <h3><?= htmlspecialchars($row['titulo']) ?></h3>
                        <small>📅 <?= htmlspecialchars($row['fecha_publicacion']) ?></small>
                        <p><?= htmlspecialchars($row['resumen']) ?></p>
                        <a href="noticia_detalle.php?id=<?= $row['id'] ?>">Ver más</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">No hay actividades registradas.</div>
        <?php endif; ?>
</div>


        <!-- FOOTER PERSONALIZADO -->
        <footer style="background:#114b4f;color:white;padding:28px 0;margin-top:40px;">
            <div style="max-width:1150px;margin:0 auto;padding:0 18px;display:flex;gap:20px;flex-wrap:wrap;">
                <div style="flex:1;">
                    <strong>ConectaPet</strong>
                    <p style="color:#e6f0f3;">Conectando corazones con patitas.</p>
                </div>
                <div>
                    <h4>Enlaces</h4>
                    <ul style="list-style:none;margin:0;padding:0;color:#e6f0f3;">
                        <li><a href="index.php" style="color:#e6f0f3;">Inicio</a></li>
                        <li><a href="mascotas.php" style="color:#e6f0f3;">Adopta</a></li>
                        <li><a href="noticias.php" style="color:#e6f0f3;">Noticias</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Contacto</h4>
                    <p style="color:#e6f0f3;">info@conectapet.com<br>+51 999 888 777</p>
                </div>
            </div>
        </footer>
        <?php
    }
}