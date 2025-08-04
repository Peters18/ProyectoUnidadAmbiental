<?php
	include 'titulo.php';
	include('../Cn/Conexion.php');
	$codigo=$_GET['codigo'];
	$fecha=$_GET['fecha'];
	$hora=$_GET['hora'];
	$nombre=$_GET['nombre'];
	$apellido=$_GET['apellido'];
	$asuntos=$_GET['asunto'];
	
	$fecha1=date("d/m/Y",strtotime($fecha));
//$pdf = new ConductPDF(); 
//$pdf->AddPage(); 
//$pdf->SetFont('Arial','',16); 
//$pdf->Ln(); 
//$x_axis=$pdf->getx(); 



          
$sql1=mysqli_query($db, "SELECT * FROM 	jefedepto");
$row = mysqli_fetch_array($sql1);



	$pdf = new PDF('P','mm','Letter');
	$pdf->AliasNbPages();
	$pdf->AddPage();

	//$pdf->SetFont('Arial','B',12);
	$pdf->SetFont('Arial','',12);
			 $pdf->setY(45);
			 $pdf->setX(20);
			$pdf->Cell(170,5,utf8_decode("__________________________________________________________________________"));

    $pdf->SetFont('Arial','',12);
			 $pdf->setY(55);
			 $pdf->setX(137);
			$pdf->Cell(160,5,utf8_decode("MUNICIPALIDAD DE SIGUATEPEQUE"));

			$pdf->SetFont('Arial','',10);
			 $pdf->setY(60);
			 $pdf->setX(146);
			$pdf->Cell(170,5,utf8_decode("UNIDAD MUNICIPAL AMBIENTAL (UMA)"));


			  $pdf->SetFont('Arial','',10);
			 $pdf->setY(55);
			 $pdf->setX(30);
			$pdf->Cell(170,5,utf8_decode("No."));
			$pdf->SetFont('Arial','',10);
			 $pdf->setY(55);
			 $pdf->setX(38);
			$pdf->Cell(170,5,utf8_decode($codigo));

$pdf->SetFont('Arial','',10);
			 $pdf->setY(65);
			 $pdf->setX(170);
			$pdf->Cell(170,5,utf8_decode($fecha1));

			$pdf->SetFont('Arial','',12);
			$pdf->setY(75);
			$pdf->setX(80);
			$pdf->Cell(210,5,utf8_decode("CONSTANCIA AMBIENTAL"));

			$pdf->SetFont('Arial','',12);
			$pdf->setY(90);
			$pdf->setX(30);
			$pdf->Cell(210,5,utf8_decode("Señor(a):"));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(89);
			$pdf->setX(50);
			$pdf->Cell(210,7,utf8_decode($nombre." ".$apellido)); 
			$pdf->SetFont('Arial','',12);
			$pdf->setY(98);
			$pdf->setX(30);
			$pdf->Cell(210,7,utf8_decode("Sirvace comparecer a este Despacho:"));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(98);
			$pdf->setX(105);
			$pdf->Cell(210,7,utf8_decode("JUSTICIA MUNICIPAL"));
		    $pdf->SetFont('Arial','',12);
			$pdf->setY(106);
			$pdf->setX(30);
			$pdf->Cell(210,7,utf8_decode("Fecha: "));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(106);
			$pdf->setX(47);
			$pdf->Cell(210,7,utf8_decode($fecha1));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(114);
			$pdf->setX(30);
			$pdf->Cell(210,7,utf8_decode("Hora: "));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(114);
			$pdf->setX(47);
			$pdf->Cell(210,7,utf8_decode($hora));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(122);
			$pdf->setX(30);
			$pdf->Cell(210,7,utf8_decode("Asunto: "));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(122);
			$pdf->setX(47);
			$pdf->MultiCell(140,7,utf8_decode($asuntos));
			$pdf->SetFont('Arial','',12);
			$pdf->setY(145);
			$pdf->setX(30);
			$pdf->MultiCell(140,7,utf8_decode("Su presencia es de estricto cumplimiento en caso de no asistir incurrira en el "));
			$pdf->SetFont('Arial','B',12);
			$pdf->setXY(30,152);
			$pdf->MultiCell(140,7,"     ".utf8_decode("DELITO DE DESOBEDIENCIA A LA AUTORIDAD SEGUN EL ARTICULO 346 DEL CODIGO PENAL"));

  
	$pdf->SetFillColor(232,232,232);
    
	$pdf->SetFont('Arial','B',12);
    
    
	
	
	$pdf->SetFont('Arial','',12);
	/*while ($row=mysqli_fetch_array($sql)) {
          
          $pdf->setX(40);

	    $pdf->Cell(20,7,utf8_decode($row['PesVarNumeroPesa']),1,0,'C');
	    $fecha=date("d/m/Y",strtotime($row['PesVarFecha']));
	    $pdf->Cell(25,7,utf8_decode($fecha),1,0,'C');
		$pdf->Cell(60,7,utf8_decode($row['ContVarPriNomb'].' '.$row['ContVarPriApel']),1,0,'C');
		$pdf->Cell(38,7,utf8_decode($row['PesVarAnimal']),1,1,'C');
		

			# code...
		
			}*/
			
			$pdf->SetFont('Arial','',12);
			 $pdf->setY(190);
			 $pdf->setX(65);
			$pdf->Cell(170,5,utf8_decode("______________________________________"));

			$pdf->SetFont('Arial','',12);
			 $pdf->setY(209);
			 $pdf->setX(80);
			$pdf->Cell(170,5,utf8_decode("Director de Justicia Municipal"));

			$pdf->SetFont('Arial','',12);
			 $pdf->setY(200);
			 $pdf->setX(86);
			$pdf->Cell(170,5,utf8_decode($row['JefVarNombre']));



		     $pdf->SetFont('Times','I',8);
			 $pdf->setY(250);
			 $pdf->setX(90);
			 $pdf->Cell(170,5,utf8_decode("Siguatepeque Crece con su Gente "));
          
          
     	
         //$pdf->Cell(25,5,utf8_decode($row1['suma']),0,0,'C');
     	# code...
    
  

	$pdf->Output();
?>
