<?php
 ob_start();
$_GET['codigo'];



require_once ('../dompdf/autoload.inc.php');

use  Dompdf \ Dompdf ; 
?>
<?php
include('../Cn/conexion.php');
include('../solicitudpago/util.php');
$tildes = $db->query("SET NAMES 'utf8'");
$queryDocMau=mysqli_query($db, "SELECT * FROM solicitudpago WHERE SolpVarNumSol = '".$_GET['codigo']."'") or die(mysqli_error());
$rowDocMau=mysqli_fetch_array($queryDocMau);

//$queryContribuyente=mysqli_query($db, "SELECT * FROM contribuyentes WHERE ContVarIdentidad = '".$rowDocMau['MauIntIdContr']."'") or die(mysqli_error());
//$rowCon=mysqli_fetch_array($queryContribuyente);

//$queryCementerio=mysqli_query($db, "SELECT * FROM cementerios WHERE CemIdCementerio = '".$rowDocMau['MauVarCementerio']."'") or die(mysqli_error());
//$rowCem=mysqli_fetch_array($queryCementerio);

$queryjefe=mysqli_query($db, "SELECT * FROM jefedepto WHERE JefVarNombre = '".$rowDocMau['SolpVarJefe']."'") or die(mysqli_error());
$rowJefe=mysqli_fetch_array($queryjefe);

?>
<?php
$hoy = getdate(); 
$fechaBD = fechaFormatoDocumentoBD ($rowDocMau['SolpDatFecha']);
$fechaFormal = fecha( $rowDocMau['SolpDatFecha']);
$fechainicio = fechasin( $rowDocMau['SolpDatFechai']);
$fechafinal = fechasin( $rowDocMau['SolpDatFechaf']);
$html = ob_get_clean();
$pago = $rowDocMau['SolpDecPago'];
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
			position: absolute;
            width: 1290px;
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

.numerocons{
			margin-left: auto;
			margin-right: auto;
			width: 670px;
			border-width: 0.5px;
			margin-top: -60px;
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
		
			margin-top: auto;
			margin-left: auto;
			margin-right: auto;
			line-height: 1.3em;
			font-size: 19px;

         }

         .linea_firma{
			border-style: solid;
			margin-left: auto;
			margin-right: auto;
			width: 350px;
			border-width: 0px;
			margin-top: 90px;
		}

.para{			
			margin-left: 100px
			margin-right: 100px;
			width: 50px;
			margin-top: 0px;
		
		}
		.letrapara{
			font-size: 18px;
		}

		.admin{
		 			margin-left: 250px;
			
			margin-top: -50px;
			width: 450px;
		
		}
		

		.label_nombre_jefe{
			font-size: 16px;
		}

		.lable_nombre_departamento{
			font-size: 18px;
			margin-left: 0px;	
		}

		.archivo{
		
			width:150px;
			height:60px;
			margin-left: 35px;
			position: static;
			margin-top: 35px;
		}
		.De{			
			margin-left: 100px
			margin-right: 100px;
			width: 50px;
			margin-top: 50px;
		
		}
		.jefe{
		 			margin-left: 250px;
			
			margin-top: -50px;
			width: 450px;
		
		}
         .Asunto{			
			margin-left: 100px
			margin-right: 100px;
			width: 60px;
			margin-top: 50px;
		
		}
		.textoasunto{
		
			margin-left: 250px;
			
			margin-top: -50px;
			width: 450px;
		
		}
		.Fecha{			
			margin-left: 100px
			margin-right: 100px;
			width: 60px;
			margin-top: 50px;
		
		}

	.fechasol{
		 			margin-left: 250px;
			
			margin-top: -50px;
			width: 450px;
		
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

<div class="numerocons">
Solicitud No. '.$rowDocMau['SolpVarNumSol'].' 
</div>

<div class="etiqueta">
<label class="municipalidad">MUNICIPALIDAD DE SIGUATEPEQUE </label>
<br>
<label class="municipalidad">UNIDAD MUNICIPAL AMBIENTAL (UMA)</label>
<br>
<label class="municipalidad">'.$fechaBD.'</label>
</div>

<h2 style="padding-left: 1.8em;"><center>Solicitud</center></h2>
<br> 
<br>
<div class="para">
<label class="letrapara"><b>Para: </b></label>
<br>

</div>

<div class="admin">
<label class="label_nombre_jefe"><b> '.mb_strtoupper($rowDocMau['SolpVarAdmin']).' </b></label>
<br>
<label class="lable_nombre_departamento">Administrador Municipal</label>
</div>

<div class="De">
<label class="letrapara"><b>De: </b></label>
<br>
</div>

<div class="jefe">
<label class="label_nombre_jefe"><b> '.mb_strtoupper($rowDocMau['SolpVarJefe']).' </b></label>
<br>
<label class="lable_nombre_departamento">Jefe de Unidad Ambiental</label>
</div>

<div class="Asunto">
<label class="letrapara">Asunto: </label>
<br>
</div>

<div class="textoasunto">
<label class="label_nombre_jefe"> '.($rowDocMau['SolpIVarAsunto']).' </label>
</div>

<div class="Fecha">
<label class="letrapara">Fecha: </label>
</div>

<div class="fechasol">
<label class="label_nombre_jefe"> '.$fechaFormal.' </label>
</div>
<br>
<br>
<br>
<div class="cuerpo" >
<p align="justify">	
Por este medio me dirijo a usted para solicitarle realizar orden de pago a favor de:<b> '.mb_strtoupper($rowDocMau['SolpVatContri']). "</b>  con Número de Identidad: " .($rowDocMau['SolpVarIdentidad']). ", por un valor de (" .($rowDocMau['SolpDecPago']). " Lps.) $cambio_a_letra. Como pago correspondiente de sus labores del " .$fechainicio.' al '.$fechafinal.'. 

</p>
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
$pdf = $dompdf->output();
$filename= 'Solicitud_No._'.$_GET['codigo'].'.pdf';
$dompdf->stream($filename, array("Attachment" => 0));
?>