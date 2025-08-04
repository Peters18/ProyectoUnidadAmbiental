<form id="guardarDatos">
  <div class="modal fade" id="dataRegister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel">Agregar Maestro</h4>
        </div>
        <div class="modal-body">
        <div id="datos_ajax_register"></div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Identidad:</label>
              <input type="text" class="form-control has-feedback-left" id="idA" name="idA" data-inputmask="'mask' : '9999-9999-99999'" autocomplete="off">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Primer Nombre:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre1A" name="nombre1A" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Segundo Nombre:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre2A" name="nombre2A" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Primer Apellido:</label>
              <input type="text" class="form-control has-feedback-left" id="apellido1A" name="apellido1A" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Segundo Apellido:</label>
              <input type="text" class="form-control has-feedback-left" id="apellido2A" name="apellido2A" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Correo Electrónico:</label>
              <input type="email" class="form-control has-feedback-left" id="correoeA" name="correoeA" maxlength="45" autocomplete="off">
              <span class="fa fa-at form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Dirección:</label>
              <textarea id="direccionA" class="form-control has-feedback-left" name="direccionA"></textarea>
              <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Número Teléfonico:</label>
              <input type="text" class="form-control has-feedback-left" id="ntelefonoA" name="ntelefonoA" data-inputmask="'mask' : '9999-9999'" autocomplete="off">
              <span class="fa fa-phone form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Número Teléfonico Referencia:</label>
              <input type="text" class="form-control has-feedback-left" id="ntelefonorA" name="ntelefonorA" data-inputmask="'mask' : '9999-9999'" autocomplete="off">
              <span class="fa fa-phone form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Número de Cuenta:</label>
              <input type="text" class="form-control has-feedback-left" id="ncuentaA" name="ncuentaA" maxlength="45" autocomplete="off">
              <span class="fa fa-bank form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Salario:</label>
              <input type="number" class="form-control has-feedback-left" id="salarioA" name="salarioA" maxlength="45" autocomplete="off">
              <span class="fa fa-money form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Escuela:</label>
              <?php
              include("../cn/conexion.php");
              $query = mysqli_query($db,"SELECT nombre FROM escuela");
              ?>
              <select class="form-control has-feedback-left" id="escuelaA" name="escuelaA">
                <?php
                while ($resultado = mysqli_fetch_array($query)) {
                  ?>
                  <option value="<?php echo $resultado['nombre']; ?>"><?php echo $resultado['nombre']; ?></option>
                  <?php
                }
                ?>
              </select>
              <span class="fa fa-bell form-control-feedback left" aria-hidden="true"></span>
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