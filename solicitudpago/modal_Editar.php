<form id="actualidarDatos" name="actualidarDatos" enctype="multipart/form-data">
  <div class="modal fade" id="dataUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel"> Modificar Solicitud de Pago:</h4>
        </div>
      <div class="modal-body">
        <div id="datos_ajax"></div>
         <div class="form-group">
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> N° Registro:</label>
              <input type="text" class="form-control has-feedback-left" id="numreg2" name="numreg2"  readonly>
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Fecha del Registro:</label>
              <input type="text" class="form-control has-feedback-left" id="fechaact2" name="fechaact2" readonly >
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
           
            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Identidad:</label>
              <input type="text" class="form-control has-feedback-left" id="identidad2" name="identidad2" data-inputmask="'mask' : '9999-9999-99999'" autocomplete="off">
              <span class="fa fa-filter form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Nombre Completo:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre2" name="nombre2" maxlength="45" >

              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
 </div>
        <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Asunto:</label>
               <textarea id="asunto2" class="form-control has-feedback-left" name="asunto2"></textarea>
              <span class="fa fa-font form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>

       <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha Inicio:</label>
               <input type="date" class="form-control has-feedback-left" id="fechai2" name="fechai2"  autocomplete="off">
              <span class="fa fa-filter form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha Final:</label>
              <input type="date" class="form-control has-feedback-left" id="fechaf2" name="fechaf2"  autocomplete="off">

              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
        </div>

            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Monto A Pagar:</label>
            <input type="text" class="form-control has-feedback-left" id="pago2" name="pago2" maxlength="45" autocomplete="off">
              <span class="fa fa-money form-control-feedback left" aria-hidden="true"></span>
            </div>
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Dirigido A:</label>
              <input type="text" class="form-control has-feedback-left" id="administrador2" name="administrador2"  >
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
           <div class="form-group">
           <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Jefe:</label>
              <input type="text" class="form-control has-feedback-left" id="jefe2" name="jefe2" maxlength="15" readonly="" >
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
             <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Nombre Empleado:</label>
              <input type="text" class="form-control has-feedback-left" id="empleado2" name="empleado2" maxlength="15" readonly="" >
              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
                
           <div id="n"></div>
        </div>
        <div class="modal-footer" style="margin-right: 10px">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="background-color: #E74C3C; color: white; margin-top: 25px">Cerrar</button>
          <button type="submit" class="btn btn-primary" style="background-color: gray; border-color: gray; margin-top: 25px">Actualizar datos</button>
        </div>
      </div>
    </div>
  </div>
</form>