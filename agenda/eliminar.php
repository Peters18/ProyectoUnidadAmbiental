<?php 
$id=$_POST['id2'];
$fechai=$_POST['fechainicial'];
$fechaf=$_POST['fechafinal'];
$evento=$_POST['evento'];
$descripcion=$_POST['descripcion'];
include("../Cn/Conexion.php");
	 $tildes = $db->query("SET NAMES 'utf8'");
$guardar=mysqli_query($db,"DELETE FROM agenda WHERE IdAgenda=$id")or die(mysqli_error());

 ?>