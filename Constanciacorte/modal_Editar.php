<form id="actualidarDatos" name="actualidarDatos" enctype="multipart/form-data">
  <div class="modal fade" id="dataUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel"> Modificar Constancia:</h4>
        </div>
             <div class="modal-body">
        <div id="datos_ajax"></div>
          <div class="form-group">
<div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">N° Constancia:</label>
              <input type="text" class="form-control has-feedback-left" id="numconstancia1" name="numconstancia1" maxlength="45" readonly>
              <span class="fa fa-barcode form-control-feedback left" aria-hidden="true"></span>
            </div>
          
           
          <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha:</label>
              <input type="date" class="form-control has-feedback-left" id="fecha1" name="fecha1"  autocomplete="off" readonly   />
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
           
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Identidad:</label>
              <input type="text" class="form-control has-feedback-left" id="identidad1" name="identidad1" data-inputmask="'mask' : '9999-9999-99999'" autocomplete="off">
              <span class="fa fa-filter form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Nombre Completo:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre1" name="nombre1" maxlength="45" readonly>

              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
           
           
          </div>
          <div class="form-group">

            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Lugar a Realizarse:</label>
              <input type="text" class="form-control has-feedback-left" id="lugar1" name="lugar1" maxlength="45" >
              <span class="fa fa-location-arrow form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Categoría:</label>
              <input type="text" class="form-control has-feedback-left" id="categoria1" name="categoria1" maxlength="45" readonly>
              <span class="fa fa-ellipsis-v form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>

           <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Tipo de Arbol:</label>
            <input type="text" class="form-control has-feedback-left" id="tipoa1" name="tipoa1"  autocomplete="off">
              <span class="fa fa-tree form-control-feedback left" aria-hidden="true"></span>
            </div>
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Cantidad de Arboles:</label>
            <input type="text" class="form-control has-feedback-left" id="cantidad1" name="cantidad1"  autocomplete="off">
              <span class="fa fa-leaf form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
        
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Observaciones:</label>
               <textarea id="observaciones1" class="form-control has-feedback-left" name="observaciones1"></textarea>
              <span class="fa fa-font form-control-feedback left" aria-hidden="true"></span>
            </div>
             <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Recomendaciones:</label>
              <textarea id="recomendacion1" class="form-control has-feedback-left" name="recomendacion1"></textarea>
              <span class="fa fa-font form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
          <div class="form-group">
          
             <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label"> Recibo Pago:</label>
              <input type="file" accept="image/*" class="" id="foto" name="foto" maxlength="45" autocomplete="off">

              <?php 
                     include('../Cn/Conexion.php');
                     $sqlfoto=mysqli_query($db,"SELECT * from constanciacorte");
                     $row = mysqli_fetch_array($sqlfoto);
                     ?>
              <input type="hidden" id="fotoc1" name="fotoc1" value="<?php echo $row['ConcTextImagen']?>">
              <span class="" aria-hidden="true"></span>
            </div>
         
          </div>

            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Monto Pagado:</label>
            <input type="numer" min="0" class="form-control has-feedback-left" id="pago1" name="pago1" maxlength="45" autocomplete="off">
              <span class="fa fa-money form-control-feedback left" aria-hidden="true"></span>
            </div>
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Empleado:</label>
           <input type="text" class="form-control has-feedback-left" id="empleado1" name="empleado1" maxlength="45" autocomplete="off" readonly="">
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