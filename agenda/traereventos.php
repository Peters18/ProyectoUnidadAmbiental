<?php 
include("../Cn/Conexion.php");
	 $tildes = $db->query("SET NAMES 'utf8'");
$guardar=mysqli_query($db,"SELECT * FROM agenda");
$contador=mysqli_num_rows($guardar);
	if($contador>0){
		while($row=mysqli_fetch_array($guardar)){
		$trae[]=array('id1'=>$row['IdAgenda'],'evento'=>$row['AgeVarEvento'], 'fechainicial' => $row['AgeDateFechaInicial'], 'fechafinal' => $row['AgeDateFechaFinal'], 'descripcion' => $row['AgeTextDescripcion'], 'lugar' => $row['AgeTextLugar'], 'recursos' => $row['AgeTextRecursos']);
		}
	}
	else
	{


	$trae[]=array('evento'=>null, 'fechainicial' => null, 'fechafinal' => null, 'descripcion' => null, 'lugar' => null, 'recursos' => null);
  

	}
	    $json_string = json_encode($trae);
    echo $json_string;
 ?>