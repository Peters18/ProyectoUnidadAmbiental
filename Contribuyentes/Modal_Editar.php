<form id="actualidarDatos">
  <div class="modal fade" id="dataUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel"> Modificar Contribuyente:</h4>
        </div>
        <div class="modal-body">
        <div id="datos_ajax"></div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Identidad:</label>
              <input type="text" class="form-control has-feedback-left" id="id" name="id" data-inputmask="'mask' : '9999-9999-99999'" autocomplete="off">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
              <input type="hidden" id="codigo" name="codigo">
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Primer Nombre:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre1" name="nombre1" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Segundo Nombre:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre2" name="nombre2" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Primer Apellido:</label>
              <input type="text" class="form-control has-feedback-left" id="apellido1" name="apellido1" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Segundo Apellido:</label>
              <input type="text" class="form-control has-feedback-left" id="apellido2" name="apellido2" maxlength="45">
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Sexo:</label>
              <select class="form-control has-feedback-left" id="sexo1" name="sexo1">
            
                <option>F</option>
                <option>M</option>
               
              </select>
              <span class="fa fa-eye form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Dirección:</label>
              <textarea class="form-control has-feedback-left" id="direccion1" name="direccion1"></textarea>
              <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Número Teléfonico:</label>
              <input type="text" class="form-control has-feedback-left" id="ntelefono1" name="ntelefono1" data-inputmask="'mask' : '9999-9999'" autocomplete="off">
              <span class="fa fa-phone form-control-feedback left" aria-hidden="true"></span>
            </div>

            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Estado Civil:</label>
             <select class="form-control has-feedback-left" id="estadocivil1" name="estadocivil1">
              
               <option> Casado (a) </option>
               <option> Soltero (a)</option>
               <option> Union Libre </option>
             </select>
               
             
              <span class="fa fa-heart-o form-control-feedback left" aria-hidden="true"></span>
            </div>

            
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Municipio:</label>
              <input type="text" class="form-control has-feedback-left" id="municipio1" name="municipio1"  autocomplete="off">
              <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Departamento:</label>
              <input type="text" class="form-control has-feedback-left" id="departamento1" name="departamento1" maxlength="45" autocomplete="off">
              <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Ocupación:</label>
              <input type="text" class="form-control has-feedback-left" id="ocupacion1" name="ocupacion1" maxlength="45" autocomplete="off">
              <span class="fa fa-briefcase form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="margin-right: 10px">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color: #E74C3C; color: white; margin-top: 25px">Cerrar</button>
          <button type="submit" class="btn btn-primary" style="background-color: gray; border-color: gray; margin-top: 25px">Actualizar datos</button>
        </div>
      </div>
    </div>
  </div>
</form>