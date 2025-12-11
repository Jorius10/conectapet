<?php
class Donacion {
    public int $id;
    public ?int $mascota_id;
    public int $id_usuario;
    public string $tipo;
    public string $nombre;
    public string $correo;
    public float $monto;
    public string $metodo_pago;
    public ?string $comentario;
    public string $fecha_donacion;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? 0;
        $this->mascota_id = $data['mascota_id'] ?? null;
        $this->id_usuario = $data['id_usuario'];
        $this->tipo = $data['tipo'];
        $this->nombre = $data['nombre'];
        $this->correo = $data['correo'];
        $this->monto = (float)$data['monto'];
        $this->metodo_pago = $data['metodo_pago'];
        $this->comentario = $data['comentario'] ?? null;
        $this->fecha_donacion = $data['fecha_donacion'] ?? date('Y-m-d H:i:s');
    }
}
