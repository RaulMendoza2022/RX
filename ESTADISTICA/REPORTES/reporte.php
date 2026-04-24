<?php

	include '/var/www/html/HOSPITALRX/includes/plantilla.php';
	require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
	
	/**************************** CONSULTAS VENTAS ****************************** */

	$fechaDesde = $_GET['fechaDesde'] ?? '2024-10-01'; // Valor por defecto
	$fechaHasta = $_GET['fechaHasta'] ?? '2024-10-31'; // Valor por defecto
	//$grafico = isset($_GET['grafico']) ? $_GET['grafico'] : '';
	// Consulta de ventas filtrando por rango de fechas
	$ventas = mysqli_query($con, "SELECT * FROM VENTAS WHERE VENTAS.fecha BETWEEN '$fechaDesde' AND '$fechaHasta' ORDER BY tipo");

	$pdf = new PDF();
	$pdf->SetMargins(15, 0, 0);
	$pdf->SetAutoPageBreak(true, 15);
	$pdf->AliasNbPages();
	$pdf->AddPage();

	// Obtener el período en formato mm/aa
	$periodo = date('m/Y', strtotime($fechaDesde));

	// Título del reporte centrado, en negrita y subrayado
	$pdf->SetFont('', 'B'); // Negrita
	$pdf->Cell(0, 10, "Reporte por Origen de Demanda", 0, 1, 'C');
	$pdf->SetFont('', 'U'); // Subrayado
	$pdf->Cell(0, 10, " ", 0, 1, 'C'); // Espacio para el subrayado
	$pdf->SetFont('', ''); // Restablecer fuente

	// Período y fecha de generación alineados a la izquierda
	$pdf->Cell(0, 10, "Periodo: $periodo", 0, 1, 'L');
	$pdf->Cell(0, 10, "Fecha de Generacion: " . date('d/m/Y'), 0, 1, 'L');
	$pdf->Ln(10); // Espacio después del título

	// Establecer encabezados de la tabla
	$pdf->SetFillColor(232, 232, 232);
	$pdf->Cell(60, 10, "Tipo", 1, 0, 'L', true); // Alinear a la izquierda
	$pdf->Cell(60, 10, "Subtotal", 1, 1, 'C', true);

	$currentTipo = null; // Para almacenar el tipo actual
	$subtotal = 0; // Para almacenar el subtotal

	while ($row = mysqli_fetch_array($ventas)) {
		$tipo = $row['tipo'];

		// Sumar al subtotal
		if ($currentTipo !== $tipo) {
			if ($currentTipo !== null) {
				$pdf->Cell(60, 10, $currentTipo, 1, 0, 'L'); // Alinear a la izquierda
				$pdf->Cell(60, 10, $subtotal, 1, 1, 'C');
			}
			$currentTipo = $tipo;
			$subtotal = 1; // Reiniciar subtotal para el nuevo tipo
		} else {
			$subtotal++; // Incrementar el subtotal para el mismo tipo
		}
	}

	// Mostrar el subtotal final para el último tipo
	if ($currentTipo !== null) {
		$pdf->Cell(60, 10, $currentTipo, 1, 0, 'L'); // Alinear a la izquierda
		$pdf->Cell(60, 10, $subtotal, 1, 1, 'C');
	}

	// Espacio para la grafica
	/*$img = explode(',',$grafico,2)[1];
	$pic = 'data://text/plain;base64,'. $img;
	$pdf->image($pic, 20,50,300,0,'png');*/

	$pdf->Output();
?>