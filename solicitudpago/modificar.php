<script type="text/javascript">
	document.getElementById("identidad2").style.border="1px solid #e0e0e0";
	document.getElementById("nombre2").style.border="1px solid #e0e0e0";
	document.getElementById("asunto2").style.border="1px solid #e0e0e0";
	document.getElementById("fechai2").style.border="1px solid #e0e0e0";
	document.getElementById("fechaf2").style.border="1px solid #e0e0e0";
	document.getElementById("administrador2").style.border="1px solid #e0e0e0";
	document.getElementById("pago2").style.border="1px solid #e0e0e0";
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
$contar= strlen(str_replace('_', '',$_POST['identidad2']));
if ($contar<15) {
   $errors[] = "Identidad vacía o Incompleta. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("identidad2").style.border="2px solid red";
		document.getElementById("identidad2").focus();
	</script>
	<?php
} else if (empty($_POST['nombre2'])){
	$errors[] = "Nombre vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre2").style.border="2px solid red";
		document.getElementById("nombre2").focus();
	</script>
	<?php
} else if (empty($_POST['asunto2'])){
	$errors[] = "El Asunto está vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("asunto2").style.border="2px solid red";
		document.getElementById("asunto2").focus();
	</script>
	<?php
} else  if (empty($_POST['fechai2'])){
	$errors[] = "La Fecha en la que inició sus labores está vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechai2").style.border="2px solid red";
		document.getElementById("fechai2").focus();
	</script>
	<?php
} else if (empty($_POST['fechaf2'])){
	$errors[] = "Fecha en la que terminó sus labores está vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechaf2").style.border="2px solid red";
		document.getElementById("fechaf2").focus();
	</script>
	<?php
} else if (empty($_POST['pago2'])){
	$errors[] = "Pago vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("pago2").style.border="2px solid red";
		document.getElementById("pago2").focus();
	</script>
	<?php
} else if (empty($_POST['administrador2'])){
	$errors[] = "El Destinarió está vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("administrador2").style.border="2px solid red";
		document.getElementById("administrador2").focus();
	</script>
	<?php
} else if (
	!empty($_POST['identidad2']) && 
	!empty($_POST['nombre2']) &&
	!empty($_POST['asunto2']) &&
	!empty($_POST['fechai2']) &&
	!empty($_POST['fechaf2']) &&
	!empty($_POST['administrador2']) &&
	!empty($_POST['pago2'])
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["identidad2"],ENT_QUOTES)));
	$nombre=mysqli_real_escape_string($db,(strip_tags($_POST["nombre2"],ENT_QUOTES)));
	$asunto=mysqli_real_escape_string($db,(strip_tags($_POST["asunto2"],ENT_QUOTES)));
	$fechai=mysqli_real_escape_string($db,(strip_tags($_POST["fechai2"],ENT_QUOTES)));
	$fechaf=mysqli_real_escape_string($db,(strip_tags($_POST["fechaf2"],ENT_QUOTES)));
	$administrador=mysqli_real_escape_string($db,(strip_tags($_POST["administrador2"],ENT_QUOTES)));
	$pago=mysqli_real_escape_string($db,(strip_tags($_POST["pago2"],ENT_QUOTES)));
	$numsolicitud=mysqli_real_escape_string($db,(strip_tags($_POST["numreg2"],ENT_QUOTES)));
   

	
	

	
		$sql="UPDATE solicitudpago SET SolpVarIdentidad='".$id."', SolpVatContri='".$nombre."', SolpIVarAsunto='".$asunto."', SolpDatFechai='".$fechai."', SolpDatFechaf='".$fechaf."',	SolpDecPago='".$pago."', SolpVarAdmin='".$administrador."' WHERE SolpVarNumSol='".$numsolicitud."'";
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