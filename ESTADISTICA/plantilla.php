<?php
	require 'fpdf/fpdf.php';
	
	class PDF extends FPDF
	{
		
		function Header()
		{   $this->SetFont('Arial','B',7);
			$this->Image('images/escudo.jpg', 5, 1, 12 );
			$this->SetXY(20, 5);
			$this->Cell(5,5,utf8_decode('HOSPITAL NUESTRA SEÑORA DEL ROSARIO'),0,1,'L');
			$this->SetXY(26, 8);
			$this->Cell(5,5,utf8_decode('Región Puna 2 - Abra Pampa - Jujuy'),0,0,'L');
			$this->Image('images/jujuy.jpg',85, 1, 12 );

			$this->Image('images/escudo.jpg', 115, 1, 12 );
			$this->SetXY(128, 5);
			$this->Cell(5,5,utf8_decode('HOSPITAL NUESTRA SEÑORA DEL ROSARIO'),0,1,'L');
			$this->SetXY(133, 8);
			$this->Cell(5,5,utf8_decode('Región Puna 2 - Abra Pampa - Jujuy'),0,0,'L');
			$this->Image('images/jujuy.jpg',190, 1, 12 );
			$this->Line(1, 15, 210, 15);


			$this->Ln(8);
		}
		
	
	}
?>