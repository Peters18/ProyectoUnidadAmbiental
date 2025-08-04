<?php
 ob_start();
$_GET['codigo'];



require_once ('../dompdf/autoload.inc.php');

use  Dompdf \ Dompdf ; 
?>
<?php
include('../Cn/conexion.php');
include('../Constanciacorte/util.php');
$tildes = $db->query("SET NAMES 'utf8'");
$queryDocMau=mysqli_query($db, "SELECT * FROM constanciacorte WHERE ConcVarNumeroCons = '".$_GET['codigo']."'") or die(mysqli_error());
$rowDocMau=mysqli_fetch_array($queryDocMau);

//$queryContribuyente=mysqli_query($db, "SELECT * FROM contribuyentes WHERE ContVarIdentidad = '".$rowDocMau['MauIntIdContr']."'") or die(mysqli_error());
//$rowCon=mysqli_fetch_array($queryContribuyente);

//$queryCementerio=mysqli_query($db, "SELECT * FROM cementerios WHERE CemIdCementerio = '".$rowDocMau['MauVarCementerio']."'") or die(mysqli_error());
//$rowCem=mysqli_fetch_array($queryCementerio);

$queryjefe=mysqli_query($db, "SELECT * FROM jefedepto WHERE JefVarNombre = '".$rowDocMau['JefcVarNombre']."'") or die(mysqli_error());
$rowJefe=mysqli_fetch_array($queryjefe);

?>
<?php
$hoy = getdate(); 
$fechaBD = fechaFormatoDocumentoBD ($rowDocMau['ConcDatFecha']);
$fechaFormal = fechaFormatoFormalAEs( $rowDocMau['ConcDatFecha']);
$html = ob_get_clean();
$pago = $rowDocMau['ConcDecPagoTotal'];
$N= new EnLetras();
$cambio_a_letra = $N->ValorEnLetras($pago, 'lempiras');
$replace=$rowDocMau['ConcVarRecomendaciones'];
$replace=str_replace("-","<br>-",$replace);
$replace1=$rowDocMau['ConcVarInspeccion'];
$replace1=str_replace("-","<br>-",$replace1);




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
		
			margin-top: -25px;
			margin-left: auto;
			margin-right: auto;
			line-height: 1.3em;
			font-size: 18px;

         }

         .linea_firma{
			border-style: solid;
			margin-left: auto;
			margin-right: auto;
			width: 350px;
			border-width: 0.2px;
			margin-top: 90px;
		}

		.jefe{
		
			text-align: center;
			margin-left: auto;
			margin-right: auto;
			width: 450px;
			margin-top: -500px;
		}

		.label_nombre_jefe{
			font-size: 16px;
		}

		.lable_nombre_departamento{
			font-size: 18px;	
		}
		.lable_nombre_departamento1{
			margin-left: 250px
			margin-right: 250px;
			width: 60px;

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

<div class="numerocons">
No. '.$rowDocMau['ConcVarNumeroCons'].' 
</div>

<div class="etiqueta">
<label class="municipalidad">MUNICIPALIDAD DE SIGUATEPEQUE </label>
<br>
<label class="municipalidad">UNIDAD MUNICIPAL AMBIENTAL (UAM)</label>
<br>
<label class="municipalidad">'.$fechaBD.'</label>
</div>
<div class="cuerpo" >
<h2 style="padding-left: 1.8em;"><center>CONSTANCIA AMBIENTAL</center></h2>
<p align="justify">El Suscrito Jefe de la Unidad Municipal Ambiental de la Ciudad de Siguatepeque por este medio. 
<br><label class="lable_nombre_departamento1"> <b>HACE CONSTAR:</b> </label>
<br>
<br> Que se ha presentado a esta oficina <b> EL SEÑOR(A): '.mb_strtoupper($rowDocMau['ConcVarContribuyente']). " con Número de Identidad: " .mb_strtoupper($rowDocMau['ConcVarIdentidad']). "</b>, Solicitando Constancia para corte de " .mb_strtoupper($rowDocMau['ConcVarCantidadAr']). " Árbol(es) de Tipo: " .mb_strtoupper($rowDocMau['ConcVarTipoArbol']).', Ubicado en: '.$rowDocMau['ConcVarLugar'].'. 
	<br><br>
	<b>Después de realizar Inspección se observó lo siguiente:</b>
	'.$replace1.'
	<br>
	<br>
	Por tanto esta oficina determina que el árbol y/o árboles pueden ser cortados para el uso que el propietario desee.
	<br>
	<br>
	<b>Recomendaciones: </b>
	
'.$replace.'
<br>
<br>
<b>Nota: </b>
<br>
-Esta oficina no se hace responsable por daños ocasionados al momento de que realicen el corte del árbol.
	<br>
	<br>
	Extendida en la ciudad de Siguatepeque, Departamento De Comayagua a los '.$fechaFormal.'.

</p>
</div>
<div class="linea_firma">
	
</div>

<div class="jefe">
<label class="label_nombre_jefe"><b> '.mb_strtoupper($rowDocMau['JefcVarNombre']).' </b></label>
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
$pdf = $dompdf->output();
$filename= 'Constancia_Corte_'.$_GET['codigo'].'.pdf';
$dompdf->stream($filename, array("Attachment" => 0));
?>