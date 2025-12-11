<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_connect.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/* =============================================================
   📌 TRAER ADOPCIONES APROBADAS
============================================================= */
$sql = "
SELECT 
    m.id,
    m.nombre AS mascota,
    m.especie,
    m.raza,
    m.sexo,
    m.tamano,
    m.edad_meses,
    m.main_photo_url AS foto,

    -- DATOS DEL FORMULARIO DEL ADOPTANTE
    a.nombre,
    a.apellidos,
    a.dni,
    a.fecha_nacimiento,
    a.correo,
    a.telefono,
    a.telefono_alt,
    a.direccion,
    a.departamento,
    a.ciudad,
    a.distrito,

    a.fecha_solicitud,
    a.tipo_vivienda,
    a.vivienda_propia,
    a.tiene_mascotas,
    a.experiencia,
    a.motivo
FROM adopciones a
INNER JOIN mascotas m ON m.id = a.mascota_id
WHERE a.estado = 'aprobado'
ORDER BY a.fecha_solicitud DESC
";

$result = $conn->query($sql);

/* =============================================================
   📌 CREAR EXCEL
============================================================= */
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Adopciones Aprobadas");

/* =============================================================
   📌 ENCABEZADOS
============================================================= */
$headers = [
    "Foto", "Mascota", "Especie", "Raza", "Sexo", "Tamaño", "Edad (meses)",
    "Nombre", "Apellidos", "DNI", "Fecha Nacimiento", "Correo", "Teléfono", "Teléfono Alt",
    "Dirección", "Departamento", "Ciudad", "Distrito",
    "Tipo Vivienda", "Vivienda Propia", "Tiene Mascotas",
    "Experiencia", "Motivo", "Fecha Solicitud"
];

$column = "A";
foreach ($headers as $header) {
    $sheet->setCellValue($column . "1", $header);
    $sheet->getStyle($column . "1")->getFont()->setBold(true);
    $sheet->getColumnDimension($column)->setAutoSize(true);
    $column++;
}

/* =============================================================
   📌 LLENAR LOS DATOS
============================================================= */
$rowNum = 2;

while ($row = $result->fetch_assoc()) {

    /* === FOTO === */
    $fotoPath = !empty($row["foto"]) 
        ? __DIR__ . "/../public/img/mascotas/" . $row["foto"] 
        : null;

    if ($fotoPath && file_exists($fotoPath)) {
        $drawing = new Drawing();
        $drawing->setName('Foto');
        $drawing->setDescription('Foto Mascota');
        $drawing->setPath($fotoPath);
        $drawing->setHeight(60);
        $drawing->setCoordinates("A" . $rowNum);
        $drawing->setWorksheet($sheet);
        $sheet->getRowDimension($rowNum)->setRowHeight(60);
    } else {
        $sheet->setCellValue("A" . $rowNum, "Sin foto");
    }

    /* === OTROS DATOS === */
    $data = [
        $row["mascota"],
        $row["especie"],
        $row["raza"],
        $row["sexo"],
        $row["tamano"],
        $row["edad_meses"],

        $row["nombre"],
        $row["apellidos"],
        $row["dni"],
        $row["fecha_nacimiento"],
        $row["correo"],
        $row["telefono"],
        $row["telefono_alt"],
        $row["direccion"],
        $row["departamento"],
        $row["ciudad"],
        $row["distrito"],

        $row["tipo_vivienda"],
        $row["vivienda_propia"],
        $row["tiene_mascotas"],
        $row["experiencia"],
        $row["motivo"],
        $row["fecha_solicitud"]
    ];

    $columnLetter = "B";
    foreach ($data as $value) {
        $sheet->setCellValue($columnLetter . $rowNum, $value);
        $columnLetter++;
    }

    $rowNum++;
}

$lastColumn = $sheet->getHighestColumn();
$lastRow = $sheet->getHighestRow();

$sheet->getStyle("A1:{$lastColumn}{$lastRow}")->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
    ->setVertical(Alignment::VERTICAL_CENTER);
    
for ($col = 'A'; $col <= $lastColumn; $col++) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

/* =============================================================
   📌 GUARDAR Y ENVIAR AL NAVEGADOR
============================================================= */
$filename = "adopciones_aprobadas.xlsx";

header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
