<?php 
include("../Cn/Conexion.php");
$fechai=mysqli_real_escape_string($db,(strip_tags($_POST['fechainicial'],ENT_QUOTES)));
$evento=mysqli_real_escape_string($db,(strip_tags($_POST['evento'],ENT_QUOTES)));
$descripcion=mysqli_real_escape_string($db,(strip_tags($_POST['descripcion'],ENT_QUOTES)));
$lugar=mysqli_real_escape_string($db,(strip_tags($_POST['lugar'],ENT_QUOTES)));
$recursos=mysqli_real_escape_string($db,(strip_tags($_POST['recursos'],ENT_QUOTES)));
if(empty($_POST['fechafinal'])){
	$fechaf='NULL';
}else{
	$fechaf="'".mysqli_real_escape_string($db,(strip_tags($_POST['fechafinal'],ENT_QUOTES)))."'";
}
	 $tildes = $db->query("SET NAMES 'utf8'");
$guardar=mysqli_query($db,"INSERT INTO agenda(AgeDateFechaInicial,AgeDateFechaFinal,AgeVarEvento,AgeTextDescripcion,AgeTextLugar,AgeTextRecursos
) VALUES('$fechai',$fechaf,'$evento','$descripcion','$lugar','$recursos')")or die(mysqli_error());
 ?>