<?php
include_once __DIR__ . '/../models/Donacion.php';

class DonacionFactory {
    public static function crearDesdeArray(array $data): Donacion {
        return new Donacion($data);
    }
}
