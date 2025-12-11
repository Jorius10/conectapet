<?php
// models/Mascota.php
class Mascota {
    public int $id;
    public string $nombre;
    public string $especie;
    public string $raza;
    public string $sexo;
    public int $edad_meses;
    public string $tamano;
    public string $estado;
    public string $main_photo_url;
    public string $descripcion;

    public function __construct(array $data = []) {
        $this->id = intval($data['id'] ?? 0);
        $this->nombre = $data['nombre'] ?? '';
        $this->especie = $data['especie'] ?? '';
        $this->raza = $data['raza'] ?? '';
        $this->sexo = $data['sexo'] ?? '';
        $this->edad_meses = intval($data['edad_meses'] ?? 0);
        $this->tamano = $data['tamano'] ?? '';
        $this->estado = $data['estado'] ?? 'disponible';
        $this->main_photo_url = $data['main_photo_url'] ?? '';
        $this->descripcion = $data['descripcion'] ?? '';
    }

    /**
     * Retorna una URL segura para la imagen (placeholder si falta).
     */
    public function foto(): string {
        if (empty($this->main_photo_url)) {
            return "https://via.placeholder.com/300x200?text=Mascota";
        }

        // Si ya es URL absoluta
        if (str_starts_with($this->main_photo_url, 'http')) {
            return $this->main_photo_url;
        }

        // Si viene con ruta antigua (img/...) o con carpeta mascotas/
        if (str_starts_with($this->main_photo_url, 'img/') || str_starts_with($this->main_photo_url, 'mascotas/')) {
            return $this->main_photo_url;
        }

        // Por defecto: agregar carpeta mascotas/
        return 'mascotas/' . $this->main_photo_url;
    }
}
