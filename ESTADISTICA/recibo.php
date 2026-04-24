<?php

	include 'plantilla2.php';
	require 'conexion3.php';
	require 'phpqrcode/qrlib.php';

	/*$dir = 'temp/';
	if (!file_exists($dir))
		mkdir($dir);*/
	$filename = 'images/qr.png';

	$tamanio =10;
	$level = 'M';
	$frameSize = 3;
	
	function calculaedad($fechanacimiento){
	  list($ano,$mes,$dia) = explode("-",$fechanacimiento);
	  $ano_diferencia  = date("Y") - $ano;
	  $mes_diferencia = date("m") - $mes;
	  $dia_diferencia   = date("d") - $dia;
	  if ($dia_diferencia < 0 || $mes_diferencia < 0)
		$ano_diferencia--;
	  return $ano_diferencia;
	}
	/**************************** CONSULTAS PERSONA ****************************** */
	$dni = $_GET['dni'];
	
	$personas = mysqli_query($con,"SELECT * FROM  HCBasica where HCBasica.dni=$dni");
	$row = mysqli_fetch_array($personas);

	$APELLIDO=$row['Apellido'];
	$NOMBRE=$row['Nombre'];
	$SEXO=$row['Sexo'];
	$FN=$row['FechaNacimiento'];
	$hoy = date('Y-m-d');
	$EDAD=calculaedad ($FN);

	


	/**************************** CONSULTAS VENTAS ****************************** */
	$id = $_GET['id'];
	
	$ventas = mysqli_query($con,"SELECT * FROM  VENTAS where VENTAS.id=$id");
	$row = mysqli_fetch_array($ventas);
	$f_desde=$row['f_desde'];


	$f_hasta=$row['f_hasta'];
	$ID_PROF=$row['profesion'];
	$ID_TRAM=$row['id_tramite'];

	/**************************** CONSULTAS PROFESION ****************************** */
	$PROFESIONES= mysqli_query($con,"SELECT * FROM  PROFESION WHERE PROFESION.id=$ID_PROF");
	$row2 = mysqli_fetch_array($PROFESIONES);
	$PROFESION=$row2['descripcion'];


	/**************************** CONSULTAS TRAMITES ****************************** */
	$TRAMITES= mysqli_query($con,"SELECT * FROM  TRAMITES WHERE TRAMITES.id=$ID_TRAM");
	$row2 = mysqli_fetch_array($TRAMITES);
	$VALOR=$row2['presio'];
	$TRAMITE=$row2['descripcion'];

	/********************************************************************************* */
	$pdf = new PDF();
	$pdf->SetMargins(15, 0 , 0);
	$pdf->SetAutoPageBreak(true,15); 
	$pdf->AliasNbPages();
	$pdf->AddPage();

	$pdf->SetFillColor(232,232,232);
	$pdf->SetFont('Arial','B',8);
	//$pdf->SetTextColor(0,255,0); //letra
	
    /*********************** P/ RENDIR ****************** */
	$pdf->SetFont('Arial','B',12);

	$pdf->SetXY(1, 20);
	$pdf->Cell(10,5,utf8_decode("N°:"),0,0,'L');
	$pdf->Cell(60,5,("0000".$id),0,0,'L');

	$pdf->SetFont('Arial','B',9);
	$pdf->SetXY(1, 30);
	$pdf->Cell(21,5,utf8_decode("TRAMITE N°:"),0,0,'L');
	$pdf->Cell(60,5,($id),0,0,'L');
	
	$pdf->SetXY(1, 40);
	$pdf->Cell(21,5,utf8_decode("VALOR:"),0,0,'L');
	$pdf->Cell(60,5,($VALOR),0,0,'L');

	$pdf->SetXY(1, 50);
	$pdf->Cell(21,5,utf8_decode("TRAMITE:"),0,0,'L');
	$pdf->Cell(60,5,($TRAMITE),0,0,'L');

	$pdf->SetXY(1, 60);
	$pdf->Cell(21,5,utf8_decode("DNI"),0,0,'L');
	$pdf->Cell(60,5,($dni),0,0,'L');
	/*********************** P/ SERVICIO ****************** */
	$pdf->SetFont('Arial','B',12);

	$pdf->SetXY(51, 20);
	$pdf->Cell(10,5,utf8_decode("N°:"),0,0,'L');
	$pdf->Cell(60,5,("0000".$id),0,0,'L');

	$pdf->SetXY(51, 30);
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell(21,5,utf8_decode("TRAMITE N°:"),0,0,'L');
	$pdf->Cell(60,5,($id),0,0,'L');
	
	$pdf->SetXY(51, 40);
	$pdf->Cell(21,5,utf8_decode("VALOR:"),0,0,'L');
	$pdf->Cell(60,5,($VALOR),0,0,'L');

	$pdf->SetXY(51, 50);
	$pdf->Cell(21,5,utf8_decode("TRAMITE:"),0,0,'L');
	$pdf->Cell(60,5,($TRAMITE),0,0,'L');

	$pdf->SetXY(51, 60);
	$pdf->Cell(21,5,utf8_decode("DNI"),0,0,'L');
	$pdf->Cell(60,5,($dni),0,0,'L');
	


	/*********************** PARA EL PACIENTE ***************** */
	$pdf->SetFont('Arial','B',8);
	
	$pdf->SetFont('Arial','B',14);
	$pdf->SetXY(130, 15);
	$pdf->Cell(35,5,utf8_decode("BONO CONTRIBUCION"),0,0,'L');

	$pdf->SetFont('Arial','B',8);
	$pdf->SetXY(140, 23);
	$pdf->Cell(19,5,utf8_decode("TRAMITE N°:"),0,0,'L');
	$pdf->Cell(10,5,($id),0,0,'L');
	$pdf->Cell(5,5,utf8_decode(" $ "),0,0,'L');
	$pdf->Cell(10,5,($VALOR),0,0,'L');

	$contenido = "C.Nro.:".(string)$id."DNI:".(string)$dni."VENC.:".(string)$f_hasta;
	QRcode::png($contenido, $filename, $level, $tamanio, $frameSize);

	$pdf->Image('images/qr.png', 110, 20, 30 );
	$pdf->SetXY(140, 28);
	$pdf->Cell(19,5,'DNI:',0,0,'L');
	$pdf->Cell(25,5,($dni),0,0,'L');

	$pdf->SetXY(140, 33);
	$pdf->Cell(19,5,'APELLIDO:',0,0,'L');
	$pdf->Cell(25,5,($APELLIDO),0,1,'L');
	$pdf->SetXY(140, 38);
	$pdf->Cell(19,5,'NOMBRE:',0,0,'L');
	$pdf->Cell(30,5,($NOMBRE),0,1,'L');


	$pdf->SetXY(140, 43);
	$pdf->Cell(16,5,utf8_decode("FECHA:"),0,0,'L');
	$pdf->Cell(17,5,($f_desde),0,0,'L');
	$pdf->SetFont('Arial','B',10);
	$pdf->SetXY(130, 49);
	$pdf->Cell(35,5,utf8_decode("Con su generosa colaboración"),0,0,'L');
	$pdf->SetXY(130, 54);
	$pdf->Cell(35,5,utf8_decode("Mejora los servicios de su Hospital"),0,0,'L');
	$pdf->SetXY(130, 59);
	$pdf->Cell(35,5,utf8_decode("MUCHAS GRACIAS"),0,0,'L');
	$pdf->SetFont('Arial','B',6);
	$pdf->SetXY(110, 70);
	$pdf->Cell(17,5,'Para consultar el estado del carnet lea QR impreso en la parte superior (para ello instale',0,1,'L');
	$pdf->SetXY(110, 73);
	$pdf->Cell(17,5,'un lector de QR en su celular',0,1,'L');
	$pdf->Line(100, 70, 210, 70);




	$pdf->Output();
?>