<script type="text/javascript">
	document.getElementById("numeroReg").style.border="1px solid #e0e0e0";
	document.getElementById("asuntosReg").style.border="1px solid #e0e0e0";
	document.getElementById("jefeReg").style.border="1px solid #e0e0e0";
	document.getElementById("administradorReg").style.border="1px solid #e0e0e0";
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
if (empty($_POST['numeroReg'])) {
   $errors[] = "Numero de Registro vacío.";
	?>
	<script type="text/javascript">
		document.getElementById("numeroReg").style.border="2px solid red";
	</script>
	<?php
} else if (empty($_POST['fechaReg'])){
	$errors[] = "Fecha vacía.";
} else if (empty($_POST['idReg'])){
	$errors[] = "Empleado vacío.";
} else if (empty($_POST['asuntosReg'])){
	$errors[] = "Asuntos vacíos. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("asuntosReg").style.border="2px solid red";
	</script>
	<?php
} else if (empty($_POST['jefeReg'])){
	$errors[] = "Jefe vacío.";
	?>
	<script type="text/javascript">
		document.getElementById("jefeReg").style.border="2px solid red";
	</script>
	<?php
} else if (empty($_POST['administradorReg'])){
	$errors[] = "Destinatario vacío.";
	?>
	<script type="text/javascript">
		document.getElementById("administradorReg").style.border="2px solid red";
		document.getElementById("administradorReg").focus();
	</script>
	<?php
} else if (
	!empty($_POST['numeroReg']) && 
	!empty($_POST['fechaReg']) &&
	!empty($_POST['idReg']) &&
	!empty($_POST['asuntosReg']) &&
	!empty($_POST['jefeReg']) &&
	!empty($_POST['administradorReg'])
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$numero=mysqli_real_escape_string($db,(strip_tags($_POST["numeroReg"],ENT_QUOTES)));
	date_default_timezone_set('UTC');
    date_default_timezone_set("America/Mexico_City");
    //$hora = strftime("%I:%M:%S %p", strtotime($timestamp));Descomentar en caso de requerir hora
    setlocale(LC_TIME, 'spanish');
    $fecha = mysqli_real_escape_string($db,(strip_tags($_POST["fechaReg"],ENT_QUOTES)));
    $fecha1 = date("Y-m-d");
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["idReg"],ENT_QUOTES)));
	$asuntos=mysqli_real_escape_string($db,(strip_tags($_POST["asuntosReg"],ENT_QUOTES)));
	$jefe=mysqli_real_escape_string($db,(strip_tags($_POST["jefeReg"],ENT_QUOTES)));
	$empleado=mysqli_real_escape_string($db,(strip_tags($_POST["idReg"],ENT_QUOTES)));
	$administrador=mysqli_real_escape_string($db,(strip_tags($_POST["administradorReg"],ENT_QUOTES)));
	
	$sql = "INSERT INTO solicitud (SolVarNumeroSoli, SolVarEmpleado, SolDatFechaAct, SolDatFecha, SolVarAsunto, SolVarJefe, SolVarAdmin) VALUES ('".$numero."','".$id."','".$fecha1."','".$fecha."','".$asuntos."','".$jefe."','".$administrador."')";
	$query_register = mysqli_query($db,$sql);
	
	if ($query_register){
		$messages[] = "Los datos han sido guardados satisfactoriamente.";
	} else {
		$errors []= "Lo siento algo ha salido mal al registrar la solicitud. Por favor intente nuevamente.".mysqli_error($db);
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