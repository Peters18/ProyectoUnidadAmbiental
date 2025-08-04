<script type="text/javascript">
	document.getElementById("identidad1").style.border="1px solid #e0e0e0";
	document.getElementById("nombre1").style.border="1px solid #e0e0e0";
	document.getElementById("lugar1").style.border="1px solid #e0e0e0";
	document.getElementById("categoria1").style.border="1px solid #e0e0e0";
	document.getElementById("tipoa1").style.border="1px solid #e0e0e0";
	document.getElementById("cantidad1").style.border="1px solid #e0e0e0";
	document.getElementById("recomendacion1").style.border="1px solid #e0e0e0";
	document.getElementById("observaciones1").style.border="1px solid #e0e0e0";
	document.getElementById("pago1").style.border="1px solid #e0e0e0";
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
if (empty($_POST['identidad1'])) {
   $errors[] = "ID vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("identidad1").style.border="2px solid red";
		document.getElementById("identidad1").focus();
	</script>
	<?php
} else if (empty($_POST['nombre1'])){
	$errors[] = "Nombre vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre1").style.border="2px solid red";
		document.getElementById("nombre1").focus();
	</script>
	<?php
} else if (empty($_POST['lugar1'])){
	$errors[] = "Lugar vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("lugar1").style.border="2px solid red";
		document.getElementById("lugar1").focus();
	</script>
	<?php
}  else if (empty($_POST['observaciones1'])){
	$errors[] = "Observaciones vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("observaciones1").style.border="2px solid red";
		document.getElementById("observaciones1").focus();
	</script>
	<?php
}   else if (empty($_POST['pago1'])){
	$errors[] = "Monto vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("pago1").style.border="2px solid red";
		document.getElementById("pago1").focus();
	</script>
	<?php

} else if (
	!empty($_POST['identidad1']) && 
	!empty($_POST['nombre1']) &&
	!empty($_POST['lugar1']) &&
	!empty($_POST['categoria1']) &&
	!empty($_POST['observaciones1']) &&
	!empty($_POST['pago1'])
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["identidad1"],ENT_QUOTES)));
	$nombre=mysqli_real_escape_string($db,(strip_tags($_POST["nombre1"],ENT_QUOTES)));
	$lugar=mysqli_real_escape_string($db,(strip_tags($_POST["lugar1"],ENT_QUOTES)));
	$observaciones=mysqli_real_escape_string($db,(strip_tags($_POST["observaciones1"],ENT_QUOTES)));
	$pago=mysqli_real_escape_string($db,(strip_tags($_POST["pago1"],ENT_QUOTES)));
	$numconstancia=mysqli_real_escape_string($db,(strip_tags($_POST["numconstancia1"],ENT_QUOTES)));
	 $foto=$_FILES["foto"];
    $fotoc=$_POST["fotoc1"];

	$foto=$_FILES["foto"];
	$fotoc1=$_POST['fotoc1'];
	
	$nombre_imagen = $foto["name"];
    $tipo = $foto["type"];
    $ruta_provisional = $foto["tmp_name"];
    $carpeta = "fotos/";
        if($foto["name"]==""){
        	$src=$fotoc1;
        	}else{
        $src = $carpeta.$nombre_imagen;
 
        move_uploaded_file($ruta_provisional, $src);
}
	
	

	
		$sql="UPDATE constanciapozo SET ConpVarIdentidad='".$id."', ConpVarContribuyente='".$nombre."', ConpVarLugar='".$lugar."',ConpVarInspeccion='".$observaciones."', ConpDecPagoTotal='".$pago."',ConpTextImagen='".$src."' WHERE ConpVarNumeroCons='".$numconstancia."'";
		$query_update = mysqli_query($db,$sql);
		
		
		
			if ($query_update){
				
						$messages[] = "Los datos han sido modificados satisfactoriamente.";
					
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente. Error(1)".mysqli_error($db);
			}
		
} else {
	$errors []= "Error desconocido.";
}
if (isset($errors)){	
	?>
	<div class="alert alert-danger" role="alert">
		<button type="button" class="close" data-dismiss="alert">&times;</button>
		<strong>Error!</strong> 
		<?php
		foreach ($errors as $error) {
			echo $error;
		}
		?>
	</div>
	<?php
}
if (isset($messages)){		
	?>
	<div class="alert alert-success" role="alert">
		<button type="button" class="close" data-dismiss="alert">&times;</button>
		<strong>¡Bien hecho!</strong>
		<?php
		foreach ($messages as $message) {
			echo $message;
		}
		?>
	</div>
	<?php
}

?> 