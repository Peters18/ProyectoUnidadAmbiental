 <?php 



include('../Cn/Conexion.php');
$tildes = $db->query("SET NAMES 'utf8'");

  
  
  $mes=$_POST['mes'];
  $anio=$_POST['anio'];

  $resultados=mysqli_query($db, "SELECT ConcVarNumeroCons as Constancia,ConcVarIdentidad as Identidad,ConcVarContribuyente as Contribuyente,ConcDatFecha as Fecha,ConcVarCategoria as Categoria,ConcVarLugar as Lugar, ConcDecPagoTotal as Pago FROM constanciacorte WHERE MONTH(ConcDatFecha)='$mes' and YEAR(ConcDatFecha)='$anio'  UNION SELECT CondVarNumeroCons as Constancia,CondVarIdentidad as Identidad,CondVarContribuyente as Contribuyente,CondDatFecha as Fecha,CondVarCategoria as Categoria,CondVarNegocio as Lugar, CondDecPagoTotal as Pago FROM constanciadesechos WHERE MONTH(CondDatFecha)='$mes' and YEAR(CondDatFecha)='$anio' UNION SELECT ConpVarNumeroCons as Constancia,ConpVarIdentidad as Identidad,ConpVarContribuyente as Contribuyente,ConpDatFecha as Fecha,ConpVarCategoria as Categoria,ConpVarLugar as Lugar, ConpDecPagoTotal as Pago FROM constanciapozo WHERE MONTH(ConpDatFecha)='$mes' and YEAR(ConpDatFecha)='$anio' ORDER BY Constancia asc")or die(mysqli_error());
    $nrow1=mysqli_num_rows($resultados);

  
  if($nrow1>0){

  //$contador=mysqli_num_rows($sql);
   
?>

   <table id="reporte1" class="table table-striped jambo_table bulk_action">
        <thead>
      <tr>
          
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>N° Registro</center></th>
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>Fecha Registro</center></th>
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>Identidad</center></th>
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>Nombre</center></th>
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>Categoría</center></th>
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>Lugar</center></th>
          <th style="font-size: 17px; font-family: "arial", monospace;"><center>Pago/Lps.</center></th>

        </tr>
      </thead>
      <tbody> 
       <?php 
       while( $nrow=mysqli_fetch_array($resultados)){
        $fecha=date("d/m/Y",strtotime($nrow['Fecha']));
        echo '
        <tr class="listabp">
         <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$nrow['Constancia'].'</center></td>
         <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$fecha.'</center></td>
          <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$nrow['Identidad'].'</center></td>
         <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$nrow['Contribuyente'].'</center></td>
          <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$nrow['Categoria'].'</center></td>
         <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$nrow['Lugar'].'</center></td>
         <td style="font-size: 16px; font-family: "arial", monospace;><center>'.$nrow['Pago'].'</center></td>
          </tr>
        ';
           }


          ?>
  <tbody> 

    </tbody>

 
      

      
  </table>

    <?php
    

  }else{

  echo '<div class="alert alert-warning alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <h4>Aviso!!!</h4> No hay datos para mostrar con la fecha seleccionada
        </div>';
         }

   ?>

 



