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
	$count_query   = mysqli_query($db,"SELECT count(*) AS numrows FROM constanciacorte");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'Constanciacorte.php';
	// escaping, additionally removing everything that could be (html/javascript-) code
	$query = mysqli_query($db,"SELECT * FROM constanciacorte order by cast(ConcVarNumeroCons as unsigned) DESC LIMIT $offset,$per_page");	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  		<thead>
				<tr>
				  <th><center></center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>N° Constancia</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Empleado</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Fecha y Hora</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Contribuyente</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Recibo</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Costo/Lps.</center></th>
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
					//$iden = $row['ContVarIdentidad'];
					//$query3 = mysqli_query($db,"SELECT * FROM contribuyentes where ContVarIdentidad='$iden'");
					//$row3 = mysqli_fetch_array($query3);
					
					?>
					<tr>
					<?php
					$imagen = $row['ConcTextImagen'];
                            
                            $datosImagen = "";


                            if ($imagen == "" or $imagen == "fotos/"){

                            $datosImagen = ("images/user.png");
                        } else {
                            ($datosImagen=$imagen);
                        }
				
					//$identidad1=$row['ContVarIdentidad'];
					//$query2 = mysqli_query($db,"SELECT * FROM contribuyentes where ContVarIdentidad='$identidad1' and ContIntEstado='1'");
					//$row2 = mysqli_fetch_array($query2);
					$fecha=date("d/m/Y",strtotime($row['ConcDatFecha']));
					?>

					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ConcVarNumeroCons'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ConcVarEmpleado'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $fecha.' '.$row['ConcTimHora']; ?></center></td>
					
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ConcVarContribuyente'];?></center></td>
					<?php	echo'<td style="font-size: 16px; width: 100px; height: 100px;  font-family: "arial", monospace;"><center><img src="'.$datosImagen.'" class="avatar" alt="Avatar" style="width: 70px; height: 70px;" ></center></td>';
				    ?>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ConcDecPagoTotal'];?></center></td>

					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-numconstancia1="<?php echo $row['ConcVarNumeroCons']?>" data-fecha1="<?php echo $row['ConcDatFecha']?>" data-identidad1="<?php echo $row['ConcVarIdentidad']?>" data-nombre1="<?php echo $row['ConcVarContribuyente']?>" data-lugar1="<?php echo $row['ConcVarLugar']?>" data-categoria1="<?php echo $row['ConcVarCategoria']?>" data-tipoa1="<?php echo $row['ConcVarTipoArbol']?>" data-cantidad1="<?php echo $row['ConcVarCantidadAr']?>" data-observaciones1="<?php echo $row['ConcVarInspeccion']?>" data-recomendacion1="<?php echo $row['ConcVarRecomendaciones']?>" data-pago1="<?php echo $row['ConcDecPagoTotal']?>" data-empleado1="<?php echo $row['ConcVarEmpleado']?>" > <i class='glyphicon glyphicon-edit'></i> Modificar</button>
						
                        <a target="_blank" href="javascript:window.open('imprimir_constancia.php?codigo=<?php echo $row['ConcVarNumeroCons'];?> ');" class="btn btn-danger" title="Imprimir Constancia"><b><i class='fa fa-file-pdf-o'></i></b></a>
					</center>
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
	$count_query = mysqli_query($db,"SELECT count(*) AS numrows FROM constanciacorte where (ConcVarNumeroCons LIKE '%$filtro%') OR (ConcDatFecha LIKE '%$filtro%')OR (ConcVarContribuyente LIKE '%$filtro%')");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'Citaciones.php';
	$filtro = $_POST['filter'];
	// escaping, additionally removing everything that could be (html/javascript-) code
	$query = mysqli_query($db,"SELECT * FROM constanciacorte where (ConcVarNumeroCons LIKE '%$filtro%') OR (ConcDatFecha LIKE '%$filtro%' ) OR (ConcVarContribuyente LIKE '%$filtro%')  order by ConcVarNumeroCons  LIMIT $offset,$per_page");
	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  	<thead>
				<tr>
				  <th><center></center></th>
				    <th style="font-size: 17px; font-family: 'arial', monospace;"><center>N° Constancia</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Empleado</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Fecha y Hora</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Contribuyente</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Recibo</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Costo/Lps.</center></th>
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
					$imagen = $row['ConcTextImagen'];
                            
                            $datosImagen = "";


                            if ($imagen == "" or $imagen == "fotos/"){

                            $datosImagen = ("images/user.png");
                        } else {
                            ($datosImagen=$imagen);
                        }
				
					
					$fecha=date("d/m/Y",strtotime($row['ConcDatFecha']));
					?>

					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['ConcVarNumeroCons'];?></center></td>
					<td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['ConcVarEmpleado'];?></center></td>
					<td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $fecha.' '.$row['ConcTimHora']; ?></center></td>
					
					<td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['ConcVarContribuyente'];?></center></td>
					<?php	echo'<td style="font-size: 16px; width: 100px; height: 100px;  font-family: "arial", monospace;"><center><img src="'.$datosImagen.'" class="avatar imagen" alt="Avatar" style="width: 70px; height: 70px;" ></center></td>';
				    ?>
					<td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['ConcDecPagoTotal'];?></center></td>

					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-numconstancia1="<?php echo $row['ConcVarNumeroCons']?>" data-fecha1="<?php echo $row['ConcDatFecha']?>" data-identidad1="<?php echo $row['ConcVarIdentidad']?>" data-nombre1="<?php echo $row['ConcVarContribuyente']?>" data-lugar1="<?php echo $row['ConcVarLugar']?>" data-categoria1="<?php echo $row['ConcVarCategoria']?>" data-tipoa1="<?php echo $row['ConcVarTipoArbol']?>" data-cantidad1="<?php echo $row['ConcVarCantidadAr']?>" data-observaciones1="<?php echo $row['ConcVarInspeccion']?>" data-recomendacion1="<?php echo $row['ConcVarRecomendaciones']?>" data-pago1="<?php echo $row['ConcDecPagoTotal']?>" data-empleado1="<?php echo $row['ConcVarEmpleado']?>" > <i class='glyphicon glyphicon-edit'></i> Modificar</button>
						
                        <a target="_blank" href="javascript:window.open('imprimir_constancia.php?codigo=<?php echo $row['ConcVarNumeroCons'];?> ');" class="btn btn-danger" title="Imprimir Constancia"><b><i class='fa fa-file-pdf-o'></i></b></a>
					</center>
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