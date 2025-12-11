<?php
require_once __DIR__ . '/../layouts/BaseTemplate.php';
require_once __DIR__ . '/../../config/db_connect.php';

class NoticiaDetallePage extends BaseTemplate {
    private $noticia;

    public function __construct($id) {
        parent::__construct("Noticia | ConectaPet");

        if (!is_numeric($id)) die("ID inválido.");

        $stmt = $GLOBALS['conn']->prepare("SELECT * FROM noticias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $this->noticia = $result->fetch_assoc();

        if (!$this->noticia) die("La noticia no existe.");
    }

    protected function content() {
        // Función para normalizar ruta de imagen
        function rutaImagenWeb($rutaDB) {
            if (empty($rutaDB)) {
                return "/conectapet/public/img/default.jpg";
            }
            if (str_starts_with($rutaDB, '/') || str_starts_with($rutaDB, '/conectapet')) {
                return $rutaDB;
            }
            if (str_starts_with($rutaDB, 'public/')) {
                return "/conectapet/" . $rutaDB;
            }
            return "/conectapet/public/" . $rutaDB;
        }

        $imagen = rutaImagenWeb($this->noticia['imagen']);
        ?>
        <style> 
        /* ===================== CONTENIDO ===================== */ 
        .contenedor { max-width: 1100px; margin: 40px auto; padding: 0 25px; } 
        .detalle h1 { color: #114b4f; font-size: 2.4rem; text-align: center; margin-bottom: 10px; } 
        .fecha { text-align: center; color: #666; font-size: 1rem; margin-bottom: 25px; } 
        .noticia-flex { 
            display: flex; 
            gap: 30px; 
            align-items: flex-start; 
            flex-wrap: wrap; 
            background: white; 
            padding: 25px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); } 
        .bloque-imagen img { width: 360px; height: auto; border-radius: 10px; object-fit: cover; box-shadow: 0 3px 10px rgba(0,0,0,0.15); } 
        .bloque-info { flex: 1; min-width: 280px; } 
        .contenido { font-size: 1.15rem; line-height: 1.65; color: #333; margin-bottom: 25px; white-space: pre-line; } 
        .btn-volver { 
            padding: 10px 18px; 
            background: #114b4f; 
            color: white;
            text-decoration: none; 
            border-radius: 6px; 
            transition: .2s; 
            font-weight: bold; margin-right: 10px; display: inline-block; } 
        .btn-volver:hover { background: #0a2d5f; } 
        @media(max-width: 850px) { 
            .bloque-imagen img { width: 100%; } 
        } 
        </style>

        <main class="contenedor">
            <article class="detalle">
                <h1><?= htmlspecialchars($this->noticia['titulo']) ?></h1>
                <p class="fecha">
                    Publicado el <strong><?= date("d/m/Y", strtotime($this->noticia['fecha_publicacion'])) ?></strong>
                </p>

                <div class="noticia-flex">
                    <div class="bloque-imagen">
                        <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($this->noticia['titulo']) ?>">
                    </div>
                    <div class="bloque-info">
                        <div class="contenido">
                            <?= nl2br(htmlspecialchars($this->noticia['contenido'])) ?>
                        </div>
                        <a href="noticias.php" class="btn-volver">← Ir a sección noticias</a>
                        <a href="/conectapet/public/index.php" class="btn-volver">← Volver al inicio</a>
                    </div>
                </div>
            </article>
        </main>
        <?php
    }
}
