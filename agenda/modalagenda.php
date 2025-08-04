 <!-- calendar modal -->
    <div id="calendario1" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Evento</h4>
          </div>
          <div class="modal-body">
            <div id="testmodal" style="padding: 5px 20px;">
              <form id="formguardar" class="form-horizontal calender" role="form">
                <div class="form-group">
                  <label class="col-sm-3 control-label">Evento</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" id="evento" name="evento"><div hidden="">
                    <input type="text" class="form-control" id="fechainicial" name="fechainicial">
                     <input type="text" class="form-control" id="fechafinal" name="fechafinal">
                      <input type="text" class="form-control" id="horainicial" name="horainicial">
                     <input type="text" class="form-control" id="horafinal" name="horafinal"></div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-3 control-label">Descripción</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" style="height:55px;" id="descripcion" name="descripcion"></textarea>
                  </div>
                   </div>
                    <div class="form-group">
                  <label class="col-sm-3 control-label">Lugar</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" style="height:55px;" id="lugar" name="lugar"></textarea>
                  </div>
                   </div>
                    <div class="form-group">
                  <label class="col-sm-3 control-label">Recursos Necesarios</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" style="height:55px;" id="recursos" name="recursos"></textarea>
                  </div>
                   </div>
                   
              </form>
              <div id="errores" style=""></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default antoclose" data-dismiss="modal">Cerrar</button>
            <button type="button" id="guarda" class="btn btn-primary antosubmit">Guardar</button>
          </div>
        </div>
      </div>
    </div>
    <div id="calendarioeditar" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel2">Modificar</h4>
          </div>
          <div class="modal-body">

            <div id="testmodal2" style="padding: 5px 20px;">
              <form id="formeditar" class="form-horizontal calender" role="form">
                <div class="form-group">
                  <label class="col-sm-3 control-label">Título:</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" id="evento2" name="evento2">
                  </div>
                </div>
              <div hidden="">
                <input type="text" name="id2" id="id2">
                    <input type="text" class="form-control" id="fechainicial2" name="fechainicial2">
                     <input type="text" class="form-control" id="fechafinal2" name="fechafinal2">
                      <input type="text" class="form-control" id="horainicial2" name="horainicial2">
                     <input type="text" class="form-control" id="horafinal2" name="horafinal2"></div>
           
                <div class="form-group">
                  <label class="col-sm-3 control-label">Descripción:</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" style="height:55px;" id="descripcion2" name="descripcion2"></textarea>
                  </div>
                </div>
                 <div class="form-group">
                  <label class="col-sm-3 control-label">Lugar</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" style="height:55px;" id="lugar2" name="lugar2"></textarea>
                  </div>
                   </div>
                    <div class="form-group">
                  <label class="col-sm-3 control-label">Recursos Necesarios</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" style="height:55px;" id="recursos2" name="recursos2"></textarea>
                  </div>
                   </div>

              </form>
            </div>
          </div>
          <div class="modal-footer">
            
            <button type="button" id="editar" class="btn btn-primary antosubmit2">Modificar</button>
             <button type="button" id="eliminar" class="btn btn-primary antosubmit2">Eliminar</button>
             <button type="button" class="btn btn-default antoclose2" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

    <div id="fc_create" data-toggle="modal" data-target="#CalenderModalNew"></div>
    <div id="fc_edit" data-toggle="modal" data-target="#CalenderModalEdit"></div>
    <!-- /calendar modal -->
        

   