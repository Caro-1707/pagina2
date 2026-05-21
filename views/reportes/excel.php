
<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../models/Reserva.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;



    

        // 🔒 VALIDAR SESIÓN
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=getFormLoginUser');
            exit;
        }

        $user_id = $_SESSION['user']['id'];

        // 🔥 OBTENER RESERVAS
        $reservaModel = new Reserva();
        $reservas = $reservaModel->obtenerPorUsuario($user_id);

        // 🔥 CREAR EXCEL
        $excel = new Spreadsheet();
        $sheet = $excel->getActiveSheet();

        // 🔥 NOMBRE DE HOJA
        $sheet->setTitle('Hotel Paraiso');

        // 🔥 TÍTULO PRINCIPAL
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'HOTEL PARAISO');

        // 🔥 SUBTÍTULO
        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', 'Reporte Completo de Reservas');

        // 🔥 MENSAJE
        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue(
            'A3',
            'Gracias por hospedarte en Hotel Paraiso. Disfruta una experiencia única.'
        );

        // 🔥 ENCABEZADOS
        $sheet->setCellValue('A5', 'Categoría');
        $sheet->setCellValue('B5', 'Fecha Inicio');
        $sheet->setCellValue('C5', 'Fecha Final');
        $sheet->setCellValue('D5', 'Camas');
        $sheet->setCellValue('E5', 'Personas');
        $sheet->setCellValue('F5', 'Precio Noche');
        $sheet->setCellValue('G5', 'Total');

        // 🔥 ESTILO TÍTULO
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 24,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1B4332']
            ]
        ]);

        // 🔥 ESTILO SUBTÍTULO
        $sheet->getStyle('A2:G2')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 13,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2D6A4F']
            ]
        ]);

        // 🔥 ESTILO MENSAJE
        $sheet->getStyle('A3:G3')->applyFromArray([
            'font' => [
                'size' => 11,
                'italic' => true,
                'color' => ['rgb' => '3A3A3A']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F5F5DC']
            ]
        ]);

        // 🔥 ESTILO ENCABEZADOS
        $sheet->getStyle('A5:G5')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '40916C']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '1B4332']
                ]
            ]
        ]);

        // 🔥 INSERTAR DATOS
        $fila = 6;

        foreach ($reservas as $reserva) {

    // CALCULAR DÍAS
    $inicio = new DateTime($reserva['fecha_inicio']);

    $fin = new DateTime($reserva['fecha_final']);

    $dias = $inicio->diff($fin)->days;

    $precio = $reserva['precio'] ?? 0;

    $total = $dias * $precio;

    // DATOS
    $sheet->setCellValue('A'.$fila, $reserva['categoria']);

    $sheet->setCellValue('B'.$fila, $reserva['fecha_inicio']);

    $sheet->setCellValue('C'.$fila, $reserva['fecha_final']);

    $sheet->setCellValue('D'.$fila, $reserva['numero_camas']);

    $sheet->setCellValue('E'.$fila, $reserva['n_personas']);

    $sheet->setCellValue('F'.$fila, $precio);

    $sheet->setCellValue('G'.$fila, $total);

    // FORMATO MONEDA
    $sheet->getStyle('F'.$fila.':G'.$fila)
    ->getNumberFormat()
    ->setFormatCode('$#,##0');

    // ESTILO FILAS
    $sheet->getStyle('A'.$fila.':G'.$fila)->applyFromArray([

        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER
        ],

        'fill' => [
            'fillType' => Fill::FILL_SOLID,

            'startColor' => [
                'rgb' => ($fila % 2 == 0)
                    ? 'FAF3E0'
                    : 'F5F5DC'
            ]
        ],

        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'D6CCC2']
            ]
        ]
    ]);

    $fila++;
}
        // 🔥 AUTOAJUSTE COLUMNAS
        foreach (range('A', 'G') as $columna) {
            $sheet->getColumnDimension($columna)->setAutoSize(true);
        }

        // 🔥 ALTO FILAS
        $sheet->getRowDimension(1)->setRowHeight(35);
        $sheet->getRowDimension(2)->setRowHeight(25);
        $sheet->getRowDimension(3)->setRowHeight(22);

        // 🔥 LIMPIAR BUFFER
        if (ob_get_length()) {
            ob_end_clean();
        }

        // 🔥 HEADERS DESCARGA
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        header(
            'Content-Disposition: attachment; filename="Hotel_Paraiso_Reservas.xlsx"'
        );

        header('Cache-Control: max-age=0');

        // 🔥 CREAR ARCHIVO
        $writer = new Xlsx($excel);
        $writer->save('php://output');

        exit;
    

