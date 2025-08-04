<form id="guardarDatos">
  <div class="modal fade" id="dataRegister" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="background-color: #E5E7E9">
        <div class="modal-header" style="background-color: gray; color: white">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="exampleModalLabel">Agregar Constancia</h4>
        </div>
        <div class="modal-body">
        <div id="datos_ajax_register"></div>
          <div class="form-group">

          
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">N° Constancia:</label>
                               <?php 
                         include('../Cn/Conexion.php');
                     $buscar1=mysqli_query($db,"SELECT COUNT(*) as conteo FROM constanciacorte;");
                     $buscar2=mysqli_query($db,"SELECT COUNT(*) as conteo FROM constanciadesechos;");
                     $buscar3=mysqli_query($db,"SELECT COUNT(*) as conteo FROM constanciapozo;");
                      $sd=1;
                    $row=mysqli_fetch_array($buscar1);$row2=mysqli_fetch_array($buscar2);$row3=mysqli_fetch_array($buscar3);
                    $total = $row['conteo'] + $row2['conteo'] + $row3['conteo']+1;
                  
                    if ($total==0) {
                      $total1=1;
                      # code...
                    }else{$total1=$total;
                     

                    }
                     echo '
                    
              <input type="text" class="form-control has-feedback-left" id="numconstancia" name="numconstancia"  maxlength="45"  value="'.$total1.'" readonly />
                     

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
                     $traerjefe=mysqli_query($db,"SELECT JefVarNombre FROM jefedepto;");
                       while ($resultado=mysqli_fetch_array($traerjefe)) {
                    
                     echo '
              <input type="hidden" class="form-control has-feedback-left" id="jefe" name="jefe"  maxlength="45"  value="'.$resultado['JefVarNombre'].'" readonly />  ';
                     }
                    ?>   

            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Lugar a Realizarse:</label>
              <input type="text" class="form-control has-feedback-left" id="lugar" name="lugar" maxlength="45" autocomplete="off">
              <span class="fa fa-location-arrow form-control-feedback left" aria-hidden="true"></span>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Categoría:</label>
              <input type="text" class="form-control has-feedback-left" id="categoria" name="categoria" maxlength="45" value="Corte De Árbol" readonly="" >
              <span class="fa fa-ellipsis-v form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>

           <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Tipo de Arbol:</label>
            <input type="text" class="form-control has-feedback-left" id="tipoa" name="tipoa"  autocomplete="off">
              <span class="fa fa-tree form-control-feedback left" aria-hidden="true"></span>
            </div>
              <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Cantidad de Arboles:</label>
            <input type="number"  min="1" class="form-control has-feedback-left" id="cantidad" name="cantidad"  autocomplete="off">
              <span class="fa fa-leaf form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>
        
          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Observaciones:</label>
               <textarea id="observaciones" class="form-control has-feedback-left" name="observaciones"></textarea>
              <span class="fa fa-font form-control-feedback left" aria-hidden="true"></span>
            </div>
             <div class="col-md-12 col-sm-12 col-xs-12 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Recomendaciones:</label>
              <textarea id="recomendacion" class="form-control has-feedback-left" name="recomendacion"></textarea>
              <span class="fa fa-font form-control-feedback left" aria-hidden="true"></span>
            </div>
          </div>

            <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-6 form-group has-feedback">
              <label class="control-label" style="color: red"><b>*</b></label>
              <label class="control-label">Monto Pagado:</label>
            <input type="number"  min="0" class="form-control has-feedback-left" id="pago" name="pago" maxlength="45" autocomplete="off">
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
