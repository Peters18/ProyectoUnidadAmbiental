 <?php 

//if(isset($_POST['mes']) && isset($_POST['ano'])){

include('../Cn/Conexion.php');
include '../Compaginado/pagination.php'; //incluir el archivo de paginación
  //las variables de paginación
  $page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
  $per_page = 10; //la cantidad de registros que desea mostrar
  $adjacents  = 4; //brecha entre páginas después de varios adyacentes
  $offset = ($page - 1) * $per_page;
  //Cuenta el número total de filas de la tabla*/
  $count_query   = mysqli_query($db,"SELECT count(*) AS numrows FROM pesas");
  if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
  $total_pages = ceil($numrows/$per_page);
  $reload = 'Pesas.php';

  $fecha=$_POST['fecha'];
  
 // $sql=mysqli_query($db,"SELECT i.*,c.* FROM inquilinatos i, contribuyentes c WHERE i.ConVarIdentidad=c.ConVarIdentidad AND i.InqIntMes='".$mes."'");

 //$sql1=mysqli_query($db,"SELECT i.*,c.* FROM inquilinatos i, contribuyentes c WHERE i.ConVarIdentidad=c.ConVarIdentidad AND a.InqIntAno='".$ano."'");

  $resultados=mysqli_query($db, "SELECT c.*,p.* FROM pesas p, contribuyentes c where p.PesVarFecha='$fecha' AND p.ContVarIdentidad=c.ContVarIdentidad AND p.PesIntEstado=1 AND c.ContIntEstado=1" );

  $nrow=mysqli_fetch_array($resultados);
  
  if($nrow>0){

  //$contador=mysqli_num_rows($sql);
   


    echo'<table id="reporte1" class="table table-striped jambo_table bulk_action">
        <thead>
      <tr>
          
  <th style="font-size: 17px; font-family: "arial", monospace;"><center>N° Pesa</center></th>
  <th style="font-size: 17px; font-family: "arial", monospace;"><center> Fecha </center></th>

  <th style="font-size: 17px; font-family: "arial", monospace;"><center>Nombre</center></th>
    <th style="font-size: 17px; font-family: "arial", monospace;"><center>Animal</center></th>
  

        </tr>
      </thead>
      <tbody>
  ';

      while ($row_errs = $resultados->fetch_array())
      { 
        
        $resultados1[]= $row_errs; 
      }
      ?>
      
      


  <tbody> 

      <?php
      foreach($resultados as $row):
        $fecha=date("d/m/Y",strtotime($row['PesVarFecha']));
       
        ?>

      <tr class="listabp">
       <td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['PesVarNumeroPesa'];?></center></td>
       <td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $fecha;?></center></td>
       <td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['ContVarPriNomb'].' '.$row['ContVarSegNomb'].' '.$row['ContVarPriApel'].' '.$row['ContVarSegApel'];?></center></td>
       <td style="font-size: 16px; font-family: 'arial', monospace;"><center><?php echo $row['PesVarAnimal'];?></center></td>
     
    
      
      
        
            
      </tr>

    </tbody>
  
      
      <?php endforeach; ?>
      
  </table>
<div class="table-pagination pull-right">
      <?php echo paginate($reload, $page, $total_pages, $adjacents);?>
    </div>
    <?php
         }else{
          echo '   
      <div class="alert alert-warning alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>Aviso!!!</h4> No hay datos para mostrar
        </div>';

         }

   ?>


    
      

 
</tabla>


