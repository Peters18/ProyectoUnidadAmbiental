<?php
session_start();
if(isset($_SESSION['Id_Usuario'])&&isset($_SESSION['Tipo_Usuario'])&&isset($_SESSION['Codigo_Empleado'])&&($_SESSION['Modulos'] == 8)) {
?>

<?php  
    header("location:agenda/agenda.php");

?>

<?php 
} else { 
    header("location: ../login/login.php");
}
?>