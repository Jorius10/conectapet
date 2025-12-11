<?php
// pages/IndexPage.php

require_once __DIR__ . '/../layouts/BaseTemplate.php';
require_once __DIR__ . '/../../config/db_connect.php';

class IndexPage extends BaseTemplate {
    private $destacadas;
    private $campanias;
    private $actividades;

    public function __construct() {
        parent::__construct('ConectaPet - Inicio');

        // Estilos específicos
        $this->styles[] = "
            .seccion-noticias {
                padding: 30px 20px;
                margin: 40px 0;
                border-radius: 12px;
                background: #ffffffff;
            }
            .seccion-noticias.destacadas { background: #fff3cd; }
            .seccion-noticias.campanias { background: #d1ecf1; }
            .seccion-noticias.actividades { background: #e2e3e5; }
            .seccion-noticias h2 { margin-bottom: 20px; }
            .noticias-grid { display: flex; flex-wrap: wrap; gap: 20px; }
            .noticia { background: white; border-radius: 10px; overflow: hidden; width: 300px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); padding-bottom: 15px; }
            .noticia img { width: 100%; height: 180px; object-fit: cover; }
            .noticia h3 { margin: 10px 15px 5px; }
            .noticia p { margin: 0 15px 10px; }
        ";

        $this->loadNoticias();
    }

    private function loadNoticias() {
        // Destacadas (2)
        $this->destacadas = mysqli_query($GLOBALS['conn'], "
            SELECT * FROM noticias
            WHERE categoria = 'destacada'
            ORDER BY fecha_publicacion DESC
            LIMIT 2
        ");

        // Campañas (3)
        $this->campanias = mysqli_query($GLOBALS['conn'], "
            SELECT * FROM noticias
            WHERE categoria = 'campaña'
            ORDER BY fecha_publicacion DESC
            LIMIT 3
        ");

        // Actividades (3)
        $this->actividades = mysqli_query($GLOBALS['conn'], "
            SELECT * FROM noticias
            WHERE categoria = 'actividad'
            ORDER BY fecha_publicacion DESC
            LIMIT 3
        ");
    }

    protected function content() {
        ?>
        <!-- ================== BANNER ================== -->
        <section class="hero">
            <div class="hero-content">
                <h1>Conectando corazones con patitas 🐾</h1>
                <p>Ayudamos a que mascotas encuentren un hogar lleno de amor.</p>
                <p>Da click aquí para adoptar o donar</p>
                <a href="mascotas.php" class="btn-hero">Adopta ahora</a>
                <a href="donaciones.php" class="btn-hero">Dona ahora</a>
            </div>
        </section>

        <!-- ================== SECCIÓN NOTICIAS ================== -->
        <section class="noticias">
            <!-- DESTACADAS -->
            <div class="seccion-noticias destacadas">
                <h2>Noticias Destacadas</h2>
                <div class="noticias-grid">
                    <?php
                    if(mysqli_num_rows($this->destacadas) > 0):
                        while($row = mysqli_fetch_assoc($this->destacadas)):
                            $imagen = !empty($row['imagen']) ? '/conectapet/public/' . $row['imagen'] : '/conectapet/public/img/default.jpg';
                    ?>
                        <article class="noticia">
                            <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($row['titulo']) ?>">
                            <h3><?= htmlspecialchars($row['titulo']) ?></h3>
                            <p><?= htmlspecialchars($row['resumen']) ?></p>
                        </article>
                    <?php
                        endwhile;
                    else:
                        echo "<p>No hay noticias destacadas por ahora 🐾</p>";
                    endif;
                    ?>
                </div>
            </div>

            <!-- CAMPAÑAS -->
            <div class="seccion-noticias campanias">
                <h2>Campañas Recientes</h2>
                <div class="noticias-grid">
                    <?php
                    if(mysqli_num_rows($this->campanias) > 0):
                        while($row = mysqli_fetch_assoc($this->campanias)):
                            $imagen = !empty($row['imagen']) ? '/conectapet/public/' . $row['imagen'] : '/conectapet/public/img/default.jpg';
                    ?>
                        <article class="noticia">
                            <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($row['titulo']) ?>">
                            <h3><?= htmlspecialchars($row['titulo']) ?></h3>
                            <p><?= htmlspecialchars($row['resumen']) ?></p>
                        </article>
                    <?php
                        endwhile;
                    else:
                        echo "<p>No hay campañas recientes 🐾</p>";
                    endif;
                    ?>
                </div>
            </div>

            <!-- ACTIVIDADES -->
            <div class="seccion-noticias actividades">
                <h2>Actividades Recientes</h2>
                <div class="noticias-grid">
                    <?php
                    if(mysqli_num_rows($this->actividades) > 0):
                        while($row = mysqli_fetch_assoc($this->actividades)):
                            $imagen = !empty($row['imagen']) ? '/conectapet/public/' . $row['imagen'] : '/conectapet/public/img/default.jpg';
                    ?>
                        <article class="noticia">
                            <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($row['titulo']) ?>">
                            <h3><?= htmlspecialchars($row['titulo']) ?></h3>
                            <p><?= htmlspecialchars($row['resumen']) ?></p>

                        </article>
                    <?php
                        endwhile;
                    else:
                        echo "<p>No hay actividades recientes 🐾</p>";
                    endif;
                    ?>
                </div>
            </div>

            <!-- BOTÓN GENERAL -->
<div style="text-align: center; margin: 30px 0;">
    <a href="/conectapet/views/noticias/noticias.php" class="btn-vermas">Ir a sección noticias</a>
</div>
        </section>
        <?php
    }
}
