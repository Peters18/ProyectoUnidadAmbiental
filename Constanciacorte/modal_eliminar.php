<form id="eliminarDatos">
  <div class="modal fade" id="dataDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
         <h2 class="text-center text-muted" style="color: white">¿Esta seguro?</h2>
        </div>
        <div class="modal-body">
          <input type="hidden" id="id" name="id">
          <p class="lead text-muted text-center" style="display: block;margin:10px">Esta acción eliminará de forma permanente el registro. Deseas continuar?</p>
          <div class="modal-footer">
            <button type="button" class="btn btn-lg btn-default" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-lg btn-primary">Aceptar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>