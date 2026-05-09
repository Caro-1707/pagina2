<?php

require_once 'models/reserva.php';

class pdfController {

    public function generarPDF($id) {

        require_once __DIR__ . '/../libreria/fpdf.php';

        $reservaModel = new Reserva();

        $res = $reservaModel->obtenerPorId($id);

        $fecha1 = new DateTime($res['fecha_inicio']);
        $fecha2 = new DateTime($res['fecha_final']);

        $dias = $fecha1->diff($fecha2)->days;

        if($dias == 0){
            $dias = 1;
        }

        $total = $dias * $res['precio'];

        $pdf = new FPDF();

        $pdf->AddPage();

        // TITULO
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(190,10,'Detalle de Reserva',1,1,'C');

        $pdf->Ln(10);

        $pdf->SetFont('Arial','B',12);

        $pdf->Cell(60,10,'Categoria:',1);
        $pdf->Cell(130,10,$res['categoria'],1);

        $pdf->Ln();

        $pdf->Cell(60,10,'Numero de Camas:',1);
        $pdf->Cell(130,10,$res['numero_camas'],1);

        $pdf->Ln();

        $pdf->Cell(60,10,'Fecha Inicio:',1);
        $pdf->Cell(130,10,$res['fecha_inicio'],1);

        $pdf->Ln();

        $pdf->Cell(60,10,'Fecha Final:',1);
        $pdf->Cell(130,10,$res['fecha_final'],1);

        $pdf->Ln();

        $pdf->Cell(60,10,'Precio por Noche:',1);
        $pdf->Cell(130,10,'$ '.$res['precio'],1);

        $pdf->Ln();

        $pdf->Cell(60,10,'Total:',1);
        $pdf->Cell(130,10,'$ '.$total,1);

        $pdf->Output();
    }
}

?>