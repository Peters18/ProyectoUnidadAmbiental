<form id="guardarDatos">
  <div class="modal fade" id="dataRegister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel">Agregar Contribuyente</h4>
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
              <label class="control-label"> Sexo:</label>
              <select class="form-control has-feedback-left" id="sexo" name="sexo">
              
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
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Estado Civil:</label>
             <select class="form-control has-feedback-left" id="estadcivil" name="estadcivil">
               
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
              <input type="text" class="form-control has-feedback-left" id="municipio" name="municipio"  autocomplete="off">
              <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Departamento:</label>
              <input type="text" class="form-control has-feedback-left" id="departamento" name="departamento" maxlength="45" autocomplete="off">
              <span class="fa fa-map-marker form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Ocupación:</label>
              <input type="text" class="form-control has-feedback-left" id="ocupacion" name="ocupacion" maxlength="45" autocomplete="off">
              <span class="fa fa-briefcase form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color: #E74C3C; color: white; margin-top: 25px">Cerrar</button>
          <button type="submit" class="btn btn-primary" id="limpio" style="background-color: gray; border-color: gray; margin-top: 25px">Guardar datos</button>
        </div>
      </div>
    </div>
  </div>
</form>