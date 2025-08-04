<script type="text/javascript">
	document.getElementById("numcontrato").style.border="1px solid #e0e0e0";
	document.getElementById("identidad").style.border="1px solid #e0e0e0";
	document.getElementById("nombre").style.border="1px solid #e0e0e0";
	document.getElementById("tipor").style.border="1px solid #e0e0e0";
	document.getElementById("fechai").style.border="1px solid #e0e0e0";
	document.getElementById("duracion").style.border="1px solid #e0e0e0";
	document.getElementById("fechaf").style.border="1px solid #e0e0e0";
	document.getElementById("pago").style.border="1px solid #e0e0e0";	
</script>
<?php
include("../cn/conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
if (empty($_POST['identidad'])) {
   $errors[] = "Identidad vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("identidad").style.border="2px solid red";
		document.getElementById("identidad").focus();
	</script>
	<?php
} else if (empty($_POST['nombre'])){
	$errors[] = "Nombre vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre").style.border="2px solid red";
		document.getElementById("nombre").focus();
	</script>
	<?php
} else if (empty($_POST['tipor'])){
	$errors[] = "Rubro vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("tipor").style.border="2px solid red";
		document.getElementById("tipor").focus();
	</script>
	<?php
}  else if (empty($_POST['fechai'])){
	$errors[] = "Fecha Inicial vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechai").style.border="2px solid red";
		document.getElementById("fechai").focus();
	</script>
 <?php
} else if (empty($_POST['duracion'])){
	$errors[] = "Duración de contrato vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("duracion").style.border="2px solid red";
		document.getElementById("duracion").focus();
	</script>
 <?php
} else if (empty($_POST['fechaf'])){
	$errors[] = "Observaciones vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("fechaf").style.border="2px solid red";
		document.getElementById("fechaf").focus();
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
	!empty($_POST['tipor']) &&
	!empty($_POST['fechai']) &&
	!empty($_POST['duracion']) &&
	!empty($_POST['fechaf']) &&
	!empty($_POST['pago'])
	
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["identidad"],ENT_QUOTES)));
	$fecha=mysqli_real_escape_string($db,(strip_tags($_POST["fecha"],ENT_QUOTES)));
	$nombre=mysqli_real_escape_string($db,(strip_tags($_POST["nombre"],ENT_QUOTES)));
	$lugar=mysqli_real_escape_string($db,(strip_tags($_POST["tipor"],ENT_QUOTES)));
	$fechai=mysqli_real_escape_string($db,(strip_tags($_POST["fechai"],ENT_QUOTES)));
	$fechaf=mysqli_real_escape_string($db,(strip_tags($_POST["fechaf"],ENT_QUOTES)));
	$tipor=mysqli_real_escape_string($db,(strip_tags($_POST["tipor"],ENT_QUOTES)));
	$duracion=mysqli_real_escape_string($db,(strip_tags($_POST["duracion"],ENT_QUOTES)));
	$pago=mysqli_real_escape_string($db,(strip_tags($_POST["pago"],ENT_QUOTES)));
	//$hora=mysqli_real_escape_string($db,(strip_tags($_POST["hora2"],ENT_QUOTES)));
	$numcontrato=mysqli_real_escape_string($db,(strip_tags($_POST["numcontrato"],ENT_QUOTES)));
	$empleado=mysqli_real_escape_string($db,(strip_tags($_POST["empleado"],ENT_QUOTES)));
	$alcalde=mysqli_real_escape_string($db,(strip_tags($_POST["alcalde"],ENT_QUOTES)));
	$hora = date("H:i:s");
	//$fecha = date("d/m/Y");
	$sql1 = mysqli_query($db,"SELECT count(*) as existe FROM contratos  WHERE ConVarNumContrato='$numcontrato'") or die(mysqli_error());
	$row1 = mysqli_fetch_array($sql1);
	if ($row1['existe'] == 0) {
	//	$query2 = mysqli_query($db,"SELECT codigo FROM escuela WHERE nombre='$escuela'");
	//	$row2 = mysqli_fetch_array($query2);
	//	$escuela2 = $row2['codigo'];
	//	$sql6 = mysqli_query($db,"SELECT count(*) as existe FROM maestros WHERE cuenta='$ncuenta'") or die(mysqli_error());
	//	$row6 = mysqli_fetch_array($sql6);
	//	if ($row6['existe'] == 0) {
	$sql3 = "INSERT INTO contratos (ConVarNumContrato,ContDatFecha,ContDatFechaInicio,ContVarIDuracion,ContDatFechaFinal,ContTimHora,ContVarEmpleado,ContVarRubro,ContVarIdentidad,ContVarContribuyente,ContDecPagoTotal,ContVarAlcalde) VALUES ('".$numcontrato."','".$fecha."','".$fechai."','".$duracion."', '".$fechaf."','".$hora."','".$empleado."','".$tipor."','".$id."','".$nombre."','".$pago."','".$alcalde."' )";
			$query_update3 = mysqli_query($db,$sql3);
			//$sql4 = "INSERT INTO telefono (identidad, telefono, referencia) VALUES ('".$id."','".$ntelefono."','1')";
			//$query_update4 = mysqli_query($db,$sql4);
			//$query_update5 = 0;
			//if ($ntelefonor != '') {
				//$sql5 = "INSERT INTO telefono (identidad, telefono, referencia) VALUES ('".$id."','".$ntelefonor."','2')";
				//$query_update5 = mysqli_query($db,$sql5);
			//}
			if ($query_update3){
				/*if ($query_update4){
					if ($query_update5 != 0){*/
						$messages[] = "Los datos han sido guardados satisfactoriamente.";
					/*} else {
						$messages[] = "Los datos han sido guardados satisfactoriamente. Pero sin número de referencia";
					}
				} else {
					$errors []= "Lo siento algo ha salido mal intenta nuevamente. Error(2)".mysqli_error($db);
				}*/
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente. Error(1)".mysqli_error($db);
			}
		/*} else {
			$errors []= "El numero de cuenta esta registrada a nombre de otro maestro";
		}*/
	} else {
		$errors []= "El número de  registro ya existe, verifique los datos.";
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