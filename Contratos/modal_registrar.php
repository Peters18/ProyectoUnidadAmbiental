<form id="guardarDatos">
  <div class="modal fade" id="dataRegister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel">Nuevo Contrato</h4>
        </div>
        <div class="modal-body">
        <div id="datos_ajax_register"></div>
          <div class="form-group">

          
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">N° Contrato:</label>
                       <?php 
                         include('../Cn/Conexion.php');
                     $buscar1=mysqli_query($db,"SELECT COUNT(*) as conteo FROM contratos;");
                    $row=mysqli_fetch_array($buscar1);
                    $total = $row['conteo'] ;
                  
                    if ($total==0) {
                      $total1=1;
                      # code...
                    }else{$total1=$total+1;
                     

                    }
                     echo '
                    
              <input type="text" class="form-control has-feedback-left" id="numcontrato" name="numcontrato"  maxlength="45"  value="'.$total1.'" readonly />
                     

                     ';
                    ?>
                                                               
              
              <span class="fa fa-barcode form-control-feedback left" aria-hidden="true"></span>
            </div>
            
          <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha:</label>
              <input type="date" class="form-control has-feedback-left" id="fecha" name="fecha"  autocomplete="off" readonly value="<?php echo date("Y-m-d"); ?>"  />
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
           
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Identidad:</label>
              <input type="text" class="form-control has-feedback-left" id="identidad" name="identidad" data-inputmask="'mask' : '9999-9999-99999'" autocomplete="off">
              <span class="fa fa-filter form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Nombre Completo:</label>
              <input type="text" class="form-control has-feedback-left" id="nombre" name="nombre" maxlength="45" readonly>

              <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
            </div>
           
           
          </div>
          <div class="form-group">
<?php 
                         include('../Cn/Conexion.php');
                     $traerjefe=mysqli_query($db,"SELECT AlVarNombre FROM alcalde;");
                       while ($resultado=mysqli_fetch_array($traerjefe)) {
                    
                     echo '
              <input type="hidden" class="form-control has-feedback-left" id="alcalde" name="alcalde"  maxlength="45"  value="'.$resultado['AlVarNombre'].'" readonly />  ';
                     }
                    ?>   
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Tipo De Rubro:</label>
              <input type="text" class="form-control has-feedback-left" id="tipor" name="tipor" maxlength="45" autocomplete="off" >
              <span class="fa fa-location-arrow form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha Inicio:</label>
            <input type="date" class="form-control has-feedback-left" id="fechai" name="fechai"  autocomplete="off">
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
       
          </div>

           <div class="form-group">
          <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Duración de Contrato (Meses):</label>
            <input type="number" min="1" max="12" class="form-control has-feedback-left" id="duracion" name="duracion"  autocomplete="off">
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
            
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Fecha Final:</label>
            <input type="date" class="form-control has-feedback-left" id="fechaf" name="fechaf"  autocomplete="off" readonly="">
              <span class="fa fa-calendar form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
        

            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Monto A Pagar:</label>
            <input type="number" min="1" class="form-control has-feedback-left" id="pago" name="pago" maxlength="45" autocomplete="off">
              <span class="fa fa-money form-control-feedback left" aria-hidden="true"></span>
            </div>
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Empleado:</label>
           <input type="text" class="form-control has-feedback-left" id="empleado" name="empleado" maxlength="45" autocomplete="off" value="<?php echo ' '.$_SESSION['Nombre'].' '.$_SESSION['Apellido'].'';?>" readonly>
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
