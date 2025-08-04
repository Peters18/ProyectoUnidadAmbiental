<?php
 ob_start();
$_GET['codigo'];



require_once ('../dompdf/autoload.inc.php');

use  Dompdf \ Dompdf ; 
?>
<?php
include('../Cn/conexion.php');
include('../Contratos/util.php');
$tildes = $db->query("SET NAMES 'utf8'");
$queryDocMau=mysqli_query($db, "SELECT * FROM contratos WHERE ConVarNumContrato = '".$_GET['codigo']."'") or die(mysqli_error());
$rowDocMau=mysqli_fetch_array($queryDocMau);

//$queryContribuyente=mysqli_query($db, "SELECT * FROM contribuyentes WHERE ContVarIdentidad = '".$rowDocMau['MauIntIdContr']."'") or die(mysqli_error());
//$rowCon=mysqli_fetch_array($queryContribuyente);

//$queryCementerio=mysqli_query($db, "SELECT * FROM cementerios WHERE CemIdCementerio = '".$rowDocMau['MauVarCementerio']."'") or die(mysqli_error());
//$rowCem=mysqli_fetch_array($queryCementerio);

$queryjefe=mysqli_query($db, "SELECT * FROM alcalde WHERE AlVarNombre = '".$rowDocMau['ContVarAlcalde']."'") or die(mysqli_error());
$rowalcalde=mysqli_fetch_array($queryjefe);


 $estavaina=(mysqli_query($db,"SELECT ContVarIDuracion FROM contratos WHERE ConVarNumContrato='".$_GET['codigo']."'"));
 $prueba=mysqli_fetch_array($estavaina);
		if($prueba['ContVarIDuracion']==1)
		 		{
		 			$estavaina1='Un mes';
		 
		 				
		 			}
	else 
		 		 if ($prueba['ContVarIDuracion']==2) {
		 			$estavaina1='Dos meses';
		 		}
		 		else 
		 		 if ($prueba['ContVarIDuracion']==3) {
		 			$estavaina1='Tres meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==4) {
		 			$estavaina1='Cuatro meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==5) {
		 			$estavaina1='Cinco meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==6) {
		 			$estavaina1='Seis meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==7) {
		 			$estavaina1='Siete meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==8) {
		 			$estavaina1='Ocho meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==9) {
		 			$estavaina1='Nueve meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==10) {
		 			$estavaina1='Diez meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==11) {
		 			$estavaina1='Once meses';
		 		}else 
		 		 if ($prueba['ContVarIDuracion']==12) {
		 			$estavaina1='Doce meses';
		 		}


?>
<?php
$hoy = getdate(); 
$fechaFormal = fechaFullFormatoAEs( $rowDocMau['ContDatFechaInicio']);
$fechaformal1 = fechaFullFormatoAEs ($rowDocMau['ContDatFechaFinal']);
$fechaformal2= fechaFormatoFormalAEs ($rowDocMau['ContDatFecha']);
$html = ob_get_clean();
$pago = $rowDocMau['ContDecPagoTotal'];
$N= new EnLetras();
$cambio_a_letra = $N->ValorEnLetras($pago, 'lempiras');







$html= '

<html lang="es">
<head>
	<title>Imprimir Documento</title>
	<!--   Inicio Estilo    -->
	<style type="text/css">
	

html {
padding: 0px;
margin: 0px;
}


@page {
	
	margin: 0px;

        }

body {

padding: 0px;
margin: 0px;
}	

@media print{

}	

		.fondo{
			border-style:solid;
			position: absolute;
            width: 1290px;
            height: auto;
            margin-top: -56px;
            margin-left: -227.5px;
            z-index: -1;
		}

		.div_encabezado{
					width: 770px;
					margin-top: -30px;
                   margin-left: -25px;
	            height: 200px;
             	

		}

		.logo{
			width: 105px;
            height: 105px;
			
			margin-left: 70px;
			margin-top: 45px;
		}

		.circulo{
			width: 100px;
			height: 100px;
			position: absolute;
		}
		.sigua{
			width: 65px;
			height: 65px;
			margin-top: 20px;
			margin-left: 16px;
			position: relative;
		}

		.texto{
			width: 205px;
            height: 105px;
           
            margin-left: 160px;
            margin-top: -109px;
            text-align: center;

		}

		.titulo{
			position: center;
			
		}

		.gobierno{
			font-size: 12px;
			position: center;
		}

		.div_correo{
			

				width: 260px;
            height: 32px;
			
			margin-left: 500px;
			margin-top: -200px;

		}
		.imagen_correo{
			margin-top: 4px;
				width: 25px;
            height: 25px;
		}

		.label_correo{
				font-size: 14px;
				margin-left: 20px;
		}
			.label_correo1{
				font-size: 14px;
				margin-left: 46px;
		}

		.div_ubicacion{
			

				width: 260px;
            height: 50px;
			
			margin-left: 500px;
			margin-top: -10px;
		}
			.div_telefono{
			

				width: 260px;
            height: 32px;
			
			margin-left: 500px;
			margin-top: -10px;
		}

			.div_pagina{
			

				width: 260px;
            height: 32px;
			
			margin-left: 500px;
			margin-top: -5px;
		}

		.imagen_ubicacion{
			margin-top: 8px;
				width: 25px;
            height: 25px;
		}

		.linea{
			border-style: solid;
			margin-left: auto;
			margin-right: auto;
			width: 670px;
			border-width: 0.5px;
			margin-top: -65px;
		}




.etiqueta{
		
			margin-left: 80px;
			width: 670px;
			height: 60px;
			margin-top: -50px;
			text-align: right;
		}


.cuerpo {
		
			text-align: center;
			width: 640px;
		
			margin-top: -25px;
			margin-left: auto;
			margin-right: auto;
			line-height: 1.5em;
			font-size: 18px;

         }

         .linea_firma{
			border-style: solid;
			margin-left: 100px;
			margin-right: auto;
			width: 280px;
			border-width: 0.2px;
			margin-top: 90px;
		}

.linea_firma1{
			border-style: solid;
			margin-left: auto;
			margin-right: 100px;
			width: 280px;
			border-width: 0.2px;
			margin-top: -90px;
		}
		.jefe{
		
			text-align: center;
			margin-left: 70px;
			margin-right: auto;
			width: 350px;
			margin-top: -500px;
		}

		.label_nombre_jefe{
			font-size: 14px;
		}

		.lable_nombre_departamento{
			font-size: 18px;	
		}
	.jefe1{
		
			text-align: center;
			margin-left: auto;
			margin-right: 70px;
			width: 350px;
			margin-top: -500px;
		}

		.label_nombre_jefe1{
			font-size: 14px;
		}

		.lable_nombre_departamento1{
			font-size: 18px;	
		}
		.archivo{
		
			width:150px;
			height:60px;
			margin-left: 35px;
			position: static;
			margin-top: 35px;
		}

	
	</style>
    <!--   Fin Estilo    -->



</head>
<body>
<img class="fondo" src="../images/imagenes_encabezado/encabezado.jpg">
<div class="div_encabezado">
<div class="logo">
	<img class="circulo" src="../images/imagenes_encabezado/correcciones/circulo_correcto.png">
	<img class="sigua" src="../images/imagenes_encabezado/siguatepeque.png">
</div>

<div class="texto">
<br>
	<label class="titulo">MUNICIPALIDAD DE SIGUATEPEQUE</label>
	<br>
	<label class="gobierno" >Gobierno Municipal (2018-2022)</label>
</div>
<div class="div_correo">
<img class="imagen_correo" src="../images/imagenes_encabezado/correcciones/correo_correcto.png">
<label class="label_correo">amsiguatepequeoficial@gmail.com</label>
</div>
<div class="div_ubicacion">
<img class="imagen_ubicacion" src="../images/imagenes_encabezado/ubicacion.png">
<label class="label_correo" >Comayagua, Honduras</label>
<br>
<label class="label_correo1" >Bo. Centro Frente a Iglesia Católica</label>
</div>

<div class="div_telefono">
<img class="imagen_correo" src="../images/imagenes_encabezado/correcciones/telefono_correcto.png">
<label class="label_correo">5042773-0039 / 5042773-0079</label>
</div>
<div class="div_pagina">
<img class="imagen_correo" src="../images/imagenes_encabezado/pagina.png">
<label class="label_correo">municipalidadsiguatepeque.com</label>
</div>

</div>
<div class="linea"></div>
<div class="cuerpo" >
<h2 style="padding-left: 1.8em;"><center>Contrato Laboral</center></h2>
<p align="justify">
Nosotros: <b>'.mb_strtoupper($rowDocMau['ContVarAlcalde'])."</b>, mayor de edad, casado, hondureño, con identidad, " .mb_strtoupper($rowalcalde['AlVarIdentidad']). ", actuando en su condición de Alcalde Municipal, y representante legal de la Alcaldía Municipal de Siguatepeque, Comayagua, con facultades suficientes para poder ejercer toda clase de actos y contratos en representación de la municipalidad, quien adelante se denominara el contratante, por una parte y por la otra, <b><u>" .mb_strtoupper($rowDocMau['ContVarContribuyente'])."</b></u>;  también mayor de edad, Hondureño y con identidad, " .mb_strtoupper($rowDocMau['ContVarIdentidad']).', y de este domicilio, actuando en su condición personal, quien en adelante se denominara el contratista, hemos convenido en celebrar el presente contrato laboral, el cual se regirá por las clausulas siguientes; <b>Primero: </b>objeto del contrato; el presente contrato es como:<b> '.$rowDocMau['ContVarRubro'].'</b>; <b>Segundo;</b> valor y financiamiento del contrato; el valor del presente contrato asciende a la cantidad de '.$cambio_a_letra.' <b>(Lps.'.$rowDocMau['ContDecPagoTotal'].'</b>), que serán financiado con fondos de la alcaldía. <b>Tercero;</b> supervisión; la alcaldía a través de la unidad de medio ambiente, se encargara de vigilar todas las actividades establecidas en este contrato.<br> <b>Cuarto: tiempo de duración del contrato</b>, el tiempo establecido por este contrato es de <b>'.$estavaina1.'</b>, iniciando el '.$fechaFormal.' al '.$fechaformal1.'. <b>Quinto;</b>. El incumplimiento por una de las partes dará por terminado el contrato. Dado en la ciudad de Siguatepeque, Comayagua a los '.$fechaformal2.'.

	


</p>
</div>
<div class="linea_firma">
	
</div>

<div class="jefe">
<label class="label_nombre_jefe"><b> ABG. '.mb_strtoupper($rowDocMau['ContVarAlcalde']).' </b></label>
<br>
<label class="lable_nombre_departamento"><b>Alcalde Municipal</b></label>
</div>

<div class="linea_firma1">
</div>

<div class="jefe1">
<label class="label_nombre_jefe1"><b>'.mb_strtoupper($rowDocMau['ContVarContribuyente']).' </b></label>
<br>
<label class="lable_nombre_departamento1"><b>Contratista</b></label>
</div>









</body>
</html>
';
?>
<?php
$pdf = new Dompdf();

$dompdf = new Dompdf(array('enable_remote' => true));
$dompdf ->load_html($html);
$dompdf ->render();
$dompdf->set_paper("A4", "portrait");
$pdf = $dompdf->output();
$filename= 'Constancia'.$_GET['codigo'].'.pdf';
$dompdf->stream($filename, array("Attachment" => 0));
?>