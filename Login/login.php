<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title >Iniciar Sesión | MDS</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link href="script/bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="script/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="script/bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="script/dist/css/AdminLTE.min.css">
  <!-- Material Design -->
  <link rel="stylesheet" href="script/dist/css/bootstrap-material-design.min.css">
  <link rel="stylesheet" href="script/dist/css/ripples.min.css">
  <link rel="stylesheet" href="script/dist/css/MaterialAdminLTE.min.css">
  <!-- Sweet Alert CSS -->
  <link rel="stylesheet" href="script/plugins/sweet-alert/sweetalert.css">
  <link rel="stylesheet" href="script/dist/css/fonts.css">
  <link rel="icon" href="imagen/favicon.ico" type="image/ico" />
</head>
<body class="hold-transition login-page" style="background-image: url('imagen/fondo.jpeg');background-attachment: fixed; background-size: cover;">
<div class="login-box" style="margin-top: 30px">
  <div class="login-logo">
  	<img src="imagen/favicon.ico" style="width: 20%">
  </div>
  <div class="login-logo">
    <a href="#" style="font-size: 25px; color: gray">Municipalidad de Siguatepeque</a>
  </div>
  <div class="login-logo">
    <a href="#" style="color: gray"><b>Inicio de Sesión</b></a>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Ingresa tus credenciales para Iniciar Sesión</p>

    <!-- <form action="index2.php" method="post"> -->
      <div class="form-group has-feedback">
        <input type="text" class="form-control" id="usuario" placeholder="Usuario" autocomplete="off">
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" class="form-control" id="pass" placeholder="Contraseña" autocomplete="off">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-7">
          <div class="checkbox">
          </div>
        </div>
        <!-- /.col -->
        <div class="col-xs-5">
          <button type="button" class="btn btn-primary btn-raised btn-block btn-flat" id="btnEntrar">Entrar</button>
        </div>
        <div id="x"></div>
        <!-- /.col -->
      </div>
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 3 -->
<script src="script/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="script/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Material Design -->
<script src="script/dist/js/material.min.js"></script>
<script src="script/dist/js/ripples.min.js"></script>
<script>
    $.material.init();
</script>
<!-- bootstrap notify -->
<script src="script/plugins/bootstrap-notify/bootstrap-notify.min.js"></script>
<!-- Sweet Alert -->
<script src="script/plugins/sweet-alert/sweetalert.min.js"></script>
<script type="text/javascript">
  $(document).ready(function () {
    function alertaIngresarDatos(){
      $.notify({
        title: "Error : ",
        message: "Por favor, complete los campos obligatorios",
        icon: 'fa fa-times' 
      },{
        type: "danger"
      });
    }

    function overlay(){
      swal({
        title: "<div class='overlay'><i class='fa fa-refresh fa-spin fa-2x'></i></div>",
        text: "Comprobando las credenciales ingresadas.",
        html: true,
        showCancelButton: false,
        timer: 2000,
        showConfirmButton: false
      });
    }

    function validar(usuario, pass){
      $.ajax({

        url: "login_validar.php",
        data: "usuario=" + usuario + "&pass=" + pass,
        type: "POST",			
        dataType: "html",
        success: function (data) {
          if (data) {
          
            data = data.trim();
     if (data==="1") {
                  swal({
                    title: "<span class='text-green'>¡Sistema de Sueldos y Salarios!</span>",
                    text: "Redirigiendo...",
                    type: "success",
                    html: true,
                    showCancelButton: false,
                    showConfirmButton: false,
                    closeOnConfirm: false
                  });
                  window.setTimeout('location.href="../sueldosysalarios/sueldos/index.php"', 2000);
              } else if (data==="2") {
                  swal({
                    title: "<span class='text-green'>¡Sistema de Justicia Municipal!</span>",
                    text: "Redirigiendo...",
                    type: "success",
                    html: true,
                    showCancelButton: false,
                    showConfirmButton: false,
                    closeOnConfirm: false
                  });
                  //window.setTimeout('location.href="../sueldosysalarios/sueldos/index.php"', 2000);
              } else if (data==="3") {
                  swal({
                    title: "<span class='text-green'>¡Sistema de Biblioteca!</span>",
                    text: "Redirigiendo...",
                    type: "success",
                    html: true,
                    showCancelButton: false,
                    showConfirmButton: false,
                    closeOnConfirm: false

                  });
                  window.setTimeout('location.href="../BibliotecaMunicipal/formularios/agenda/agenda.php"', 2000);
                  //window.setTimeout('location.href="../sueldosysalarios/sueldos/index.php"', 2000);
              } else if (data==="4") {
                  swal({
                    title: "<span class='text-green'>¡Sistema de Ingeniería Municipal!</span>",
                    text: "Redirigiendo...",
                    type: "success",
                    html: true,
                    showCancelButton: false,
                    showConfirmButton: false,
                    closeOnConfirm: false
                  });
                  //window.setTimeout('location.href="../sueldosysalarios/sueldos/index.php"', 2000);
              } else if (data==="5") {
                  swal({
                    title: "<span class='text-green'>¡Sistema de Unidad de Medio Ambiente!</span>",
                    text: "Redirigiendo...",
                    type: "success",
                    html: true,
                    showCancelButton: false,
                    showConfirmButton: false,
                    closeOnConfirm: false
                  });
                  window.setTimeout('location.href="../UnidadAmbiental/agenda/agenda.php"', 2000);
              } else if (data==="0"){
                swal({
                  title: "<span class='text-yellow'>¡Advertencia!</span>",
                  text: "Sus credenciales de acceso han sido deshabilitadas.",
                  type: "warning",
                  html: true,
                  showCancelButton: false,
                  confirmButtonText: "Aceptar",
                  closeOnConfirm: true
                });
              } else if (data==="-1") {
                swal({
                  title: "<span class='text-red'>¡Error!</span>",
                  text: "Las credenciales son inválidas, compruebe los datos ingresados.",
                  type: "error",
                  html: true,
                  showCancelButton: false,
                  confirmButtonText: "Aceptar",
                  closeOnConfirm: true
                });
              } else if (data==="6") {
                swal({
                  title: "<span class='text-red'>¡Error!</span>",
                  text: "No dispone de acceso a este sistema. Por favor consulte con su supervisor.",
                  type: "error",
                  html: true,
                  showCancelButton: false,
                  confirmButtonText: "Aceptar",
                  closeOnConfirm: true
                });
              }
          //   }, 2000);
          // }, 4000);
          } 
          if (!data) {
            swal({
              title: "¡Error!",
              text: "Ha ocurrido un problema, inténtelo más tarde.",
              type: "error",
              showCancelButton: false,
              confirmButtonText: "Aceptar",
              closeOnConfirm: true
            });
          }
        },
        error : function(xhr, status) {
            alert('Disculpe, existió un problema');
        },
        complete : function(xhr, status) {
          // alert('Petición realizada');
          // $.notify({
          // 		title: "Informacion : ",
          // 		message: "Petición realizada!",
          // 		icon: 'fa fa-check' 
          // 	},{
          // 		type: "info"
          // });
        }		
      });
    }

    $("#btnEntrar").click(function(){
      var usuario = $("#usuario").val();
      var pass = $("#pass").val();
      if (usuario=='') {
        $("#usuario").attr('required',true);
        document.getElementById("usuario").focus();
        alertaIngresarDatos();
        return false;
      } else {
        $("#usuario").attr('required',false);
      }

      if (pass=='') {
        $("#pass").attr('required',true);
        document.getElementById("pass").focus();
        alertaIngresarDatos();
        return false;
      } else {
        $("#pass").attr('required',false);
      }
      // setTimeout(overlay(), 2000);
      validar(usuario, pass);
    });
  });
</script>

</body>
</html>