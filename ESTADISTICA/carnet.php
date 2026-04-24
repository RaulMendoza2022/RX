<?php

	include 'plantilla.php';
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
	
	/*$personas = mysqli_query($con,"SELECT * FROM  HCBasica where HCBasica.dni=$dni");
	$row = mysqli_fetch_array($personas);

	$APELLIDO=$row['Apellido'];
	$NOMBRE=$row['Nombre'];
	$SEXO=$row['Sexo'];
	$FN=$row['FechaNacimiento'];
	$hoy = date('Y-m-d');
	$EDAD=calculaedad ($FN);*/

	


	/**************************** CONSULTAS VENTAS ****************************** */
	//$fecha = $_GET['id'];*/
	$fecha="2022-08-01";
	$ventas = mysqli_query($con,"SELECT * FROM VENTAS where VENTAS.fecha>'$fecha'");
	//$row = mysqli_fetch_array($ventas);
	//$f_desde=$row['fecha'];

	//$pdf->Cell(30,5,($f_desde),0,1,'L');
	/*$f_hasta=$row['f_hasta'];
	$ID_PROF=$row['profesion'];

	$PROFESIONES= mysqli_query($con,"SELECT * FROM  PROFESION WHERE PROFESION.id=$ID_PROF");
	$row2 = mysqli_fetch_array($PROFESIONES);
	$PROFESION=$row2['descripcion'];

	/********************************************************************************* */
	$pdf = new PDF();
	$pdf->SetMargins(15, 0 , 0);
	$pdf->SetAutoPageBreak(true,15); 
	$pdf->AliasNbPages();
	$pdf->AddPage();

	$pdf->SetFillColor(232,232,232);
	$pdf->SetFont('Arial','B',8);
	//$pdf->SetTextColor(0,255,0); //letra

	$pdf->Cell(30,5,($f_desde),0,1,'L');
	$peli1=0;
	$peli2=0;
	$peli3=0;
	$peli4=0;
while($row = mysqli_fetch_array($ventas)){

	$f_desde=$row['fecha'];
	$id=$row['id'];

	$detalle = mysqli_query($con,"SELECT * FROM DETALLE where DETALLE.ID_VENTAS='$id'");
	$row2 = mysqli_fetch_array($detalle);
	$id_pelicula=$row2['id_peliculas'];
	$cantidad=$row2['CANTIDAD'];

	/*$pdf->Cell(30,5,($id),0,0,'L');
	$pdf->Cell(30,5,($f_desde),0,0,'L');
	$pdf->Cell(30,5,($id_pelicula),0,0,'L');
	$pdf->Cell(30,5,($cantidad),0,1,'L');*/

	switch ($id_pelicula){

	case 1:{
		$peli1=$peli1+$cantidad;
		break;
	}
	case 2:{
		$peli2=$peli2+$cantidad;
		break;
	}
	case 3:{
		$peli3=$peli3+$cantidad;
		break;
	}
	case 4:{
		$peli4=$peli4+$cantidad;
		break;
	}

	}

}

/**************************** CONSULTAS ENTRADAS ****************************** */
	//$fecha = $_GET['id'];*/
	
	$entradas = mysqli_query($con,"SELECT * FROM ENTRADAS where ENTRADAS.fecha>='$fecha'");
	$pdf->Cell(30,5,("ENTRADAS"),0,1,'L');



	

	while($row4 = mysqli_fetch_array($entradas)){

		$id=$row4['id_entrada'];
		$f_entrada=$row4['fecha'];
		$pdf->Cell(30,5,($id),0,0,'L');
		$pdf->Cell(30,5,($f_entrada),0,1,'L');
		$pdf->Cell(30,5,("DETALLE"),0,1,'L');
		$detalle_entrada = mysqli_query($con,"SELECT * FROM ENT_PELI where ENT_PELI.id_entrada=$id");
		while($row5 = mysqli_fetch_array($detalle_entrada)){
		
		$id_pelicula=$row5['id_peliculas'];
		$cantidad=$row5['cantidad'];
		
		$pdf->Cell(30,5,($id_pelicula),0,0,'L');
		$pdf->Cell(30,5,($cantidad),0,1,'L');
		}


		 }
/******************** CALCULO DE SALDOS *******/	
	$peliculas = mysqli_query($con,"SELECT * FROM PELICULAS where PELICULAS.id_peliculas=1");
	$row3 = mysqli_fetch_array($peliculas);
	$stock1=$row3['stock'];
	$peliculas = mysqli_query($con,"SELECT * FROM PELICULAS where PELICULAS.id_peliculas=2");
	$row3 = mysqli_fetch_array($peliculas);
	$stock2=$row3['stock'];
	$peliculas = mysqli_query($con,"SELECT * FROM PELICULAS where PELICULAS.id_peliculas=3");
	$row3 = mysqli_fetch_array($peliculas);
	$stock3=$row3['stock'];
	$peliculas = mysqli_query($con,"SELECT * FROM PELICULAS where PELICULAS.id_peliculas=4");
	$row3 = mysqli_fetch_array($peliculas);
	$stock4=$row3['stock'];
	$cantidad=$row2['CANTIDAD'];

/*********************** MOSTRAR SALIDAS Y STOCK ***********/


	$pdf->Cell(30,5,("PELICULA"),0,0,'L');
	$pdf->Cell(30,5,("SALIDAS"),0,0,'L');
	$pdf->Cell(30,5,("STOCK ACTUAL"),0,1,'L');

	$pdf->Cell(30,5,("35 x 43 ="),0,0,'L');
	$pdf->Cell(30,5,($peli1),0,0,'L');
	$pdf->Cell(30,5,($stock1),0,1,'L');

	$pdf->Cell(30,5,("30 x 40 ="),0,0,'L');
	$pdf->Cell(30,5,($peli2),0,0,'L');
	$pdf->Cell(30,5,($stock2),0,1,'L');

	$pdf->Cell(30,5,("24 x 30 ="),0,0,'L');
	$pdf->Cell(30,5,($peli3),0,0,'L');
	$pdf->Cell(30,5,($stock3),0,1,'L');

	$pdf->Cell(30,5,("18 x 24 ="),0,0,'L');
	$pdf->Cell(30,5,($peli4),0,0,'L');
	$pdf->Cell(30,5,($stock4),0,1,'L');

	$pdf->Cell(30,5,("SALDO ANTERIOR"),0,1,'L');

	$pdf->Cell(30,5,("35 x 43 ="),0,0,'L');
	$pdf->Cell(30,5,($stock1-($peli1+200)),0,1,'L');
	$pdf->Cell(30,5,("30 x 40 ="),0,0,'L');
	$pdf->Cell(30,5,($stock2-($peli2+200)),0,1,'L');
	$pdf->Cell(30,5,("24 x 30 ="),0,0,'L');
	$pdf->Cell(30,5,($stock3-($peli3+200)),0,1,'L');
	$pdf->Cell(30,5,("18 x 24 ="),0,0,'L');
	$pdf->Cell(30,5,($stock4-($peli4+200)),0,1,'L');

	
	$pdf->Output();
?>