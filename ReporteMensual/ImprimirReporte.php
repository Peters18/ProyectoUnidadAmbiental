<?php
 ob_start();
require_once ('../dompdf/autoload.inc.php');

use  Dompdf \ Dompdf ; 
?>
<?php
include('../Cn/conexion.php');
include('../ReporteMensual/util.php');
$tildes = $db->query("SET NAMES 'utf8'");

?>
<?php
$mes=$_GET['mes2'];
$anio=$_GET['anio'];
$reporte = mysqli_query($db,"SELECT ConcVarNumeroCons as Constancia,ConcVarIdentidad as Identidad,ConcVarContribuyente as Contribuyente,ConcDatFecha as Fecha,ConcVarCategoria as Categoria,ConcVarLugar as Lugar, ConcDecPagoTotal as Pago FROM constanciacorte WHERE MONTH(ConcDatFecha)='$mes' and YEAR(ConcDatFecha)='$anio'  UNION SELECT CondVarNumeroCons as Constancia,CondVarIdentidad as Identidad,CondVarContribuyente as Contribuyente,CondDatFecha as Fecha,CondVarCategoria as Categoria,CondVarNegocio as Lugar, CondDecPagoTotal as Pago FROM constanciadesechos WHERE MONTH(CondDatFecha)='$mes' and YEAR(CondDatFecha)='$anio' UNION SELECT ConpVarNumeroCons as Constancia,ConpVarIdentidad as Identidad,ConpVarContribuyente as Contribuyente,ConpDatFecha as Fecha,ConpVarCategoria as Categoria,ConpVarLugar as Lugar, ConpDecPagoTotal as Pago FROM constanciapozo WHERE MONTH(ConpDatFecha)='$mes' and YEAR(ConpDatFecha)='$anio' ORDER BY Constancia asc") or die(mysqli_error());
$suma1=mysqli_query($db,"SELECT SUM(ConcDecPagoTotal) as Suma FROM constanciacorte WHERE MONTH(ConcDatFecha)='$mes' and YEAR(ConcDatFecha)='$anio'");
$suma2=mysqli_query($db,"SELECT SUM(CondDecPagoTotal) as Suma From constanciadesechos WHERE MONTH(CondDatFecha)='$mes' and YEAR(CondDatFecha)='$anio' ");
$suma3=mysqli_query($db," SELECT SUM(ConpDecPagoTotal) as Suma from constanciapozo WHERE MONTH(ConpDatFecha)='$mes' and YEAR(ConpDatFecha)='$anio' ");
// $row=mysqli_fetch_array($suma1);$row2=mysqli_fetch_array($suma2);$row3=mysqli_fetch_array($suma3)
//                    $total = $row['conteo'] + $row2['conteo'] + $row3['conteo']+1;
$row=mysqli_fetch_array($suma1);$row2=mysqli_fetch_array($suma2);$row3=mysqli_fetch_array($suma3);
$total=$row['Suma'] + $row2['Suma'] + $row3['Suma'];

$queryjefe=mysqli_query($db, "SELECT * FROM jefedepto") or die(mysqli_error());
$rowjefe=mysqli_fetch_array($queryjefe);



$queryprincipal=mysqli_fetch_array($reporte);

$fecha = fechaFormatoDocumentoBD($queryprincipal['Fecha']);
$html = ob_get_clean();




$html= '

<html>
<head>
	<title>Imprimir Documento</title>
	<!--   Inicio Estilo    -->
	<style type="text/css">
		body{
			font-family:serif;
		}
		.fondo{
			position: absolute;
            width: 1232.5px;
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
			margin-top: 0px;
		}

		.imagen_ubicacion{
			margin-top: 8px;
				width: 25px;
            height: 25px;
		}

		.linea{
			border-style: solid;
			margin-left: 30px;
			width: 670px;
			border-width: 0.5px;
			margin-top: -65px;
		}

.etiqueta{
			font-size:14px;
			margin-left: 30px;
			width: 670px;
			height: 60px;
			margin-top: -30px;
			text-align: right;
		}


.cuerpo {

			text-align: center;
			width: 640px;
		
			margin-top: auto;
			margin-left: auto;
			margin-right: auto;
			line-height: 1.3em;
			font-size: 10px;

         }

         .linea_firma{
			border-style: solid;
			margin-left: auto;
			margin-right: auto;
			width: 350px;
			border-width: 0.2px;
			margin-top: 80px;
		}

		.jefe{
		
			text-align: center;
			margin-left: auto;
			margin-right: auto;
			width: 450px;
		}

		.label_nombre_jefe{
			font-size: 16px;
		}

		.lable_nombre_departamento{
			font-size: 18px;	
		}

		.archivo{
		
			width:150px;
			height:60px;
			margin-left: 35px;
			position: static;
			margin-top: 25px;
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

<div class="etiqueta">
<label class="municipalidad">MUNICIPALIDAD-002</label>
<br>
<label class="municipalidad">UNIDAD MUNICIPAL AMBIENTAL (UMA)</label>
<br>
<label class="municipalidad">'.$fecha.'</label>
</div>
<div class="cuerpo" >
<h2 style="padding-left: 1.5em;"><center><u><b>Reporte Mensual</b></u></center></h2>
<p align="justify" style="font-size:16px;"><b>INFORME DETALLADO DE ACTIVIDADES DEL MES DE '.$fecha.'</b>.
Sirva el presente para dar a conocer las diferentes actividades que formarón parte de las intervenciones de la unidad de medio ambiente (UMA). Se tiene registro en nuestras bases digitales, copias e impreso  lo siguiente. 
</p><table border="1" cellspacing="0" cellpadding="0"   style="width:600px;margin: auto; position:center;">
	<thead>
		<tr>
		<th><center>N° Registro</center></th>
		<th><center>Fecha</center></th>
		<th><center>Encargado</center></th>
		<th><center>Identidad</center></th>
		<th><center>Detalle</center></th>
		<th><center>Lugar</center></th>
		<th><center>Pago/Lps.</center></th>

		</tr>
	</thead>
	<tbody>
';

$mes=$_GET['mes2'];
$anio=$_GET['anio'];
$reporte = mysqli_query($db,"SELECT ConcVarNumeroCons as Constancia,ConcVarIdentidad as Identidad,ConcVarContribuyente as Contribuyente,ConcDatFecha as Fecha,ConcVarCategoria as Categoria,ConcVarLugar as Lugar, ConcDecPagoTotal as Pago FROM constanciacorte WHERE MONTH(ConcDatFecha)='$mes' and YEAR(ConcDatFecha)='$anio'  UNION SELECT CondVarNumeroCons as Constancia,CondVarIdentidad as Identidad,CondVarContribuyente as Contribuyente,CondDatFecha as Fecha,CondVarCategoria as Categoria,CondVarNegocio as Lugar, CondDecPagoTotal as Pago FROM constanciadesechos WHERE MONTH(CondDatFecha)='$mes' and YEAR(CondDatFecha)='$anio' UNION SELECT ConpVarNumeroCons as Constancia,ConpVarIdentidad as Identidad,ConpVarContribuyente as Contribuyente,ConpDatFecha as Fecha,ConpVarCategoria as Categoria,ConpVarLugar as Lugar, ConpDecPagoTotal as Pago FROM constanciapozo WHERE MONTH(ConpDatFecha)='$mes' and YEAR(ConpDatFecha)='$anio' ORDER BY Constancia asc") or die(mysqli_error());
while($row = mysqli_fetch_array($reporte)){

$fecha=date("d/m/Y",strtotime($row['Fecha']));
	$html .='
	<tr>

	<td><center>'.$row['Constancia'].' </center></td>
	<td><center>'.$fecha.'</center></td>
	<td><center>'.$row['Contribuyente'].'</center></td>
	<td><center>'.$row['Identidad'].'</center></td>
	<td><center>'.$row['Categoria'].'</center></td>
	<td><center>'.$row['Lugar'].'</center></td>
	<td><center>'.$row['Pago'].'</center></td>
	</tr>
	

	';}
	$html .='<tr>
<td colspan="6" style="text-align: right">Total Pago:
</td>
	<td><center>'.$total.'
</center></td>
</tr>';



$html .='
</tbody>
</table>

</div>

<div class="linea_firma">
	
</div>

<div class="jefe">
<label class="label_nombre_jefe"><b> '.mb_strtoupper($rowjefe['JefVarNombre']).' </b></label>
<br>
<label class="lable_nombre_departamento"><b>Jefe Departamento de Unidad Municipal Ambiental</b></label>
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
$dompdf->set_paper("Letter", "portrait");
$dompdf->set_option( 'dpi' , '200' );
$pdf = $dompdf->output();
$filename= 'Reporte Mensual de Constancias.pdf';
$dompdf->stream($filename, array("Attachment" => 0));
?>