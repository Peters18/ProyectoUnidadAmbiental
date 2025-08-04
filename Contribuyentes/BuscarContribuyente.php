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
	$count_query   = mysqli_query($db,"SELECT count(*) AS numrows FROM contribuyentes");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'index.php';
	// escaping, additionally removing everything that could be (html/javascript-) code
	$query = mysqli_query($db,"SELECT * FROM contribuyentes where ContIntEstado=1 order by ContVarIdentidad LIMIT $offset,$per_page");
	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  	<thead>
				<tr>
				  <th><center></center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Identidad</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Nombres</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Apellidos</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Estado Civil</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Teléfono</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Acciones</center></th>
				</tr>
			</thead>
			<tbody>
			<?php
			$x=1;
			while($row = mysqli_fetch_array($query)){
				?>
				<tr>
					<?php
					$identidad = $row['ContVarIdentidad'];
					
					?>
					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarIdentidad'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarPriNomb'].' '.$row['ContVarSegNomb'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarPriApel'].' '.$row['ContVarSegApel'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarEstCivil'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarTel'];?></center></td>
					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-codigo="<?php echo $row['ContIdContador']?>" data-id="<?php echo $row['ContVarIdentidad']?>" data-nombre1="<?php echo $row['ContVarPriNomb']?>" data-nombre2="<?php echo $row['ContVarSegNomb']?>" data-apellido1="<?php echo $row['ContVarPriApel']?>" data-apellido2="<?php echo $row['ContVarSegApel']?>" data-direccion="<?php echo $row['ContVarSexo']?>" data-direccionA="<?php echo $row['ContVarDireccion']?>" data-ntelefonor="<?php echo $row['ContVarTel']?>" data-estadocivil="<?php echo $row['ContVarEstCivil']?>" data-municipio="<?php echo $row['CantVarMunicipio']?>" data-departamento="<?php echo $row['CantVarDepartamento']?>" data-ocupacion="<?php echo $row['ContVarOcupacion']?>"><i class='glyphicon glyphicon-edit'></i> Modificar</button>
						<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#dataDelete" data-id="<?php echo $row['ContVarIdentidad']?>" ><i class='glyphicon glyphicon-trash'></i></button></center>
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
	$count_query = mysqli_query($db,"SELECT count(*) AS numrows FROM contribuyentes where (ContVarIdentidad LIKE '%$filtro%') OR (ContVarPriNomb LIKE '%$filtro%') OR (ContVarPriApel LIKE '%$filtro%')");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'index.php';
	$filtro = $_POST['filter'];
	// escaping, additionally removing everything that could be (html/javascript-) code
	$query = mysqli_query($db,"SELECT * FROM contribuyentes where (ContVarIdentidad LIKE '%$filtro%') OR (ContVarPriNomb LIKE '%$filtro%') OR (ContVarPriApel LIKE '%$filtro%') order by ContVarIdentidad LIMIT $offset,$per_page");
	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  <thead>
				<tr>
				  <th><center></center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Identidad</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Nombres</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Apellidos</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Estado Civil</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Teléfono</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Acciones</center></th>
				</tr>
			</thead>
			<tbody>
			<?php
			$x=1;
			while($row = mysqli_fetch_array($query)){
				?>
			<tr>
					<?php
					$identidad = $row['ContVarIdentidad'];
					
					?>
					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarIdentidad'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarPriNomb'].' '.$row['ContVarSegNomb'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarPriApel'].' '.$row['ContVarSegApel'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarEstCivil'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarTel'];?></center></td>
					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-codigo="<?php echo $row['ContIdContador']?>" data-id="<?php echo $row['ContVarIdentidad']?>" data-nombre1="<?php echo $row['ContVarPriNomb']?>" data-nombre2="<?php echo $row['ContVarSegNomb']?>" data-apellido1="<?php echo $row['ContVarPriApel']?>" data-apellido2="<?php echo $row['ContVarSegApel']?>" data-sexo1="<?php echo $row['ContVarSexo']?>" data-direccion1="<?php echo $row['ContVarDireccion']?>" data-ntelefono1="<?php echo $row['ContVarTel']?>" data-estadocivil1="<?php echo $row['ContVarEstCivil']?>" data-municipio1="<?php echo $row['CantVarMunicipio']?>" data-departamento1="<?php echo $row['CantVarDepartamento']?>" data-ocupacion1="<?php echo $row['ContVarOcupacion']?>"><i class='glyphicon glyphicon-edit'></i> Modificar</button>
						<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#dataDelete" data-id="<?php echo $row['ContVarIdentidad']?>" ><i class='glyphicon glyphicon-trash'></i></button></center>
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