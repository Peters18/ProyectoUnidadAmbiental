<form id="guardarDatos">
  <div class="modal fade" id="dataRegister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <?php
            include('../cn/Conexion.php');
            $tildes = $db->query("SET NAMES 'utf8'");
            $querySoli = mysqli_query($db,"SELECT COUNT(SolVarNumeroSoli) AS numeroSolicitud FROM solicitud");
            $rowSoli = mysqli_fetch_array($querySoli);
            $numeroSolicitud = $rowSoli['numeroSolicitud'] + 1;

            date_default_timezone_set('UTC');
            date_default_timezone_set("America/Mexico_City");
            //$hora = strftime("%I:%M:%S %p", strtotime($timestamp));Descomentar en caso de requerir hora
            setlocale(LC_TIME, 'spanish');
            $fechaActual = date("Y-m-d G:i:s");
            $fecha1 = strftime("%d de %B del %Y", strtotime($fechaActual));

            $queryJefe = mysqli_query($db,"SELECT * FROM jefedepto");
            $rowJefe = mysqli_fetch_array($queryJefe);
            $nombreJefe = $rowJefe['JefVarNombre'];

          ?>
          <center><h4 class="modal-title" id="exampleModalLabel">Registro de Solicitud</h4></center>
        </div>
        <div class="modal-body">
        <div id="datos_ajax_register"></div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> N° de Solicitud:</label>
              <input type="text" class="form-control has-feedback-left" id="numeroReg" name="numeroReg" value="<?php echo $numeroSolicitud;?>" maxlength="10" readonly>
              <span class="fa fa-sort-numeric-asc form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Fecha Actual:</label>
              <input type="text" class="form-control has-feedback-left" id="fechaact" name="fechaact" value="<?php echo $fecha1;?>" readonly >
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
          <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label">Dirigido A:</label>
              <input type="text" class="form-control has-feedback-left" id="administradorReg" name="administradorReg" >
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
               <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Fecha y Hora de Solicitud:</label>
              <input type="datetime-local" class="form-control has-feedback-left" id="fechaReg" name="fechaReg"  >
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Asuntos:</label>
              <textarea class="form-control has-feedback-left" id="asuntosReg" name="asuntosReg"></textarea>
              <span class="fa fa-list form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Jefe:</label>
              <input type="text" class="form-control has-feedback-left" id="jefeReg" name="jefeReg" value="<?php echo $nombreJefe;?>" readonly>
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
             <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
             
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Nombre Empleado:</label>
              <input type="text" class="form-control has-feedback-left" id="idReg" name="idReg" maxlength="15" value="<?php echo ' '.$_SESSION['Nombre'].' '.$_SESSION['Apellido'].'';?>" readonly>
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color: #E74C3C; color: white; margin-top: 25px">Cerrar</button>
          <button type="submit" class="btn btn-primary" style="background-color: gray; border-color: gray; margin-top: 25px">Guardar datos</button>
        </div>
      </div>
    </div>
  </div>
</form>