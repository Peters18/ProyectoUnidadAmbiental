<script type="text/javascript">
	document.getElementById("id").style.border="1px solid #e0e0e0";
	document.getElementById("nombre1").style.border="1px solid #e0e0e0";
	document.getElementById("apellido1").style.border="1px solid #e0e0e0";
	document.getElementById("direccion1").style.border="1px solid #e0e0e0";
	document.getElementById("departamento1").style.border="1px solid #e0e0e0";
	document.getElementById("municipio1").style.border="1px solid #e0e0e0";
	document.getElementById("estadocivil1").style.border="1px solid #e0e0e0";
	document.getElementById("ocupacion1").style.border="1px solid #e0e0e0";
</script>
<?php
include("../cn/conexion.php");
if (empty($_POST['id'])) {
   	$errors[] = "identidad vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("id").style.border="2px solid red";
		document.getElementById("id").focus();
	</script>
	<?php
} else if (empty($_POST['nombre1'])){
	$errors[] = "Primer nombre vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("nombre1").style.border="2px solid red";
		document.getElementById("nombre1").focus();
	</script>
	<?php
} else if (empty($_POST['apellido1'])){
	$errors[] = "Primer apellido vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("apellido1").style.border="2px solid red";
		document.getElementById("apellido1").focus();
	</script>
	<?php
} else if (empty($_POST['direccion1'])){
	$errors[] = "Dirección vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("direccion1").style.border="2px solid red";
		document.getElementById("direccion1").focus();
	</script>
	<?php
} else if (empty($_POST['departamento1'])){
	$errors[] = "Departamento vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("departamento1").style.border="2px solid red";
		document.getElementById("departamento1").focus();
	</script>
	<?php
} else if (empty($_POST['municipio1'])){
	$errors[] = "Municipio vacío. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("municipio1").style.border="2px solid red";
		document.getElementById("municipio1").focus();
	</script>
	<?php
} else if (empty($_POST['ocupacion1'])){
	$errors[] = "Ocupacion vacía. Por favor llene los datos requeridos";
	?>
	<script type="text/javascript">
		document.getElementById("ocupacion1").style.border="2px solid red";
		document.getElementById("ocupacion1").focus();
	</script>
	
	<?php
} else if (empty($_POST['estadocivil1'])){
	$errors[] = "Estado Civil Vacio.";
} else if (
	!empty($_POST['id']) && 
	!empty($_POST['nombre1']) &&
	!empty($_POST['apellido1']) &&
	!empty($_POST['direccion1']) &&
	!empty($_POST['departamento1']) &&
	!empty($_POST['municipio1']) &&
	!empty($_POST['estadocivil1']) &&
	!empty($_POST['ocupacion1'])
	
){
	// escaping, additionally removing everything that could be (html/javascript-) code
	$codigo=$_POST['codigo'];
$id=mysqli_real_escape_string($db,(strip_tags($_POST["id"],ENT_QUOTES)));
	$nombre1=mysqli_real_escape_string($db,(strip_tags($_POST["nombre1"],ENT_QUOTES)));
	$nombre2=mysqli_real_escape_string($db,(strip_tags($_POST["nombre2"],ENT_QUOTES)));
	$apellido1=mysqli_real_escape_string($db,(strip_tags($_POST["apellido1"],ENT_QUOTES)));
	$apellido2=mysqli_real_escape_string($db,(strip_tags($_POST["apellido2"],ENT_QUOTES)));
	$direccion1=mysqli_real_escape_string($db,(strip_tags($_POST["direccion1"],ENT_QUOTES)));
	$ntelefono1=mysqli_real_escape_string($db,(strip_tags($_POST["ntelefono1"],ENT_QUOTES)));
	$estadocivil1=mysqli_real_escape_string($db,(strip_tags($_POST["estadocivil1"],ENT_QUOTES)));
	$municipio1=mysqli_real_escape_string($db,(strip_tags($_POST["municipio1"],ENT_QUOTES)));
	$departamento1=mysqli_real_escape_string($db,(strip_tags($_POST["departamento1"],ENT_QUOTES)));
	$sexo1=mysqli_real_escape_string($db,(strip_tags($_POST["sexo1"],ENT_QUOTES)));
	$ocupacion1=mysqli_real_escape_string($db,(strip_tags($_POST["ocupacion1"],ENT_QUOTES)));

	$query6 = mysqli_query($db,"SELECT * FROM contribuyentes where ContIdContador ='$codigo'");
	;
	if ($row6 = mysqli_fetch_array($query6)) {
			$querysa = mysqli_query($db,"SELECT count(*) AS conteo FROM contribuyentes where ContVarIdentidad ='$id'");
			$xd=mysqli_fetch_array($querysa);
			if($xd['conteo'] != 0){
				$id=$row6['ContVarIdentidad'];
				$errors []= "Alerta El numero de identidad ya esta registrada, dicho campo no se modificará";
} 
else{

	}
		$sql="UPDATE contribuyentes SET ContVarIdentidad='".$id."', ContVarPriNomb='".$nombre1."', ContVarSegNomb='".$nombre2."', ContVarPriApel='".$apellido1."', ContVarSegApel='".$apellido2."',	ContVarDireccion='".$direccion1."', 	ContVarSexo='".$sexo1."', ContVarTel='".$ntelefono1."', CantVarMunicipio='".$municipio1."', ContVarEstCivil='".$estadocivil1."' , ContVarOcupacion='".$ocupacion1."' , CantVarDepartamento='".$departamento1."' WHERE ContIdContador='".$codigo."'";
		$query_update = mysqli_query($db,$sql);

		if ($query_update){
			
					$messages[] = "Los datos han sido actualizados satisfactoriamente.";
			
		} else{
			$errors []= "Lo siento algo ha salido mal intenta nuevamente. ERR(1) ".mysqli_error($db);
		}
	} else {
		$errors []= "El numero de cuenta esta registrada a nombre de otro Vato";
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