<?php
require_once __DIR__ . '/../models/Tarea.php';
require_once __DIR__ . '/../libs/fpdf.php';

class ReporteController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Tarea();
    }

    public function generarPDF() {
        $tareas = $this->modelo->getAll();

        if (ob_get_length()) ob_clean();

        $pdf = new FPDF();
        $pdf->AddPage();
        
        // Cabecera institucional
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, utf8_decode('Reporte de Tareas'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, utf8_decode('Listado General de Tareas'), 0, 1, 'C');
        $pdf->Ln(5);

        // Cabeceras de tabla
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(200, 220, 255);
        
        $pdf->Cell(15, 10, 'ID', 1, 0, 'C', true);
        $pdf->Cell(50, 10, utf8_decode('Título'), 1, 0, 'C', true);
        $pdf->Cell(65, 10, utf8_decode('Descripción'), 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Vencimiento', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Estado', 1, 1, 'C', true);

        // Contenido de tabla
        $pdf->SetFont('Arial', '', 9);
        foreach ($tareas as $t) {
            $estado_texto = utf8_decode($this->modelo->determinarEstado($t['fecha_vencimiento'], $t['estado']));
            $fecha_vence = !empty($t['fecha_vencimiento']) ? date('d/m/Y', strtotime($t['fecha_vencimiento'])) : 'N/A';
            
            $titulo = utf8_decode(substr($t['titulo'], 0, 30));
            $desc = utf8_decode(substr($t['descripcion'], 0, 40));

            $pdf->Cell(15, 10, $t['id'], 1, 0, 'C');
            $pdf->Cell(50, 10, $titulo, 1, 0, 'L');
            $pdf->Cell(65, 10, $desc, 1, 0, 'L');
            $pdf->Cell(30, 10, $fecha_vence, 1, 0, 'C');
            $pdf->Cell(30, 10, $estado_texto, 1, 1, 'C');
        }

        $pdf->Output('I', 'listado_tareas.pdf');
        exit;
    }

    public function generarCSV() {
        $tareas = $this->modelo->getAll();

        if (ob_get_length()) ob_clean();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_tareas.csv');

        $output = fopen('php://output', 'w');
        
        // Agregar BOM para que Excel lea UTF-8 correctamente
        fputs($output, $bom =(chr(0xEF) . chr(0xBB) . chr(0xBF)));

        fputcsv($output, ['ID', 'Título', 'Descripción', 'Fecha Creación', 'Fecha Vencimiento', 'Estado'], ';');

        foreach ($tareas as $t) {
            $estado_texto = $this->modelo->determinarEstado($t['fecha_vencimiento'], $t['estado']);
            $fecha_vence = !empty($t['fecha_vencimiento']) ? date('d/m/Y', strtotime($t['fecha_vencimiento'])) : 'N/A';
            $fecha_crea = !empty($t['fecha_creacion']) ? date('d/m/Y', strtotime($t['fecha_creacion'])) : 'N/A';
            
            fputcsv($output, [
                $t['id'],
                $t['titulo'],
                $t['descripcion'],
                $fecha_crea,
                $fecha_vence,
                $estado_texto
            ], ';');
        }
        
        fclose($output);
        exit;
    }
}
