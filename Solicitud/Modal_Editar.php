<form id="actualidarDatos">
  <div class="modal fade" id="dataUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel"> Modificar Empleado:</h4>
        </div>
        <div class="modal-body">
        <div id="datos_ajax"></div>
          <div class="form-group">
            <div class="col-md-4 col-sm-4 col-xs-4 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> N° de Solicitud:</label>
              <input type="text" class="form-control has-feedback-left" id="numeroEd" name="numeroEd" maxlength="10" readonly>
              <span class="fa fa-sort-numeric-asc form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-8 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Fecha de Solicitud:</label>
              <input type="text" class="form-control has-feedback-left" id="fechaEd" name="fechaEd" readonly>
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <input type="hidden" class="form-control" id="idEd" name="idEd" maxlength="15" readonly>
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Nombre Empleado:</label>
              <input type="text" class="form-control" id="nombreEd" name="nombreEd" readonly>
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Asuntos:</label>
              <textarea class="form-control has-feedback-left" id="asuntosEd" name="asuntosEd"></textarea>
              <span class="fa fa-list form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Jefe:</label>
              <input type="text" class="form-control has-feedback-left" id="jefeEd" name="jefeEd" readonly>
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label"> Administrador:</label>
              <input type="text" class="form-control has-feedback-left" id="administradorEd" name="administradorEd" readonly>
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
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