<form id="guardarDatos">
  <div class="modal fade" id="dataRegister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <?php
            include('../cn/Conexion.php');
            $tildes = $db->query("SET NAMES 'utf8'");
            $querySoli = mysqli_query($db,"SELECT COUNT(SolpVarNumSol) AS numeroSolicitud FROM solicitudpago");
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
          <h4 class="modal-title" id="exampleModalLabel">Agregar Solicitud De Pago</h4>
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
              <input type="text" class="form-control has-feedback-left" id="fechaact" name="fechaact" value="<?php echo $fecha1;?>" readonly>
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
           
            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Identidad:</label>
              <input type="text" class="form-control has-feedback-left" id="identidad" name="identidad" data-inputmask="'mask' : '9999-9999-99999'" autocomplete="off">
              <span class="fa fa-filter form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Nombre Completo:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre" name="nombre" maxlength="45" autocomplete="off"  readonly="">

              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
 </div>
        <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Asunto:</label>
               <textarea id="asunto" class="form-control has-feedback-left" name="asunto"></textarea>
              <span class="fa fa-font form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>

       <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha Inicio:</label>
               <input type="date" class="form-control has-feedback-left" id="fechai" name="fechai"  autocomplete="off">
              <span class="fa fa-filter form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha Final:</label>
              <input type="date" class="form-control has-feedback-left" id="fechaf" name="fechaf"  autocomplete="off">

              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
        </div>

            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Monto A Pagar:</label>
            <input type="text" class="form-control has-feedback-left" id="pago" name="pago" maxlength="45" autocomplete="off">
              <span class="fa fa-money form-control-feedback left" aria-hidden="true"></span>
            </div>
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label">Dirigido A:</label>
              <input type="text" class="form-control has-feedback-left" id="administradorReg" name="administradorReg" >
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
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
              <input type="text" class="form-control has-feedback-left" id="empleado" name="empleado" maxlength="15" value="<?php echo ' '.$_SESSION['Nombre'].' '.$_SESSION['Apellido'].'';?>" readonly >
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
                
           <div id="n"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color: #E74C3C; color: white; margin-top: 25px">Cerrar</button>
          <button type="submit" class="btn btn-primary" style="background-color: gray; border-color: gray; margin-top: 25px">Guardar datos</button>
        </div>
      </div>
    </div>
  </div>
</form>
