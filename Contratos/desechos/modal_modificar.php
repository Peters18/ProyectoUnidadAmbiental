<form id="actualidarDatos">
<div class="modal fade" id="dataUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="exampleModalLabel">Modificar Empleado:</h4>
      </div>
      <div class="modal-body">
			<div id="datos_ajax"></div>
          <div class="form-group">
            <label for="nombre1" class="control-label">Primer Nombre:</label>
            <input type="text" class="form-control" id="nombre1" name="nombre1" required maxlength="45">
			<input type="hidden" class="form-control" id="id" name="id">
          </div>
          <div class="form-group">
            <label for="nombre2" class="control-label"> Segundo Nombre:</label>
            <input type="text" class="form-control" id="nombre2" name="nombre2" required maxlength="45">
          </div>
		  <div class="form-group">
            <label for="apellido1" class="control-label"> Primer Apellido:</label>
            <input type="text" class="form-control" id="apellido1" name="apellido1" required maxlength="45">
          </div>
		      <div class="form-group">
            <label for="apellido2" class="control-label"> Segundo Apellido:</label>
            <input type="text" class="form-control" id="apellido2" name="apellido2" required maxlength="45">
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Actualizar datos</button>
      </div>
    </div>
  </div>
</div>
</form>