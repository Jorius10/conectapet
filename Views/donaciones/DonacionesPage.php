<?php
// pages/DonacionesPage.php

require_once __DIR__ . '/../layouts/BaseTemplate.php'; // Ruta a BaseTemplate

class DonacionesPage extends BaseTemplate {
    public function __construct() {
        parent::__construct('Donaciones | ConectaPet');

        // Agregar estilos específicos para esta página (contenido, grid, etc.)
        $this->styles[] = "
            body {
                margin: 0;
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(to bottom right, #f8fafc, #e6f0f9);
                color: #333;
            }
            .donaciones-container {
                max-width: 1100px;
                margin: 60px auto;
                padding: 0 20px;
                text-align: center;
            }
            .donaciones-container h1 {
                font-size: 2.4em;
                color: #1e3d59;
                margin-bottom: 10px;
            }
            .intro, .impacto {
                font-size: 1.1em;
                color: #444;
                margin-bottom: 40px;
                line-height: 1.6;
            }
            .donaciones-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 25px;
                margin-bottom: 50px;
            }
            .donacion-card {
                background: #fff;
                border-radius: 15px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                overflow: hidden;
                transition: transform 0.2s, box-shadow 0.2s;
            }
            .donacion-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 6px 16px rgba(0,0,0,0.15);
            }
            .donacion-card img {
                width: 100%;
                height: 200px;
                object-fit: cover;
            }
            .donacion-card h3 {
                color: #1e3d59;
                margin: 15px 0 10px;
            }
            .donacion-card p {
                padding: 0 15px;
                color: #555;
                min-height: 60px;
            }
            .btn-donar {
                display: inline-block;
                background: #366fa0;
                color: white;
                padding: 10px 25px;
                border-radius: 8px;
                margin: 15px 0 25px;
                text-decoration: none;
                transition: background 0.2s;
            }
            .btn-donar:hover {
                background: #2a517b;
            }
        ";
    }

    protected function content() {
        ?>
        <!-- ===== CONTENIDO ===== -->
        <div class="donaciones-container">
            <h1>Tu ayuda puede salvar vidas 💙</h1>
            <p class="intro">Con cada donación, contribuyes a rescatar, alimentar y brindar atención médica a nuestras mascotas.</p>

            <div class="donaciones-grid">
                <div class="donacion-card">
                    <img src="https://elpetshop.pe/wp-content/uploads/2021/11/alimento-para-mascotas.jpg" alt="Alimentos">
                    <h3><i class="fa-solid fa-bone"></i> Alimentos</h3>
                    <p>Con tu apoyo garantizamos comida para los rescatados.</p>
                    <a href="form_donacion_general.php?tipo=alimentos" class="btn-donar">Donar</a>
                </div>
                <div class="donacion-card">
                    <img src="https://www.consumer.es/app/uploads/2019/07/img_mascotas-medicinas-sobremedicar.jpg" alt="Medicinas">
                    <h3><i class="fa-solid fa-pills"></i> Medicinas</h3>
                    <p>Ayuda a cubrir tratamientos y emergencias veterinarias.</p>
                    <a href="form_donacion_general.php?tipo=medicinas" class="btn-donar">Donar</a>
                </div>
                <div class="donacion-card">
                    <img src="https://www.shutterstock.com/image-photo/dog-shelter-animal-volunteer-takes-260nw-2467677723.jpg" alt="Refugios">
                    <h3><i class="fa-solid fa-house-chimney"></i> Refugios</h3>
                    <p>Apoya a los albergues con mantas, limpieza y mejoras.</p>
                    <a href="form_donacion_general.php?tipo=refugios" class="btn-donar">Donar</a>
                </div>
            </div>

            <h2>Tu aporte marca la diferencia ❤️</h2>
            <p class="impacto">Cada sol que donas se convierte en alimento, medicinas y bienestar para decenas de animales en busca de amor.</p>
        </div>
        <?php
    }
}