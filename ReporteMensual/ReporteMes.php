<?php
session_start();
if(isset($_SESSION['Id_Usuario'])&&isset($_SESSION['Tipo_Usuario'])&&isset($_SESSION['Codigo_Empleado'])&&($_SESSION['Modulos'] == 8)) {
?>
<!DOCTYPE html>
<html lang="en">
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
               <h1><small>Reporte de los Registros Mensuales De Constancias</small> </h1>
               <button type="submit" class="btn btn-danger" name="imprimirreporte" id="imprimirreporte" style="border-color: gray; margin-top: 25px"><i class='fa fa-file-pdf-o'></i><b> Exportar a PDF</b></button>
              </div>

              
            </div>

            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  
                  
                  <div class="x_content">
                    <div class="row">
                      <!-- Tabla donde se carga el listado de maestros -->
            <div class="form-group">
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Seleccione un Mes:</label>
              <select class="form-control has-feedback-left" id="mes2" name="mes2" >
              
                <option>Seleccione un mes</option>
                   <?php 
                   include('../Cn/Conexion.php');                                                     
                   $buscar=mysqli_query($db, "SELECT MONTH(ConcDatFecha) as Mes FROM constanciacorte UNION SELECT MONTH(CondDatFecha) as Mes FROM constanciadesechos UNION SELECT MONTH(ConpDatFecha) as Mes FROM constanciapozo ORDER BY Mes DESC") or die(mysqli_error());
                   while(  $buscar1=mysqli_fetch_array($buscar)) {
                   setlocale(LC_TIME, 'spanish');
                   echo'
                   <option value="'.$buscar1['Mes'].'">'. strftime("%B", mktime(0, 0, 0, $buscar1['Mes'])) .'</option>
                   ';
                    }
                    ?>
                  </select>         
              <span class="fa fa-clipboard form-control-feedback left" aria-hidden="true"></span>
            </div>
            
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Seleccione un Año:</label>
              <select class="form-control has-feedback-left" id="anio" name="anio" >
              
                  <option>Seleccione un año</option>
                        <?php
                         
                        $buscar2=mysqli_query($db, "SELECT Year(ConcDatFecha) as Anio FROM constanciacorte UNION SELECT Year(CondDatFecha) as Anio FROM constanciadesechos UNION SELECT Year(ConpDatFecha) as Anio FROM constanciapozo ORDER BY Anio ASC") or die(mysqli_error());
                         while($buscar3=mysqli_fetch_array($buscar2)) {
                          echo'
                          <option>'.  $buscar3[0] .'</option>
                           ';
                         }
                         ?>       
              </select>
              <span class="fa fa-clipboard form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>

                      </div>
                      <div id="reporte" name="reporte" "> 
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

    <!-- Custom Theme Scripts -->
    <script src="../build/js/custom.min.js"></script>
    
    <!-- <script src="js/jquery.min.js"></script> -->
    <script src="js/app.js"></script>
    <script src="js/fecha.js"></script>
  




  </body>
  
    <script>
     $(document).ready(function(){
        load(1);
      });
    </script>

    <script type="text/javascript">
     $('#imprimirreporte').click(function()
        {

          var mes= $("#mes2").serialize();
          var anio= $("#anio").serialize(); 
          window.open('ImprimirReporte.php?'+mes+"&"+anio);
          
       
          
          });
        

    
                  
  </script>

   <script>

 
            $(document).ready(function() {
                $("#mes2").change( function(event) {
                     var mes=document.getElementById("mes2").value;
        var anio=document.getElementById("anio").value;
                  
                    if (mes==0) {
                    } else if (anio=="Seleccione un año") {

                    } else {  
                        $("#reporte").load('ReporteCons.php',{mes:mes, anio:anio});
                    }
                })
            });
            $(document).ready(function() {
                $("#anio").change( function(event) {
                   var mes=document.getElementById("mes2").value;
        var anio=document.getElementById("anio").value;
                  
                    if (anio==0) {
                    } else if (anio=="Seleccione un mes") {

                    } else {
                        $("#reporte").load('ReporteCons.php',{mes:mes, anio:anio});
                    }
                })
            });
        
  
 
 
</script>
  


</html>
<?php 
} else { 
    header("location: ../../login/login.php");
}
?>