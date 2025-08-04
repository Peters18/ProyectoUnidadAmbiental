<?php 

include('../Cn/Conexion.php');

$id=$_POST['id2'];
$evento=mysqli_real_escape_string($db,(strip_tags($_POST['evento2'],ENT_QUOTES)));
$descripcion=mysqli_real_escape_string($db,(strip_tags($_POST['descripcion2'],ENT_QUOTES)));
$lugar=mysqli_real_escape_string($db,(strip_tags($_POST['lugar2'],ENT_QUOTES)));
$recursos=mysqli_real_escape_string($db,(strip_tags($_POST['recursos2'],ENT_QUOTES)));

$actualizar=mysqli_query($db,"UPDATE agenda SET AgeVarEvento='$evento', AgeTextDescripcion='$descripcion', AgeTextLugar='$lugar', AgeTextRecursos='$recursos'  where IdAgenda='$id'")or die(mysqli_error());

 ?>