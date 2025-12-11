<?php
require_once __DIR__ . '/../models/Noticia.php';

class NoticiaFactory {
    public static function crearDesdeArray($data) {
        return new Noticia(
            $data['id'],
            $data['titulo'],
            $data['resumen'],
            $data['contenido'],
            $data['imagen'],   // <-- ESTE CAMPO ES CLAVE
            $data['categoria'],
            $data['fecha_publicacion']
        );
    }
}
