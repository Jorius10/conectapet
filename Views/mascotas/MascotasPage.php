<?php
// pages/MascotasPage.php

require_once __DIR__ . '/../layouts/BaseTemplate.php';
require_once __DIR__ . '/../../config/db_connect.php';
require_once __DIR__ . '/../../factories/MascotaFactory.php';

class MascotasPage extends BaseTemplate {
    private $mascotas = []; // Array para almacenar las mascotas filtradas

    public function __construct() {
        parent::__construct('Mascotas en Adopción | ConectaPet');

        // Estilos específicos para esta página
        $this->styles[] = "
            .filters { padding: 20px; text-align: center; background: #f8f9fa; border-radius: 8px; margin: 20px 0; }
            .filters select, .filters button { margin: 0 10px; padding: 8px; border-radius: 4px; }
            .filters button { background: #114b4f; color: white; border: none; cursor: pointer; }
            .filters button:hover { background: #e6a90f; }

            .pets-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; padding: 20px; }
            .pet-card { border: 1px solid #ddd; border-radius: 8px; padding: 15px; text-align: center; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
            .pet-card img { width: 100%; height: 220px; object-fit: cover; border-radius: 8px; }
            .pet-card h3 { margin: 10px 0; color: #114b4f; }
            .pet-card p { margin: 5px 0; }
            .btn-vermas { display: inline-block; margin-top: 10px; padding: 8px 15px; background: #e6a90f; color: #0a2d5f; text-decoration: none; border-radius: 4px; }
            .btn-vermas:hover { background: #114b4f; color: white; }

            .page-title { text-align: center; padding: 40px 20px; background: #a8dadc; color: #1d3557; }
            .pag-btn { padding: 6px 12px; margin: 0 4px; background: #f0f0f0; border-radius: 6px; text-decoration: none; color: #333; border: 1px solid #ddd; }
            .pag-btn:hover { background: #114b4f; color: white; }
        ";

        $this->loadMascotas();
    }

    private function loadMascotas() {
        global $conn;

        $por_pagina = 10;
        $pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
        if ($pagina < 1) $pagina = 1;
        $offset = ($pagina - 1) * $por_pagina;

        $where = [];
        if (!empty($_GET['especie'])) $where[] = "especie = '" . $conn->real_escape_string($_GET['especie']) . "'";
        if (!empty($_GET['raza'])) $where[] = "raza = '" . $conn->real_escape_string($_GET['raza']) . "'";
        if (!empty($_GET['sexo'])) $where[] = "sexo = '" . $conn->real_escape_string($_GET['sexo']) . "'";
        if (!empty($_GET['tamano'])) $where[] = "tamano = '" . $conn->real_escape_string($_GET['tamano']) . "'";
        if (!empty($_GET['estado'])) $where[] = "estado = '" . $conn->real_escape_string($_GET['estado']) . "'";

        if (!empty($_GET['edad'])) {
            if ($_GET['edad'] == 'cachorro') $where[] = "edad_meses < 12";
            elseif ($_GET['edad'] == 'joven') $where[] = "edad_meses BETWEEN 12 AND 36";
            elseif ($_GET['edad'] == 'adulto') $where[] = "edad_meses > 36";
        }

        $whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

        $totalQuery = $conn->query("SELECT COUNT(*) AS total FROM mascotas $whereSQL");
        $total = $totalQuery->fetch_assoc()['total'];
        $this->total_paginas = ceil($total / $por_pagina);
        $this->pagina = $pagina;

        $sql = "
            SELECT id, nombre, especie, raza, sexo, edad_meses, tamano, estado, main_photo_url 
            FROM mascotas
            $whereSQL
            ORDER BY id DESC
            LIMIT $por_pagina OFFSET $offset
        ";

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $this->mascotas[] = MascotaFactory::crearDesdeArray($row);
            }
        }
    }

    protected function content() {
        ?>
        <section class="page-title">
            <h1>Mascotas en Adopción 🐾</h1>
            <p>Encuentra a tu nuevo mejor amigo entre nuestros adorables peludos</p>
        </section>

        <section class="filters">
            <form method="GET">
                <select name="especie">
                    <option value="">Todas las especies</option>
                    <option value="perro" <?= @$_GET['especie']=='perro'?'selected':'' ?>>Perros</option>
                    <option value="gato" <?= @$_GET['especie']=='gato'?'selected':'' ?>>Gatos</option>
                </select>
                <select name="raza">
                    <option value="">Todas las razas</option>
                    <option value="mestizo">Mestizo</option>
                    <option value="labrador">Labrador</option>
                    <option value="siames">Siames</option>
                    <option value="pitbull">Pitbull</option>
                    <option value="beagle">Beagle</option>
                    <option value="husky">Husky</option>
                    <option value="bombay">Bombay</option>
                    <option value="persa">Persa</option>
                </select>
                <select name="edad">
                    <option value="">Todas las edades</option>
                    <option value="cachorro">Cachorro</option>
                    <option value="joven">Joven</option>
                    <option value="adulto">Adulto</option>
                </select>
                <select name="sexo">
                    <option value="">Sexo</option>
                    <option value="M">Macho</option>
                    <option value="F">Hembra</option>
                </select>
                <select name="tamano">
                    <option value="">Tamaño</option>
                    <option value="pequeño">Pequeño</option>
                    <option value="mediano">Mediano</option>
                    <option value="grande">Grande</option>
                </select>
                <select name="estado">
                    <option value="">Estado</option>
                    <option value="disponible">Disponible</option>
                    <option value="en_proceso">En proceso</option>
                    <option value="adoptado">Adoptado</option>
                </select>
                <button type="submit">Filtrar</button>
            </form>
        </section>

        <section class="pets-grid">
            <?php
            if (!empty($this->mascotas)) {
                foreach ($this->mascotas as $mascota) {
                    $foto = '/conectapet/public/img/' . $mascota->foto();
                    $nombre = htmlspecialchars($mascota->nombre);
                    $especie = htmlspecialchars(ucfirst($mascota->especie));
                    $raza = htmlspecialchars($mascota->raza);
                    $edad = intval($mascota->edad_meses);
                    $tamano = htmlspecialchars(ucfirst($mascota->tamano));
                    $sexo = htmlspecialchars(ucfirst($mascota->sexo));
                    $estado = htmlspecialchars(ucfirst($mascota->estado));
                    $id = intval($mascota->id);

                    echo "
                    <div class='pet-card'>
                        <img src='$foto' alt='$nombre'>
                        <h3>$nombre</h3>
                        <p>$especie - $raza</p>
                        <p>Edad: $edad meses</p>
                        <p>Tamaño: $tamano</p>
                        <p>Sexo: $sexo</p>
                        <p><strong>Estado: $estado</strong></p>
                        <a href='/conectapet/views/mascotas/mascota_detalle.php?id=$id' class='btn-vermas'>Ver más</a>
                    </div>
                    ";
                }
            } else {
                echo "<p style='text-align:center; grid-column: 1 / -1;'>No se encontraron mascotas con esos filtros 🐶🐱</p>";
            }
            ?>
        </section>

        <div style="text-align:center; margin:20px 0;">
            <?php
                if ($this->pagina > 1) echo "<a class='pag-btn' href='?pagina=" . ($this->pagina-1) . "'>&larr;</a> ";
                for ($i=1; $i<=$this->total_paginas; $i++) {
                    $active = $i == $this->pagina ? "style='font-weight:bold; color:#d62828;'" : "";
                    echo "<a class='pag-btn' $active href='?pagina=$i'>$i</a> ";
                }
                if ($this->pagina < $this->total_paginas) echo "<a class='pag-btn' href='?pagina=" . ($this->pagina+1) . "'>&rarr;</a>";
            ?>
        </div>
        <?php
    }

    public function __destruct() {
        global $conn;
        if ($conn) $conn->close();
    }
}
