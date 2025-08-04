<script type="text/javascript">
	document.getElementById("identidad").style.border="1px solid #e0e0e0";
	document.getElementById("nombre").style.border="1px solid #e0e0e0";
	document.getElementById("asunto").style.border="1px solid #e0e0e0";
	document.getElementById("fechai").style.border="1px solid #e0e0e0";
	document.getElementById("fechaf").style.border="1px solid #e0e0e0";
	document.getElementById("administradorReg").style.border="1px solid #e0e0e0";
	document.getElementById("pago").style.border="1px solid #e0e0e0";

	
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
$contar= strlen(str_replace('_', '',$_POST['identidad']));
if ($contar<15) {
   $errors[] = "Identidad vacía o Incompleta. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("identidad").style.border="2px solid red";
		document.getElementById("identidad").focus();
	</script>
	<?php
} else if (empty($_POST['nombre'])){
	$errors[] = "Nombre vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre").style.border="2px solid red";
		document.getElementById("nombre").focus();
	</script>
	<?php
} else if (empty($_POST['asunto'])){
	$errors[] = "Asunto vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("asunto").style.border="2px solid red";
		document.getElementById("asunto").focus();
	</script>
	<?php

} else if (empty($_POST['fechai'])){
	$errors[] = "La Fecha en la que inició sus labores está vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechai").style.border="2px solid red";
		document.getElementById("fechai").focus();
	</script>
 <?php
} else if (empty($_POST['fechaf'])){
	$errors[] = "La Fecha En la que termino sus labores está vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechaf").style.border="2px solid red";
		document.getElementById("fechaf").focus();
	</script>
 <?php
} else if (empty($_POST['administradorReg'])){
	$errors[] = "Destinatario vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("administradorReg").style.border="2px solid red";
		document.getElementById("administradorReg").focus();
	</script>
<?php
} else if (empty($_POST['pago'])){
	$errors[] = "Pago vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("pago").style.border="2px solid red";
		document.getElementById("pago").focus();
	</script>

	<?php

 
} else if (
	!empty($_POST['identidad']) && 
	!empty($_POST['nombre']) &&
	!empty($_POST['asunto']) &&
	!empty($_POST['fechai']) &&
	!empty($_POST['fechaf']) &&
	!empty($_POST['administradorReg']) &&
	!empty($_POST['pago'])
	
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$numsolicitud=mysqli_real_escape_string($db,(strip_tags($_POST["numeroReg"],ENT_QUOTES)));
	$fecha=date("Y-m-d");
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["identidad"],ENT_QUOTES)));
	$nombre=mysqli_real_escape_string($db,(strip_tags($_POST["nombre"],ENT_QUOTES)));
	$asunto=mysqli_real_escape_string($db,(strip_tags($_POST["asunto"],ENT_QUOTES)));
	$fechai=mysqli_real_escape_string($db,(strip_tags($_POST["fechai"],ENT_QUOTES)));
	$fechaf=mysqli_real_escape_string($db,(strip_tags($_POST["fechaf"],ENT_QUOTES)));
	$pago=mysqli_real_escape_string($db,(strip_tags($_POST["pago"],ENT_QUOTES)));
	$destinatario=mysqli_real_escape_string($db,(strip_tags($_POST["administradorReg"],ENT_QUOTES)));
	$jefe=mysqli_real_escape_string($db,(strip_tags($_POST["jefeReg"],ENT_QUOTES)));
	$empleado=mysqli_real_escape_string($db,(strip_tags($_POST["empleado"],ENT_QUOTES)));
	
	
	$sql = "INSERT INTO solicitudpago (SolpVarNumSol,SolpDatFecha,SolpDatFechai,SolpDatFechaf,SolpVarIdentidad,SolpVatContri,SolpIVarAsunto,SolpDecPago,SolpVarJefe,SolpVarAdmin,SolpVarEmp) VALUES ('".$numsolicitud."','".$fecha."','".$fechai."', '".$fechaf."','".$id."','".$nombre."','".$asunto."','".$pago."','".$jefe."','".$destinatario."','".$empleado."' )";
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