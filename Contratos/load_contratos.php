<?php
/*-----------------------
Autor: Obed Alvarado
http://www.obedalvarado.pw
Fecha: 12-06-2015
Version de PHP: 5.6.3
----------------------------*/

# conectare la base de datos
include('../cn/Conexion.php');
$tildes = $db->query("SET NAMES 'utf8'");
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
	include '../Compaginado/pagination.php'; //incluir el archivo de paginación
	//las variables de paginación
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = 10; //la cantidad de registros que desea mostrar
	$adjacents  = 4; //brecha entre páginas después de varios adyacentes
	$offset = ($page - 1) * $per_page;
	//Cuenta el número total de filas de la tabla*/
	$count_query   = mysqli_query($db,"SELECT count(*) AS numrows FROM contratos");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	$total_pages = ceil($numrows/$per_page);
	$reload = 'contratos.php';
	//consulta principal para recuperar los dccatos
	$query = mysqli_query($db,"SELECT * FROM contratos order by ConVarNumContrato DESC LIMIT $offset,$per_page");
	
	if ($numrows>0){
		?>
		<table id="datatable" class="table table-striped jambo_table bulk_action">
		  	<thead>
				<tr>
				  <th><center></center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>N° Contrato</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Empleado</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Fecha Inicio</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Fecha Final</center></th>
				  <th style="font-size: 17px; font-family: 'arial', monospace;"><center>Contratista</center></th>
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
				
				
					$fecha=date("d/m/Y",strtotime($row['ContDatFechaInicio']));
					$fecha1=date("d/m/Y",strtotime($row['ContDatFechaFinal']));
					?>

					<td style="font-size: 16px"><center><b><?php echo $x;?></b></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ConVarNumContrato'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarEmpleado'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $fecha ?></center></td>	
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $fecha1?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContVarContribuyente'];?></center></td>
					<td style="font-size: 16px; font-family: 'Times New Roman', monospace;"><center><?php echo $row['ContDecPagoTotal'];?></center></td>

					<td>
						<center><button type="button" class="btn btn-info" data-toggle="modal" data-target="#dataUpdate" data-numcontrato1="<?php echo $row['ConVarNumContrato']?>" data-fecha1="<?php echo $row['ContDatFecha']?>" data-identidad1="<?php echo $row['ContVarIdentidad']?>" data-nombre1="<?php echo $row['ContVarContribuyente']?>" data-tipor1="<?php echo $row['ContVarRubro']?>" data-fechai1="<?php echo $row['ContDatFechaInicio']?>" data-duracion1="<?php echo $row['ContVarIDuracion']?>" data-fechaf1="<?php echo $row['ContDatFechaFinal']?>" data-pago1="<?php echo $row['ContDecPagoTotal']?>" data-empleado1="<?php echo $row['ContVarEmpleado']?>" > <i class='glyphicon glyphicon-edit'></i> Modificar</button>
						
                        <a href="javascript:window.open('imprimir_contrato.php?codigo=<?php echo $row['ConVarNumContrato'];?> ');" class="btn btn-danger" title="Imprimir Contrato"><b><i class='fa fa-file-pdf-o'></i></b></a>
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
}
?>
<script type="text/javascript">
	
// $("#datatable").on('click', '.btnimprimir', function () {
          
//           var Codigo=$(this).parents("tr").find("td").eq(1).html();
//           alert();
// 			 window.open('impreporte.php?'+codigo);

	
//     });

</script>