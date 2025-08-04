<?php
/*-----------------------
Autor: Obed Alvarado
http://www.obedalvarado.pw
Fecha: 27-02-2016
Version de PHP: 5.6.3
----------------------------*/
	# conectare la base de datos
    $con=@mysqli_connect('localhost:3307', 'root', '', 'municipalidad');
    if(!$con){
        die("imposible conectarse: ".mysqli_error($con));
    }
    if (@mysqli_connect_errno()) {
        die("Connect failed: ".mysqli_connect_errno()." : ". mysqli_connect_error());
    }
	/*Inicia validacion del lado del servidor*/
	if (empty($_POST['identidadBuscar'])){
		$errors[] = "ID vacío";
	} else if (!empty($_POST['identidadBuscar'])){
		include 'pagination.php'; //incluir el archivo de paginación
		//las variables de paginación
		$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
		$per_page = 10; //la cantidad de registros que desea mostrar
		$adjacents  = 4; //brecha entre páginas después de varios adyacentes
		$offset = ($page - 1) * $per_page;
		//Cuenta el número total de filas de la tabla*/
		$id_empleado=$_POST['identidadBuscar'];
		$count_query   = mysqli_query($con,"SELECT count(*) AS numrows FROM maestros where (identidad LIKE '%$id_empleado%') AND estado='0'");
		if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
		$total_pages = ceil($numrows/$per_page);
		$reload = 'index.php';
		// escaping, additionally removing everything that could be (html/javascript-) code
		$query = mysqli_query($con,"SELECT * FROM maestros WHERE (identidad LIKE '%$id_empleado%') AND estado='0' order by identidad");
		
		if ($numrows>0){
			?>
		<table class="table table-bordered">
			  <thead>
				<tr>
				  <th>Identidad</th>
				  <th>Nombre</th>
				  <th>Apellido</th>
				  <th>Salario</th>
				  <th>Escuela</th>
				  <th></th>
				</tr>
			</thead>
			<tbody>
			<?php
			while($row = mysqli_fetch_array($query)){
				?>
				<tr>
					<td><?php echo $row['identidad'];?></td>
					<td><?php echo $row['primer_nombre'].' '.$row['segundo_nombre'];?></td>
					<td><?php echo $row['primer_apellido'].' '.$row['segundo_apellido'];?></td>
					<td><?php echo $row['salario'];?></td>
					<td><?php echo $row['id_escuela'];?></td>
					<td>
						<button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-id="<?php echo $row['identidad']?>" data-codigo="<?php echo $row['primer_nombre']?>" data-nombre="<?php echo $row['primer_apellido']?>" data-moneda="<?php echo $row['salario']?>" data-capital="<?php echo $row['id_escuela']?>" data-continente="<?php echo $row['segundo_nombre']?>"><i class='glyphicon glyphicon-edit'></i> Modificar</button>
						<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#dataDelete" data-id="<?php echo $row['identidad']?>"  ><i class='glyphicon glyphicon-trash'></i> Eliminar</button>
					</td>
				</tr>
				<?php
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
              <h4>Aviso!!!</h4> No hay datos para mostrar <?php $id_empleado ?>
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