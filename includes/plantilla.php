<?php
	//include "/fpdf/fpdf.php'";
	require '/var/www/html/includes/fpdf/fpdf.php';
	
	class PDF extends FPDF
	{
		
		function Header()
		{
			$this->Image('/var/www/html/includes/images/logo.png', 15, 1, 50 );
			$this->SetFont('Arial','B',15);
			$this->Cell(50,10,' ',0,1);
			$this->Cell(30);

			$this->Cell(150,10, 'Servicio de Rayos X ',0,0,'C');
			$this->Line(15, 20, 205, 20);
			$this->Ln(10);
		}
		
		function Footer()
		{
			$this->SetY(-15);
			$this->SetFont('Arial','I', 8);
			$this->Cell(0,10, 'Pagina '.$this->PageNo().'/{nb}',0,0,'C' );
		}		
	}
