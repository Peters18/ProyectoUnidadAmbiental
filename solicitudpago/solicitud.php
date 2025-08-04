<?php
session_start();
if(isset($_SESSION['Id_Usuario'])&&isset($_SESSION['Tipo_Usuario'])&&isset($_SESSION['Codigo_Empleado'])&&($_SESSION['Modulos'] == 8)) {
?>
<!DOCTYPE html>
<html lang="es" >
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../images/favicon.ico" type="image/ico">
    <title>Municipalidad de Siguatepeque</title>

    <!-- Bootstrap -->
    <link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="../vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="../vendors/iCheck/skins/flat/green.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="../vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="../build/css/custom.min.css" rel="stylesheet">
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
         <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <?php
                $ventana = "main";
                include("../menu/menu.php");
              ?>

            </div>

        <!-- top navigation -->
       <?php
               
                include("../BarraNavegacion/header.php");
              ?>
        <!-- /top navigation -->

        <!-- page content -->
       <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                
              </div>

             
            </div>

            <div class="clearfix"></div>
<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats" >
                          <div class="icon"><i class="fa fa-files-o" style="height: 10px;"></i>
                          </div>
                          <div class="count">
                          <?php 
                         include('../cn/Conexion.php');
                            $sqlprestamo=mysqli_query($db,"SELECT count(*) as cantidad FROM solicitudpago ");
                            $Pendientes=mysqli_fetch_array($sqlprestamo);
                            echo $Pendientes['cantidad'];
                             ?>
 </div>

                          <h3>Solicitudes De Pago</h3>
                 
                        </div>
      </div>
      <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats" >
                          <div class="icon"><i class="fa fa-files-o
" style="height: 10px;"></i>
                          </div>
                          <div class="count">
                           <?php 
                         include('../cn/Conexion.php');
                            $sqlprestamo=mysqli_query($db,"SELECT count(*) as cantidad FROM solicitud ");
                            $Pendientes=mysqli_fetch_array($sqlprestamo);
                            echo $Pendientes['cantidad'];
                             ?>
 </div>

                          <h3>Solicitudes De Pedido</h3>
                 
                        </div>
      </div>
      <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats">
                          <div class="icon"><i class="fa fa-files-o" style="height: 10px;"></i>
                          </div>
                          <div class="count">
                             <?php 
                            $hoy=date('Y-m-d');
                            $sqlprestamo=mysqli_query($db,"SELECT count(*) as cantidad FROM solicitudpago where SolpDatFecha='$hoy'");
                            $Pendientes=mysqli_fetch_array($sqlprestamo);
                            echo $Pendientes['cantidad'];
                             ?>
 </div>

                          <h3>Registros Diarios</h3>
                 
                        </div>
      </div>
            <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats" >
                          <div class="icon"><i class="fa fa-files-o" style="height: 10px;"></i>
                          </div>
                          <div class="count">
                            <?php 
                            $hoy=date('m');
                            $sqlprestamo=mysqli_query($db,"SELECT count(*) as cantidad FROM solicitudpago where MONTH(SolpDatFecha)='$hoy'");
                            $Pendientes=mysqli_fetch_array($sqlprestamo);
                            echo $Pendientes['cantidad'];
                             ?>
 </div>

                          <h3>Registros Mensuales</h3>
                 
                        </div>
      </div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h1><small>Solicitudes de Pago</small> </h1>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                    </ul>
                    <div class="title_right">
                
              </div>
                    <div class="clearfix"></div><div class="col-md-3 col-sm-3 col-xs-12 form-group pull-right top_search">
                  <div class="input-group">
                    <input type="text" class="form-control" placeholder="Buscar por..." id="filter" name="filter" title="Buscar Por Número De Solicitud ó Beneficiario" style="background-color: #D6DBDF;margin-top: 20px;">
                    <span class="input-group-btn">
                      <button class="btn btn-default" type="button" id="filterButton" name="filterButton" style="background-color: #AEB6BF;margin-top: 20px; color: white">Buscar</button>
                    </span>
                  </div>
                </div>
                  </div>
                    <button class="btn btn-default" id="btnagregar" name="btnagregar" data-toggle="modal" data-target="#dataRegister" style="background-color: #808B96; color: white; width: 150px; font-size: 15px; border-radius: 15px"><i class='glyphicon glyphicon-plus'></i><b> Agregar</b></button>
                    <div class="clearfix"></div>
                  </div>
                  <?php
                    include("Modal_Editar.php");
                    include("Modal_Registrar.php");
                    include("modal_eliminar.php");
                  ?>
                  <div class="x_content">
                    <div class="row">
                      <!-- Tabla donde se carga el listado de maestros -->
                      <div class="col-xs-12">
                        <div id="loader" class="text-center"> <img src="loader.gif"></div>
                        <div class="datos_ajax_delete"></div><!-- Datos ajax Final -->
                        <div class="outer_div"></div><!-- Datos ajax Final -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              
            </div>
          </div>
        </div>
        <!-- /page content -->

        <!-- footer content -->
        <footer>
          <div class="pull-right">
            Derechos Reservados <a href="https://municipalidadsiguatepeque.com">Municipalidad de Siguatepeque</a>
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->
      </div>
    </div>

    <!-- jQuery -->
    <script src="../vendors/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="../vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="../vendors/nprogress/nprogress.js"></script>
    <!-- iCheck -->
    <script src="../vendors/iCheck/icheck.min.js"></script>
    <!-- Datatables -->
    <script src="../vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="../vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="../vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="../vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="../vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="../vendors/jszip/dist/jszip.min.js"></script>
    <script src="../vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="../vendors/pdfmake/build/vfs_fonts.js"></script>
    <script src="../vendors/jquery.inputmask/dist/min/jquery.inputmask.bundle.min.js"></script>
     <script src="../ventanaNotificacion/dist/sweetalert2.all.min.js"></script>


    <!-- Custom Theme Scripts -->
    <script src="../build/js/custom.min.js"></script>
    
    <!-- <script src="js/jquery.min.js"></script> -->
    <script src="js/app.js"></script>
    
  




  </body>
    <script>
     $(document).ready(function(){
        load(1);
      });
    </script>

       <script type="text/javascript">
    $(document).ready(function() {
      $("#identidad").change(function(e){
      
          var url="buscarcontribuyente.php";
          $.getJSON(url,{ parametro : $("#identidad").val() }, function(product){
            
              $.each(product, function(i, contr){

                if (contr.nombre == null && contr.identidad == null){
                  $("#identidad").val(" "); 
                  $("#nombre").val(" ");
              
                  

                    swal({
                      title: '¡No Encontrado!',
                      text: "¡Al parecer el numero de identidad del contratista no esta ingresado en nuestra base de datos!",
                      type: 'warning',
                      showCancelButton: true,
                      confirmButtonColor: '#3085d6',
                      cancelButtonColor: '#d33',
                      cancelButtonText: 'Intentar de nuevo',
                      confirmButtonText: 'Ir a Agregar Contratista'
                      }).then((result) => {
                  if (result.value) {
                      window.setTimeout('window.open("../contratistas/index.php")');
                      }
                    })

                } else {

               $("#nombre").val(contr.nombre );
              
                 
               }
                 
              });
            });

        });
    });

      $("#identidad1").keyup(function(e){
        var id=document.getElementById('identidad1').value;
          var url="buscarcontribuyente.php";
          $.getJSON(url,{ parametro :id }, function(product){
            
              $.each(product, function(i, contr){
               $("#nombre1").val(contr.nombre);
               
              });
            });

        });
  
 </script>

 
 


</html>
<?php 
} else { 
    header("location: ../../login/login.php");
}
?>