<?php 
  $cod = $_GET['parametro'];

  if (!empty($cod)) {
    comprobar($cod);
  }

  function comprobar($cod){
   include("../Cn/Conexion.php");

 
    $sql = mysqli_query($db,"SELECT * from contribuyentes where ContVarIdentidad= '$cod' And ContIntEstado = 1 " )or die(mysqli_error());
    $producto = array();

    if ($contar = mysqli_fetch_array($sql)) {
    
        $nombre=$contar['ContVarPriNomb'].' '.$contar['ContVarSegNomb'].' '.$contar['ContVarPriApel'].' '.$contar['ContVarSegApel'] ;

$producto[] = array('nombre'=> $nombre);

       }else{

             $producto[] = array('nombre' => null );


    }

     $json_string = json_encode($producto);
     echo $json_string;
      
  }

 


 ?>

