<?php
	require 'fpdf/fpdf.php';
	
	class PDF extends FPDF
	{
		function Header()
		{
			
			
			$this->SetFont('Arial','B',14);
			$this->Cell(30);
			$this->Cell(100,10,'',0,0,'C');
			$this->Ln(10);
			$this->Cell(250,10,' ',0,0,'C');
			$this->Ln(20);
	
	
		}
		
		function Footer()
		{
			$this->SetY(-15);
			$this->SetFont('Arial','I', 8);
			$this->Cell(0,10, 'Pagina '.$this->PageNo().'/{nb}',0,0,'C' );
			$this->Image('logo.png',2,7,200);
		}		
	}
?>