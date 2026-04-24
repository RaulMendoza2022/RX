<?php
	require 'fpdf/fpdf.php';
	
	class PDF extends FPDF
	{
		
		function Header()
		{   
			
			
			$this->SetFont('Arial','B',12);

			$this->SetXY(15, 5);
			$this->Cell(5,5,utf8_decode(' P/RENDIR'),0,1,'L');

			$this->SetXY(60, 5);
			$this->Cell(5,5,utf8_decode(' SERVICIO'),0,1,'L');
			

			$this->SetFont('Arial','B',7);
			
			$this->Image('images/escudo.jpg', 115, 1, 12 );
			$this->SetXY(128, 5);
			$this->Cell(5,5,utf8_decode('HOSPITAL NUESTRA SEÑORA DEL ROSARIO'),0,1,'L');
			$this->SetXY(133, 8);
			$this->Cell(5,5,utf8_decode('Región Puna 2 - Abra Pampa - Jujuy'),0,0,'L');
			$this->Image('images/jujuy.jpg',190, 1, 12 );
			
			$this->Line(1, 13, 210, 13);
			$this->Line(1, 80, 210, 80);

			$this->Line(50, 1, 50, 80);
			$this->Line(100, 1, 100, 80);
			$this->Ln(8);
		}
		
	
	}
?>