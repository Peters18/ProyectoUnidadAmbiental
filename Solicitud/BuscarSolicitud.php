<?php
/*-----------------------
Autor: Obed Alvarado
http://www.obedalvarado.pw
Fecha: 27-02-2016
Version de PHP: 5.6.3
----------------------------*/
# conectare la base de datos
include("../cn/Conexion.php");
$tildes = $db->query("SET NAMES 'utf8'");
/*Inicia validacion del lado del servidor*/
if (empty($_POST['filter'])){
	include '../compaginado/pagination.php'; //incluir el archivo de paginación
	//las variables de paginación
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = 10; //la cantidad de registros que desea mostrar
	$adjacents  = 4; //brecha entre páginas después de varios adyacentes
	$offset = ($page - 1) * $per_page;
	//Cuenta el número total de filas de la tabla*/
	$count_query   = mysqli_query($db,"SELECT count(*) AS numrows FROM solicitud");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'Constanciacorte.php';
	// escaping, additionally removing everything that could be (html/javascript-) code
	$query = mysqli_query($db,"SELECT * FROM solicitud order by cast(SolVarNumeroSoli as unsigned) DESC LIMIT $offset,$per_page");	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  		<thead>
				<tr>
				  <th><center></center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center># Solicitud</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Empleado</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Fecha</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Asunto</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Jefe</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Administrador</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Editar / PDF</center></th>
				</tr>
			</thead>
			<tbody>
			<?php
			$x=1;
			while($row = mysqli_fetch_array($query)){
				?>
				<tr>
					<?php
					// $identidad = $row['identidad'];
					// $cod_escuela = $row['id_escuela'];
					// $query2 = mysqli_query($db,"SELECT * FROM telefono where identidad='$identidad' and referencia='1'");
					// $row2 = mysqli_fetch_array($query2);
					// $query4 = mysqli_query($db,"SELECT * FROM telefono where identidad='$identidad' and referencia='2'");
					// $row4 = mysqli_fetch_array($query4);
					// $query3 = mysqli_query($db,"SELECT * FROM escuela where codigo='$cod_escuela'");
					// $row3 = mysqli_fetch_array($query3);
					?>
					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarNumeroSoli'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarEmpleado'];?></center></td>
					<?php
						date_default_timezone_set('UTC');
            			date_default_timezone_set("America/Mexico_City");
            			//$hora = strftime("%I:%M:%S %p", strtotime($timestamp));Descomentar en caso de requerir hora
            			setlocale(LC_TIME, 'spanish');
            			$fecha1 = strftime("%d de %B del %Y", strtotime($row['SolDatFecha']));
            		?>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $fecha1;?></center></td>
					<?php
					if (strlen($row['SolVarAsunto']) > 32) {
                        $asunto = substr($row['SolVarAsunto'], 0, 32)."...";
                    } else {
                        $asunto = $row['SolVarAsunto'];
                    }
					?>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $asunto;?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarJefe'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarAdmin'];?></center></td>
					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-numero="<?php echo $row['SolVarNumeroSoli']?>" data-id="<?php echo $row['SolVarEmpleado']?>" data-fecha="<?php echo $fecha1?>" data-asunto="<?php echo $row['SolVarAsunto']?>" data-jefe="<?php echo $row['SolVarJefe']?>" data-admin="<?php echo $row['SolVarAdmin']?>"><i class='glyphicon glyphicon-edit'></i></button>
						<a target="_blank" href="javascript:window.open('Imprimir_solicitud.php?codigo=<?php echo $row['SolVarNumeroSoli'];?> ');" class="btn btn-danger" title="Imprimir Solicitud"><b><i class='fa fa-file-pdf-o'></i></b></a></center>
					</td>
				</tr>
				<?php
				$x++;

			}
			?>
			</tbody>
		</table>
		<div class="table-pagination pull-right">
			<?php echo paginate($reload, $page, $total_pages, $adjacents);?>
		</div>
	
		<?php
		
	} else {
		?>
		<div class="alert alert-warning alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>Aviso!!!</h4> No hay datos para mostrar
        </div>
		<?php
	}
} else if (!empty($_POST['filter'])){
	include '../compaginado/pagination.php'; //incluir el archivo de paginación
	//las variables de paginación
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = 10; //la cantidad de registros que desea mostrar
	$adjacents  = 4; //brecha entre páginas después de varios adyacentes
	$offset = ($page - 1) * $per_page;
	//Cuenta el número total de filas de la tabla*/
	$filtro=$_POST['filter'];
	$count_query = mysqli_query($db,"SELECT count(*) AS numrows FROM solicitud where (SolVarNumeroSoli LIKE '%$filtro%') ");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'Citaciones.php';
	$filtro = $_POST['filter'];
	// escaping, additionally removing everything that could be (html/javascript-) code
	$query = mysqli_query($db,"SELECT * FROM solicitud where (SolVarNumeroSoli LIKE '%$filtro%') order by SolVarNumeroSoli  LIMIT $offset,$per_page");
	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  	<thead>
				<tr>
			 <th><center></center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center># Solicitud</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Empleado</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Fecha</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Asunto</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Jefe</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Administrador</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Editar / PDF</center></th>
				</tr>
			</thead>
			<tbody>
			<?php
			$x=1;
			while($row = mysqli_fetch_array($query)){
				?>
				<tr>
					<?php
				
					?>
					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarNumeroSoli'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarEmpleado'];?></center></td>
					<?php
						date_default_timezone_set('UTC');
            			date_default_timezone_set("America/Mexico_City");
            			//$hora = strftime("%I:%M:%S %p", strtotime($timestamp));Descomentar en caso de requerir hora
            			setlocale(LC_TIME, 'spanish');
            			$fecha1 = strftime("%d de %B del %Y", strtotime($row['SolDatFecha']));
            		?>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $fecha1;?></center></td>
					<?php
					if (strlen($row['SolVarAsunto']) > 32) {
                        $asunto = substr($row['SolVarAsunto'], 0, 32)."...";
                    } else {
                        $asunto = $row['SolVarAsunto'];
                    }
					?>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $asunto;?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarJefe'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['SolVarAdmin'];?></center></td>
					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-numero="<?php echo $row['SolVarNumeroSoli']?>" data-id="<?php echo $row['SolVarEmpleado']?>" data-fecha="<?php echo $fecha1?>" data-asunto="<?php echo $row['SolVarAsunto']?>" data-jefe="<?php echo $row['SolVarJefe']?>" data-admin="<?php echo $row['SolVarAdmin']?>"><i class='glyphicon glyphicon-edit'></i></button>
						<a target="_blank" href="javascript:window.open('Imprimir_solicitud.php?codigo=<?php echo $row['SolVarNumeroSoli'];?> ');" class="btn btn-danger" title="Imprimir Solicitud"><b><i class='fa fa-file-pdf-o'></i></b></a></center>
					</td>
				</tr>
				<?php
				$x++;

			}
			?>
			</tbody>
		</table>
		<div class="table-pagination pull-right">
			<?php echo paginate($reload, $page, $total_pages, $adjacents);?>
		</div>
	
		<?php
		
	} else {
		?>
		<div class="alert alert-warning alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>Aviso!!!</h4> No hay datos para mostrar
        </div>
		<?php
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
<script type="text/javascript">
	 $('.imagen').zoomify();


</script>