<script type="text/javascript">
	document.getElementById("numeroEd").style.border="1px solid #e0e0e0";
	document.getElementById("asuntosEd").style.border="1px solid #e0e0e0";
	document.getElementById("jefeEd").style.border="1px solid #e0e0e0";
	document.getElementById("administradorEd").style.border="1px solid #e0e0e0";	
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
if (empty($_POST['numeroEd'])) {
   $errors[] = "Numero de Registro vacío.";
	?>
	<script type="text/javascript">
		document.getElementById("numeroEd").style.border="2px solid red";
	</script>
	<?php
} else if (empty($_POST['idEd'])){
	$errors[] = "Empleado vacío.";
} else if (empty($_POST['asuntosEd'])){
	$errors[] = "Asuntos vacíos. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("asuntosEd").style.border="2px solid red";
		document.getElementById("asuntosEd").focus();
	</script>
	<?php
} else if (empty($_POST['jefeEd'])){
	$errors[] = "Jefe vacío.";
	?>
	<script type="text/javascript">
		document.getElementById("jefeEd").style.border="2px solid red";
	</script>
	<?php
} else if (empty($_POST['administradorEd'])){
	$errors[] = "Administrador vacío.";
	?>
	<script type="text/javascript">
		document.getElementById("administradorEd").style.border="2px solid red";
	</script>
	<?php
} else if (
	!empty($_POST['numeroEd']) && 
	!empty($_POST['idEd']) &&
	!empty($_POST['asuntosEd']) &&
	!empty($_POST['jefeEd']) &&
	!empty($_POST['administradorEd'])
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$numero=mysqli_real_escape_string($db,(strip_tags($_POST["numeroEd"],ENT_QUOTES)));
	$fecha=mysqli_real_escape_string($db,(strip_tags($_POST["fechaEd"],ENT_QUOTES)));
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["idEd"],ENT_QUOTES)));
	$asuntos=mysqli_real_escape_string($db,(strip_tags($_POST["asuntosEd"],ENT_QUOTES)));
	$jefe=mysqli_real_escape_string($db,(strip_tags($_POST["jefeEd"],ENT_QUOTES)));
	$administrador=mysqli_real_escape_string($db,(strip_tags($_POST["administradorEd"],ENT_QUOTES)));

	$sql="UPDATE solicitud SET SolVarAsunto='".$asuntos."' WHERE SolVarNumeroSoli='".$numero."'";
	$query_update = mysqli_query($db,$sql);
	if ($query_update){
		$messages[] = "Los datos han sido actualizados satisfactoriamente.";
	} else {
		$errors []= "Lo siento algo ha salido mal intenta nuevamente.".mysqli_error($db);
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