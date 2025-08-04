<?php
$hostname_cn = "localhost";
$database_cn = "uma";
$username_cn = "root";
$password_cn = "";
// mysql_connect($hostname_cn,$username_cn,$password_cn); 
// mysql_select_db($database_cn) or die (mysql_error());
$db = mysqli_connect($hostname_cn,$username_cn,$password_cn,$database_cn);
?>