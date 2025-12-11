<?php
class Noticia {
    public $id;
    public $titulo;
    public $resumen;
    public $contenido;
    public $imagen;
    public $categoria;
    public $fecha_publicacion;

    public function __construct($id, $titulo, $resumen, $contenido, $imagen, $categoria, $fecha_publicacion) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->resumen = $resumen;
        $this->contenido = $contenido;
        $this->imagen = $imagen; // <-- CLAVE
        $this->categoria = $categoria;
        $this->fecha_publicacion = $fecha_publicacion;
    }

    public function obtenerImagen() {
        return $this->imagen ?? "";
    }
}
