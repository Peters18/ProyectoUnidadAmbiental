<!DOCTYPE html>
<html lang="es">

  <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a  class="site_title" style="text-align: center;"><span>UMA</span></a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">
                <img src="../images/user.png" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Usuario</span>
                <h2><?php echo '<b> '.$_SESSION['Nombre'].' '.$_SESSION['Apellido'].'</b>';?></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br />

<div class="menu_section">
  <h3>General</h3>
  <ul class="nav side-menu">
    <li><a href="../agenda/agenda.php"><i class="fa fa-home" ></i> Inicio </a>
   <ul class="nav child_menu">
   </ul>
    </li>
    <li><a><i class="fa fa-edit"></i> Constancias <span class="fa fa-chevron-down"></span></a>
          <ul class="nav child_menu">
        <li><a href="../Constanciacorte/constanciacorte.php" class="active">Corte de Arboles</a></li>
        <li><a href="../Constanciadesechos/constanciadesecho.php">Desechos Solidos</a></li>
        <li><a href="../Constanciaperforacion/constanciaperforacion.php">Perforación de Pozos</a></li> 
      </ul>
    </li>
    <li><a><i class="fa fa-file-text-o"></i> Contratos <span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="../Contratos/contratos.php">Crear Contrato</a></li>
       
      </ul>
    </li>
    <li><a href="../Contribuyentes/index.php"><i class="fa fa-group"></i> Contribuyentes <span class="fa fa-chevron"></span></a>
  
    </li>
    <li><a href="../Contratistas/index.php"><i class="fa fa-table"></i> Contratistas <span class="fa fa-chevron"></span></a>
  
    </li>
    <li><a><i class="fa fa-files-o"></i> Solicitudes <span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="../solicitudpago/solicitud.php">Solicitud de Pago</a></li>
        <li><a href="../Solicitud/index.php">Solicitud de Pedido</a></li>
      </ul>
    </li>
    <li><a><i class="fa fa-clone"></i>Reportes <span class="fa fa-chevron-down"></span></a>
      <ul class="nav child_menu">
        <li><a href="../ReporteMensual/ReporteMes.php">Reporte Mensual De Contancias</a></li>
         <li><a href="../ReporteMensual/reporte_agenda.php">Reporte De Agenda</a></li>
             </ul>
    </li>
  </ul>
</div>

</div>
        </div>