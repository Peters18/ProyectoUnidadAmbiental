<script type="text/javascript">
	document.getElementById("numconstancia").style.border="1px solid #e0e0e0";
	document.getElementById("fecha").style.border="1px solid #e0e0e0";
	document.getElementById("identidad").style.border="1px solid #e0e0e0";
	document.getElementById("nombre").style.border="1px solid #e0e0e0";
	document.getElementById("lugar").style.border="1px solid #e0e0e0";
	document.getElementById("categoria").style.border="1px solid #e0e0e0";
	document.getElementById("tipoa").style.border="1px solid #e0e0e0";
	document.getElementById("cantidad").style.border="1px solid #e0e0e0";
	document.getElementById("observaciones").style.border="1px solid #e0e0e0";
	document.getElementById("recomendacion").style.border="1px solid #e0e0e0";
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
} else if (empty($_POST['lugar'])){
	$errors[] = "Lugar vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("lugar").style.border="2px solid red";
		document.getElementById("lugar").focus();
	</script>
	<?php
} else if ($_POST['categoria']=='Seleccione categoria'){
	$errors[] = "Por favor eliga una Categoría";
	?>
	<script type="text/javascript">
		document.getElementById("categoria").style.border="2px solid red";
		document.getElementById("categoria").focus();

	</script>
	<?php
} else if (empty($_POST['tipoa'])){
	$errors[] = "Tipo de Arbol vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("tipoa").style.border="2px solid red";
		document.getElementById("tipoa").focus();
	</script>
 <?php
} else if (empty($_POST['cantidad'])){
	$errors[] = "Cantidad vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("cantidad").style.border="2px solid red";
		document.getElementById("cantidad").focus();
	</script>
 <?php
} else if (empty($_POST['observaciones'])){
	$errors[] = "Observaciones vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("observaciones").style.border="2px solid red";
		document.getElementById("observaciones").focus();
	</script>
<?php
} else if (empty($_POST['recomendacion'])){
	$errors[] = "Recomendaciones vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("recomendacion").style.border="2px solid red";
		document.getElementById("recomendacion").focus();
	</script>
<?php
}  else if (
	!empty($_POST['identidad']) && 
	!empty($_POST['nombre']) &&
	!empty($_POST['lugar']) &&
	!empty($_POST['categoria']) &&
	!empty($_POST['tipoa']) &&
	!empty($_POST['cantidad']) &&
	!empty($_POST['observaciones']) &&
	!empty($_POST['recomendacion']) 
	
	
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["identidad"],ENT_QUOTES)));
	$nombre=mysqli_real_escape_string($db,(strip_tags($_POST["nombre"],ENT_QUOTES)));
	$lugar=mysqli_real_escape_string($db,(strip_tags($_POST["lugar"],ENT_QUOTES)));
	$categoria=mysqli_real_escape_string($db,(strip_tags($_POST["categoria"],ENT_QUOTES)));
	$tipoa=mysqli_real_escape_string($db,(strip_tags($_POST["tipoa"],ENT_QUOTES)));
	$cantidad=mysqli_real_escape_string($db,(strip_tags($_POST["cantidad"],ENT_QUOTES)));
	$observaciones=mysqli_real_escape_string($db,(strip_tags($_POST["observaciones"],ENT_QUOTES)));
	$recomendacion=mysqli_real_escape_string($db,(strip_tags($_POST["recomendacion"],ENT_QUOTES)));
	$pago=mysqli_real_escape_string($db,(strip_tags($_POST["pago"],ENT_QUOTES)));
	//$hora=mysqli_real_escape_string($db,(strip_tags($_POST["hora2"],ENT_QUOTES)));
	$numconstancia=mysqli_real_escape_string($db,(strip_tags($_POST["numconstancia"],ENT_QUOTES)));
	$fecha=mysqli_real_escape_string($db,(strip_tags($_POST["fecha"],ENT_QUOTES)));
	$empleado=mysqli_real_escape_string($db,(strip_tags($_POST["empleado"],ENT_QUOTES)));
	$hora = date("H:i:s");
	$jefe=mysqli_real_escape_string($db,(strip_tags($_POST["jefe"],ENT_QUOTES)));
	//$fecha = date("d/m/Y");
	$sql1 = mysqli_query($db,"SELECT count(*) as existe FROM constanciacorte  WHERE ConcVarNumeroCons='$numconstancia'") or die(mysqli_error());
	$row1 = mysqli_fetch_array($sql1);
	if ($row1['existe'] == 0) {
	
	$sql3 = "INSERT INTO constanciacorte (ConcVarNumeroCons,ConcVarEmpleado,ConcDatFecha,ConcTimHora,ConcVarIdentidad,ConcVarContribuyente,ConcVarLugar,ConcVarCategoria,ConcVarTipoArbol,ConcVarCantidadAr,ConcVarInspeccion,ConcVarRecomendaciones,ConcDecPagoTotal,JefcVarNombre) VALUES ('".$numconstancia."','".$empleado."','".$fecha."', '".$hora."','".$id."','".$nombre."','".$lugar."','".$categoria."','".$tipoa."','".$cantidad."','".$observaciones."','".$recomendacion."','".$pago."','".$jefe."' )";
			$query_update3 = mysqli_query($db,$sql3);
			if ($query_update3){
				
						$messages[] = "Los datos han sido guardados satisfactoriamente.";
			
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente. Error(1)".mysqli_error($db);
			}
	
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