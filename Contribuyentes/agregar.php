<script type="text/javascript">
	document.getElementById("idA").style.border="1px solid #e0e0e0";
	document.getElementById("nombre1A").style.border="1px solid #e0e0e0";
	document.getElementById("apellido1A").style.border="1px solid #e0e0e0";
	document.getElementById("direccionA").style.border="1px solid #e0e0e0";
	document.getElementById("departamento").style.border="1px solid #e0e0e0";
	document.getElementById("municipio").style.border="1px solid #e0e0e0";
	document.getElementById("estadcivil").style.border="1px solid #e0e0e0";
	document.getElementById("ocupacion").style.border="1px solid #e0e0e0";
	var id=document.getElementById('idA').value;
    var contarcarac = id.split("_");
    var contar=contarcarac.length;
</script>
<?php
include("../cn/conexion.php");

$tildes = $db->query("SET NAMES 'utf8'");
$pru=strlen(str_replace('_','',$_POST['idA']));

if ($pru<15) {
   $errors[] = "Identidad vacía ó Incompleta. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("idA").style.border="2px solid red";
		document.getElementById("idA").focus();
	</script>
	<?php
} else if (empty($_POST['nombre1A'])){
	$errors[] = "Primer nombre vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre1A").style.border="2px solid red";
		document.getElementById("nombre1A").focus();
	</script>
	<?php
} else if (empty($_POST['apellido1A'])){
	$errors[] = "Primer apellido vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("apellido1A").style.border="2px solid red";
		document.getElementById("apellido1A").focus();
	</script>
	<?php
} else if (empty($_POST['direccionA'])){
	$errors[] = "Dirección vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("direccionA").style.border="2px solid red";
		document.getElementById("direccionA").focus();
	</script>
	<?php
} else if (empty($_POST['departamento'])){
	$errors[] = "Departamento vacio. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("departamento").style.border="2px solid red";
		document.getElementById("ntelefonoA").focus();
	</script>
	<?php
} else if (empty($_POST['municipio'])){
	$errors[] = "Municipio vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("municipio").style.border="2px solid red";
		document.getElementById("municipio").focus();
	</script>

	<?php
} else if (empty($_POST['ocupacion'])){
	$errors[] = "Ocupacion vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("ocupacion").style.border="2px solid red";
		document.getElementById("ocupacion").focus();
	</script>
	<?php
} else if (empty($_POST['estadcivil'])){
	$errors[] = "Estado Civil Vacio.";
} else if (
	!empty($_POST['idA']) && 
	!empty($_POST['nombre1A']) &&
	!empty($_POST['apellido1A']) &&
	!empty($_POST['direccionA']) &&
	!empty($_POST['departamento']) &&
	!empty($_POST['municipio']) &&
	!empty($_POST['estadcivil']) &&
	!empty($_POST['ocupacion'])
	
){


	// escaping, additionally removing everything that could be (html/javascript-) code
	$id=mysqli_real_escape_string($db,(strip_tags($_POST["idA"],ENT_QUOTES)));
	$nombre1=mysqli_real_escape_string($db,(strip_tags($_POST["nombre1A"],ENT_QUOTES)));
	$nombre2=mysqli_real_escape_string($db,(strip_tags($_POST["nombre2A"],ENT_QUOTES)));
	$apellido1=mysqli_real_escape_string($db,(strip_tags($_POST["apellido1A"],ENT_QUOTES)));
	$apellido2=mysqli_real_escape_string($db,(strip_tags($_POST["apellido2A"],ENT_QUOTES)));
	$direccion=mysqli_real_escape_string($db,(strip_tags($_POST["direccionA"],ENT_QUOTES)));
	$ntelefono=mysqli_real_escape_string($db,(strip_tags($_POST["ntelefonoA"],ENT_QUOTES)));
	$estadocivil=mysqli_real_escape_string($db,(strip_tags($_POST["estadcivil"],ENT_QUOTES)));
	$municipio=mysqli_real_escape_string($db,(strip_tags($_POST["municipio"],ENT_QUOTES)));
	$departamento=mysqli_real_escape_string($db,(strip_tags($_POST["departamento"],ENT_QUOTES)));
	$sexo=mysqli_real_escape_string($db,(strip_tags($_POST["sexo"],ENT_QUOTES)));
	$ocupacion=mysqli_real_escape_string($db,(strip_tags($_POST["ocupacion"],ENT_QUOTES)));
	
	$sql1 = mysqli_query($db,"SELECT count(*) as existe FROM contribuyentes WHERE ContVarIdentidad='$id' and ContIntEstado=1" ) or die(mysqli_error());
	$row1 = mysqli_fetch_array($sql1);
	if ($row1['existe'] == 0) {
	
			$sql3 = "INSERT INTO contribuyentes (ContVarIdentidad, ContVarPriNomb,ContVarSegNomb, ContVarPriApel,ContVarSegApel,ContVarSexo,ContVarDireccion, ContVarTel,CantVarMunicipio,ContVarEstCivil,ContVarOcupacion,CantVarDepartamento,ContIntEstado) VALUES ('".$id."','".$nombre1."','".$nombre2."', '".$apellido1."','".$apellido2."','".$sexo."','".$direccion."','".$ntelefono."','".$municipio."','".$estadocivil."','".$ocupacion."','".$departamento."', 1)";
			$query_update3 = mysqli_query($db,$sql3);
			
			if ($query_update3){
				
						$messages[] = "Los datos han sido guardados satisfactoriamente.";
				
			} else{
				$errors []= "Lo siento algo ha salido mal intenta nuevamente. Error(1)".mysqli_error($db);
			}
		
	} else {
		$errors []= "El número de indentidad ya existe, verifique los datos.";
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