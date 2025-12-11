<?php
// factories/MascotaFactory.php
require_once __DIR__ . '/../models/Mascota.php';

class MascotaFactory {
    /**
     * Crea un objeto Mascota a partir de un array (fila de BD u otro origen).
     * @param array $data
     * @return Mascota
     */
    public static function crearDesdeArray(array $data): Mascota {
        return new Mascota($data);
    }
}
