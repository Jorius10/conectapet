<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_connect.php';


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Crear documento
$excel = new Spreadsheet();
$hoja = $excel->getActiveSheet();
$hoja->setTitle("Donaciones");

// Encabezados
$hoja->setCellValue("A1", "ID");
$hoja->setCellValue("B1", "Usuario");
$hoja->setCellValue("C1", "Tipo");
$hoja->setCellValue("D1", "Nombre");
$hoja->setCellValue("E1", "Monto");
$hoja->setCellValue("F1", "Método Pago");
$hoja->setCellValue("G1", "Mascota (si aplica)");
$hoja->setCellValue("H1", "Comentario");
$hoja->setCellValue("I1", "Fecha");

// Consulta correcta según tu BD
$query = $conn->query("
    SELECT 
        d.id,
        u.nombre AS usuario_nombre,
        d.tipo,
        d.nombre,
        d.monto,
        d.metodo_pago,
        m.nombre AS mascota_nombre,
        d.comentario,
        d.fecha_donacion
    FROM donaciones d
    LEFT JOIN usuarios u ON u.id = d.id_usuario
    LEFT JOIN mascotas m ON m.id = d.mascota_id
    ORDER BY d.id DESC
");

$fila = 2;

while ($row = $query->fetch_assoc()) {

    $hoja->setCellValue("A" . $fila, $row['id']);
    $hoja->setCellValue("B" . $fila, $row['usuario_nombre']);
    $hoja->setCellValue("C" . $fila, $row['tipo']);
    $hoja->setCellValue("D" . $fila, $row['nombre']);
    $hoja->setCellValue("E" . $fila, $row['monto']);
    $hoja->setCellValue("F" . $fila, $row['metodo_pago']);
    $hoja->setCellValue("G" . $fila, $row['mascota_nombre'] ? $row['mascota_nombre'] : "—");
    $hoja->setCellValue("H" . $fila, $row['comentario']);
    $hoja->setCellValue("I" . $fila, $row['fecha_donacion']);

    $fila++;
}

// Auto-ajustar columnas
foreach (range('A', 'I') as $columna) {
    $hoja->getColumnDimension($columna)->setAutoSize(true);
}

// Descargar archivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="donaciones.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($excel);
$writer->save('php://output');
exit;
?>
