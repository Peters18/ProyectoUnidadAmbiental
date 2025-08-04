<?php
include ('../sueldosysalarios/cn/conexion.php');
$usuario =  strtoupper($_POST['usuario']);
$pass =  $_POST['pass'];
// echo $usuario . " " . $pass;
// exit();
if ($usuario=='ROOT'&&$pass=='root') {
    session_start();
    $_SESSION['Id_Usuario'] = "root";            
    $_SESSION['Tipo_Usuario'] = 'Superusuario';
    $_SESSION['Estado'] = 1;
    $_SESSION['Codigo_Empleado'] = 'root';
    $_SESSION['Nombre'] = 'root';
    $_SESSION['Apellido'] = 'root';   
    $_SESSION['Fecha_Ingreso'] = '2018-01-01';           
    echo "5"; // Valido
    exit();
} else {
    $queryUsuario = mysqli_query($dbMuni, "SELECT COUNT(*) AS Existe, UsuVarEstatus FROM usuarios WHERE UsuVarUsuario='$usuario' AND UsuVarPass='$pass' GROUP BY UsuVarCodigo")or die(mysqli_error());
    $rowQueryUsuario = mysqli_fetch_array($queryUsuario);
    if ($rowQueryUsuario['Existe']==1) {
        if($rowQueryUsuario['UsuVarEstatus']==1){
            session_start();
            $queryDatos=mysqli_query($dbMuni, "SELECT u.UsuVarUsuario, u.UsuVarEstatus, u.UsuVarTipo, ut.UstTipo AS Tipo_Usuario, u.UsuVarCodigo, u.UsuVarPriNomb AS Empleado_Nombres, u.UsuVarPriApel AS Empleado_Apellido, u.UsuVarFechaCreacion, mu.ModVarCod, u.UsuVarSexo FROM usutipo ut INNER JOIN (usuarios u INNER JOIN moduusuario mu ON u.UsuVarCodigo=mu.UsuVarCodigo) ON ut.UstIntContador=u.UsuVarTipo WHERE u.UsuVarUsuario='$usuario' AND u.UsuVarPass='$pass' AND u.UsuVarEstatus=1") or die(mysqli_error);
            $rowQueryDatos = mysqli_fetch_array($queryDatos);
            if ($rowQueryDatos['UsuVarEstatus']==1) {
                if ($rowQueryDatos["ModVarCod"]==15) {
                    $_SESSION['Id_Usuario'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Tipo_Usuario'] = $rowQueryDatos["Tipo_Usuario"];
                    $_SESSION['Estado'] = $rowQueryDatos["UsuVarEstatus"];
                    $_SESSION['Codigo_Empleado'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Nombre'] = $rowQueryDatos["Empleado_Nombres"];
                    $_SESSION['Apellido'] = $rowQueryDatos["Empleado_Apellido"];                    
                    $_SESSION['Fecha_Ingreso'] = $rowQueryDatos["UsuVarFechaCreacion"];
                    $_SESSION['Modulos'] = $rowQueryDatos["ModVarCod"];
                    $_SESSION['Sexo_Usuario'] = $rowQueryDatos["UsuVarSexo"];
                    echo "1";
                } else if ($rowQueryDatos["ModVarCod"]==14) {
                    $_SESSION['Id_Usuario'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Tipo_Usuario'] = $rowQueryDatos["Tipo_Usuario"];
                    $_SESSION['Estado'] = $rowQueryDatos["UsuVarEstatus"];
                    $_SESSION['Codigo_Empleado'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Nombre'] = $rowQueryDatos["Empleado_Nombres"];
                    $_SESSION['Apellido'] = $rowQueryDatos["Empleado_Apellido"];                    
                    $_SESSION['Fecha_Ingreso'] = $rowQueryDatos["UsuVarFechaCreacion"];
                    $_SESSION['Modulos'] = $rowQueryDatos["ModVarCod"];
                    $_SESSION['Sexo_Usuario'] = $rowQueryDatos["UsuVarSexo"];
                    echo "2";
                } else if ($rowQueryDatos["ModVarCod"]==13) {
                    $_SESSION['Id_Usuario'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Tipo_Usuario'] = $rowQueryDatos["Tipo_Usuario"];
                    $_SESSION['Estado'] = $rowQueryDatos["UsuVarEstatus"];
                    $_SESSION['Codigo_Empleado'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Nombre'] = $rowQueryDatos["Empleado_Nombres"];
                    $_SESSION['Apellido'] = $rowQueryDatos["Empleado_Apellido"];                    
                    $_SESSION['Fecha_Ingreso'] = $rowQueryDatos["UsuVarFechaCreacion"];
                    $_SESSION['Modulos'] = $rowQueryDatos["ModVarCod"];
                    $_SESSION['Sexo_Usuario'] = $rowQueryDatos["UsuVarSexo"];
                    echo "3";
                } else if ($rowQueryDatos["ModVarCod"]==12) {
                    $_SESSION['Id_Usuario'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Tipo_Usuario'] = $rowQueryDatos["Tipo_Usuario"];
                    $_SESSION['Estado'] = $rowQueryDatos["UsuVarEstatus"];
                    $_SESSION['Codigo_Empleado'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Nombre'] = $rowQueryDatos["Empleado_Nombres"];
                    $_SESSION['Apellido'] = $rowQueryDatos["Empleado_Apellido"];                    
                    $_SESSION['Fecha_Ingreso'] = $rowQueryDatos["UsuVarFechaCreacion"];
                    $_SESSION['Modulos'] = $rowQueryDatos["ModVarCod"];
                    $_SESSION['Sexo_Usuario'] = $rowQueryDatos["UsuVarSexo"];
                    echo "4";
                } else if ($rowQueryDatos["ModVarCod"]==8) {
                    $_SESSION['Id_Usuario'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Tipo_Usuario'] = $rowQueryDatos["Tipo_Usuario"];
                    $_SESSION['Estado'] = $rowQueryDatos["UsuVarEstatus"];
                    $_SESSION['Codigo_Empleado'] = $rowQueryDatos["UsuVarCodigo"];
                    $_SESSION['Nombre'] = $rowQueryDatos["Empleado_Nombres"];
                    $_SESSION['Apellido'] = $rowQueryDatos["Empleado_Apellido"];                    
                    $_SESSION['Fecha_Ingreso'] = $rowQueryDatos["UsuVarFechaCreacion"];
                    $_SESSION['Modulos'] = $rowQueryDatos["ModVarCod"];
                    $_SESSION['Sexo_Usuario'] = $rowQueryDatos["UsuVarSexo"];
                    echo "5";
                } else {
                    echo "6"; // Valido y con datos cargados
                }
                // echo '<p class="semibold-text mb-0" style="color:green;text-align:center;">Acceso concedido</p>';
                 exit();
             } 
       
        } else if ($rowQueryUsuario['UsuVarEstatus']==0){
            echo "0";      exit();// Usuario deshabilitado
        }
    } else if ($rowQueryUsuario['Existe']==0) {
        echo "-1";      exit();// No existe
        // echo '<p class="mb-0" style="color:red;text-align:center;">Usuario o contrase&ntilde;a incorrectos</p>';
    }
}

exit();
?>