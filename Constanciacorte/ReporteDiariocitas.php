<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="index.html" class="site_title"><span>Justicia Municipal</span></a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">
                <img src="images/img.jpg" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Bienvenido(a),</span>
                <h2></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br />

            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <?php
                $ventana = "main";
                include("../menu/menu.php");
              ?>

            </div>
            <!-- /sidebar menu -->

            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Logout" href="login.html">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a>
            </div>
            <!-- /menu footer buttons -->
          </div>
        </div>

        <!-- top navigation -->
        <div class="top_nav">
          <div class="nav_menu">
            <nav>
              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>

              <ul class="nav navbar-nav navbar-right">
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <img src="images/img.jpg" alt="">John Doe
                    <span class=" fa fa-angle-down"></span>
                  </a>
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                    <li><a href="javascript:;"> Profile</a></li>
                    <li>
                      <a href="javascript:;">
                        <span class="badge bg-red pull-right">50%</span>
                        <span>Settings</span>
                      </a>
                    </li>
                    <li><a href="javascript:;">Help</a></li>
                    <li><a href="login.html"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                  </ul>
                </li>

                <li role="presentation" class="dropdown">
                  <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-envelope-o"></i>
                    <span class="badge bg-green">6</span>
                  </a>
                  <ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">
                    <li>
                      <a>
                        <span class="image"><img src="images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="images/img.jpg" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="text-center">
                        <a>
                          <strong>See All Alerts</strong>
                          <i class="fa fa-angle-right"></i>
                        </a>
                      </div>
                    </li>
                  </ul>
                </li>
              </ul>
            </nav>
          </div>
        </div>
        <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
               <h1><small>Reporte De Destace Del Rastro</small> </h1>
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
            <center><div class="form-group">
            <div class="col-md-4 col-sm-4 col-xs-4 form-group has-feedback" style="margin-left: 27%">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Ingres una Fecha:</label>
             <input type="date" class="form-control has-feedback-left" id="fecha" name="fecha"  autocomplete="off">
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div></center>

                      </div>
                      <div id="reporte" name="reporte" >  

                          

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
    $(document).ready(function() {
      $("#fecha").change(
        function(event)
        {
          var fecha = document.getElementById('fecha').value;
          
          $("#reporte").load('generareportepesas.php',{fecha:fecha});
        }
      );
    });
    
                  
  </script>

   <script>
     $('#imprimirreporte').click(function()
        {

          var fecha= $("#fecha").serialize();
         
          window.open('impreporte.php?'+fecha);
          
       
          
          });

    /*var mes=document.getElementById("convmes").value;
        var ano=document.getElementById("ano1").value;
        if (mes==null || ano==null) {
        } else {
            $(document).ready(function() {
                $("#mes2").change( function(event) {
                    var param = $("#convmes").val();
                    var param2 = $("#ano").val();
                    if (param==0) {
                    } else if (param2==0) {
                    } else { 
                        $("#reporte").load('generareportearrendamiento.php',{mes:param, ano:param2});
                    }
                })
            });
            $(document).ready(function() {
                $("#ano").change( function(event) {
                    var param = $("#convmes").val();
                    var param2 = $("#ano").val();
                    if(param==0) {
                    } else if(param2==0) {
                    } else {
                        $("#reporte").load('generareportearrendamiento.php',{mes:param, ano:param2});
                    }
                })
            });
        }*/
  
 
    
 /* $(document).ready(function() {
            $('#idenpara').onkeyup( function(event) {   
           
                var texto = document.getElementById("idenpara").value;
                var contarcarac= texto.split("_");
                var contar=contarcarac.length;
              if(contar>1)
                {
                  alert();
                }
              
              else{
               
                $.getJSON("buscarcontribuyente.php",{parametro:$("#idenpara").val()}, function(id){
                 $("#nombrear").val(contr.nombrear);
                 $("#nombrear1").val(contr.nombrear1);
                  $("#apellidoar").val(contr.apellidoar);
                  $("#apellidoar1").val(contr.apellidoar1);

                  });
                  }
                   });
                  });*/

  /*$(document).ready(function() {
      $("#idenpara").keyup(function(e){
      
          var url="buscarcontribuyente.php";
          $.getJSON(url,{ parametro : $("#idenpara").val() }, function(product){
            
              $.each(product, function(i, contr){
               $("#nombrear").val(contr.nombrear);
                $("#nombrear1").val(contr.nombrear1);
                 $("#apellidoar").val(contr.apellidoar);
                  $("#apellidoar1").val(contr.apellidoar1);
              });
            });

        });
    });

   $(document).ready(function() {
      $("#identidad1").keyup(function(e){
      
          var url="buscarcontribuyenteac.php";
          $.getJSON(url,{ parame : $("#identidad1").val() }, function(product){
            
              $.each(product, function(i, contr){
               $("#nombre1ac").val(contr.nombre1ac);
                $("#nombre2ac").val(contr.nombre2ac);
                 $("#apellido1ac").val(contr.apellido1ac);
                  $("#apellido2ac").val(contr.apellido2ac);
              });
            });

        });
    });*/

/* $(document).ready(function() {
            $('#idenpara').onkeyup( function(event) {   
           
                var texto = document.getElementById("idenpara").value;
                var contarcarac= texto.split("_");
                var contar=contarcarac.length;
              if(contar>1)
                {
  
                }
              
              else{
               
                $.getJSON("buscarcontribuyente.php",{parametro:$("#idenpara").val()}, function(id){
                 $("#nombrear").val(contr.nombrear);
                 $("#nombrear1").val(contr.nombrear1);
                  $("#apellidoar").val(contr.apellidoar);
                  $("#apellidoar1").val(contr.apellidoar1);

                  });
                  }
                   });
                  });



/*var parametro = false; //aqui seteamos false como valor de entrada
$("#idenpara").keyup(function() {
    if (this.value.length > 2 && !parametro) { //comprobamos que el user como minimo haya introducido 2 caracteres y que peticion_en_curso no sea true
        parametro = true;//cambiamos peticion en curso antes de enviar petición ajax
        $.ajax({
            type: "POST",
            url: "buscarcontribuyente.php",
            dataType: "json",
            success: function(data) {
                parametro = false;//cuando se completa la peticion cambiamos de nuevo a false
                //Codigo respuesta!
            }
        });
    }
});*/
</script>
  


</html>