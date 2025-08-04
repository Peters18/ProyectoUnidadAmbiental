<script type="text/javascript">
	document.getElementById("identidad1").style.border="1px solid #e0e0e0";
	document.getElementById("nombre1").style.border="1px solid #e0e0e0";
	document.getElementById("tipor1").style.border="1px solid #e0e0e0";
	document.getElementById("fechai1").style.border="1px solid #e0e0e0";
	document.getElementById("duracion1").style.border="1px solid #e0e0e0";
	document.getElementById("fechaf1").style.border="1px solid #e0e0e0";
	document.getElementById("pago1").style.border="1px solid #e0e0e0";	
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
if (empty($_POST['identidad1'])) {
   $errors[] = "Identidad vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("identidad1").style.border="2px solid red";
		document.getElementById("identidad1").focus();
	</script>
	<?php
} else if (empty($_POST['nombre1'])){
	$errors[] = "Nombre vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre1").style.border="2px solid red";
		document.getElementById("nombre1").focus();
	</script>
	<?php
} else if (empty($_POST['tipor1'])){
	$errors[] = "Rubro vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("tipor1").style.border="2px solid red";
		document.getElementById("tipor1").focus();
	</script>
	<?php
}  else if (empty($_POST['fechai1'])){
	$errors[] = "Fecha Inicial vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechai1").style.border="2px solid red";
		document.getElementById("fechai1").focus();
	</script>
 <?php
} else if (empty($_POST['duracion1'])){
	$errors[] = "Duración de contrato vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("duracion1").style.border="2px solid red";
		document.getElementById("duracion1").focus();
	</script>
 <?php
} else if (empty($_POST['fechaf1'])){
	$errors[] = "Observaciones vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechaf1").style.border="2px solid red";
		document.getElementById("fechaf1").focus();
	</script>
<?php
} else if (empty($_POST['pago1'])){
	$errors[] = "Pago vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("pago1").style.border="2px solid red";
		document.getElementById("pago1").focus();
	</script>

	<?php

 
} else if (
	!empty($_POST['identidad1']) && 
	!empty($_POST['nombre1']) &&
	!empty($_POST['tipor1']) &&
	!empty($_POST['fechai1']) &&
	!empty($_POST['duracion1']) &&
	!empty($_POST['fechaf1']) &&
	!empty($_POST['pago1'])
	
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$numcontrato=mysqli_real_escape_string($db,(strip_tags($_POST["numcontrato1"],ENT_QUOTES)));
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["identidad1"],ENT_QUOTES)));
	$nombre=mysqli_real_escape_string($db,(strip_tags($_POST["nombre1"],ENT_QUOTES)));
	$lugar=mysqli_real_escape_string($db,(strip_tags($_POST["tipor1"],ENT_QUOTES)));
	$fechai=mysqli_real_escape_string($db,(strip_tags($_POST["fechai1"],ENT_QUOTES)));
	$fechaf=mysqli_real_escape_string($db,(strip_tags($_POST["fechaf1"],ENT_QUOTES)));
	$tipor=mysqli_real_escape_string($db,(strip_tags($_POST["tipor1"],ENT_QUOTES)));
	$duracion=mysqli_real_escape_string($db,(strip_tags($_POST["duracion1"],ENT_QUOTES)));
	$pago=mysqli_real_escape_string($db,(strip_tags($_POST["pago1"],ENT_QUOTES)));
	//$hora=mysqli_real_escape_string($db,(strip_tags($_POST["hora2"],ENT_QUOTES)));
	
	
	

	
		$sql="UPDATE contratos SET ContVarIdentidad='".$id."', ContVarContribuyente='".$nombre."', ContVarRubro='".$tipor."', ContDatFechaInicio='".$fechai."', ContVarIDuracion='".$duracion."',	ContDatFechaFinal='".$fechaf."', ContDecPagoTotal='".$pago."' WHERE ConVarNumContrato='".$numcontrato."'";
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