<?php
// layouts/BaseTemplate.php

abstract class BaseTemplate {
    protected $title;
    protected $styles = []; // Array para estilos adicionales por página
    protected $scripts = []; // Array para scripts adicionales por página

    public function __construct($title = 'ConectaPet') {
        $this->title = $title;
        session_start(); // Iniciar sesión aquí para todas las páginas
    }

    // Método principal que renderiza toda la página
    public function render() {
        $this->header();
        $this->menuSecciones();
        $this->content(); // Método abstracto que cada página sobrescribe
        $this->footer();
    }

    // Header común
    protected function header() {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo htmlspecialchars($this->title); ?></title>
            <link rel="stylesheet" href="/conectapet/public/styles.css">
            <style>
                /* Estilos comunes (header, menú, footer, etc.) */
                /* ========= MENÚ DE SECCIONES ========= */
                .menu-secciones {
                    background-color: #114b4f;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 10px;
                    padding: 8px 0;
                    flex-wrap: wrap;
                }
                .menu-item {
                    background-color: #114b4f;
                    color: white;
                    font-weight: 600;
                    padding: 10px 18px;
                    border-radius: 3px;
                    text-decoration: none;
                    transition: 0.3s;
                    font-size: 0.95rem;
                }
                .menu-item:hover {
                    background-color: #e6a90f;
                    color: #0a2d5f;
                    transform: translateY(-2px);
                }
                header nav ul {
                    list-style: none;
                    display: flex;
                    gap: 15px;
                }
                header nav a {
                    text-decoration: none;
                    font-weight: 600;
                    color: #ffffff;
                }
                /* ========= AVATAR ========= */
                .user-menu { position: relative; }
                .user-box {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    padding: 6px 12px;
                    background: #a8dadc;
                    border-radius: 20px;
                    color: #1d3557;
                    cursor: pointer;
                    transition: .2s;
                }
                .user-box:hover { background: #89c2c4; }
                .avatar {
                    width: 34px;
                    height: 34px;
                    border-radius: 50%;
                    object-fit: cover;
                    border: 2px solid white;
                }
                .dropdown {
                    display: none;
                    position: absolute;
                    right: 0;
                    top: 48px;
                    background: white;
                    border-radius: 10px;
                    min-width: 160px;
                    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
                    padding: 5px 0;
                    z-index: 50;
                }
                .dropdown a {
                    display: block;
                    padding: 10px;
                    color: #114b4f;
                    font-weight: 500;
                    text-decoration: none;
                }
                .dropdown a:hover { background: #e6f3f3; }
                .user-menu:hover .dropdown { display: block; }
                /* Footer común */
                footer {
                    background-color: #114b4f;
                    color: white;
                    padding: 20px 0;
                    text-align: center;
                }
                .footer-content {
                    display: flex;
                    justify-content: space-around;
                    flex-wrap: wrap;
                    max-width: 1200px;
                    margin: 0 auto;
                }
                .footer-links ul, .footer-contact ul {
                    list-style: none;
                    padding: 0;
                }
                .footer-links a, .footer-contact a {
                    color: white;
                    text-decoration: none;
                }
                .footer-bottom {
                    margin-top: 20px;
                    border-top: 1px solid #e6a90f;
                    padding-top: 10px;
                }
                /* Estilos adicionales por página (si se definen en subclases) */
                <?php foreach ($this->styles as $style) echo $style; ?>
            </style>
        </head>
        <body>
        <header>
            <div class="logo">
                <img src="/conectapet/public/img/logo.png" alt="ConectaPet Logo">
            </div>
            <nav>
                <ul>

                    <?php if(isset($_SESSION['usuario_id'])): ?>
    <li class="user-menu">
        <div class="user-box">
            <img 
    src="/conectapet/public/img/perfiles/<?php echo $_SESSION['usuario_foto'] ?? 'default.png'; ?>?t=<?php echo time(); ?>"
    class="avatar"
    alt="Avatar"
/>


            <span><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
        </div>
        <ul class="dropdown">
            <li><a href="/conectapet/views/perfil/perfil.php">👤 Mi perfil</a></li>
            <?php if($_SESSION['usuario_tipo'] === 'administrador'): ?>
                <li><a href="/conectapet/views/admin/panel_admin.php">⚙️ Panel Admin</a></li>
            <?php endif; ?>
            <li><a href="/conectapet/views/auth/logout.php">🚪 Cerrar sesión</a></li>
        </ul>
    </li>
<?php else: ?>
    <li><a href="/conectapet/views/auth/login.php">Iniciar sesión</a></li>
    <li><a href="/conectapet/views/auth/registro.php">Registrarse</a></li>
<?php endif; ?>


                </ul>
            </nav>
            <?php foreach ($this->scripts as $script) echo $script; ?>
        </header>
        <?php
    }

protected function menuSecciones() {
    ?>
    <section class="menu-secciones">
        <a href="/conectapet/public/index.php" class="menu-item">Inicio</a>
        <a href="/conectapet/views/mascotas/mascotas.php" class="menu-item">Mascotas</a>
        <a href="/conectapet/views/donaciones/donaciones.php" class="menu-item">Donaciones</a>
        <a href="/conectapet/views/contacto/contacto.php" class="menu-item">Contacto</a>
        <a href="/conectapet/views/noticias/noticias.php" class="menu-item">Noticias</a>
    </section>
    <?php
}


    // Método abstracto para el contenido específico de cada página
    abstract protected function content();

    // Footer común
    protected function footer() {
        ?>
        <footer>
            <div class="footer-content">
                <div class="footer-logo">
                    <p>Conectando corazones ❤️</p>
                    <p>con patitas 🐾</p>
                </div>
                <div class="footer-links">
                    <h3>Enlaces</h3>
                    <ul>
                        <li><a href="/conectapet/public/index.php" class="menu-item">Inicio</a></li>
                        <li><a href="/conectapet/views/mascotas/mascotas.php" class="menu-item">Mascotas</a></li>
                        <li><a href="/conectapet/views/noticias/noticias.php" class="menu-item">Noticias</a></li>
                        <li><a href="/conectapet/views/contacto/contacto.php" class="menu-item">Nosotros</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Contacto</h3>
                    <p>Email: info@conectapet.com</p>
                    <p>Tel: +51 999 888 777</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 ConectaPet - Todos los derechos reservados</p>
            </div>
        </footer>
        </body>
        </html>
        <?php
    }
}
