   //Eventos FullCalendar
         $('#agenda').fullCalendar({
                  eventRender: function(eventObj, $el) {
                  $el.popover({
                              title: eventObj.title,
                              content: eventObj.description,
                              trigger: 'hover',
                              placement: 'top',
                              container: 'body'
                             });
                  },

                  slotLabelFormat:'hh:mm:a',
                  selectable: true,
                             header: {
                                    left: 'prev,next',
                                    center: 'title',
                                    right: ''
                                  },
  
          select: function(startDate, endDate) {
                             $('#calendario1').modal('show');
                             var fechaf=endDate.format();
                             var fechai=startDate.format();
                             const dias = moment(fechaf).diff(moment(fechai), 'days');
                                         if(dias==1){
                                            $("#fechainicial").val(fechai);
                                         }else{
                                             $("#fechainicial").val(fechai);
                                               $("#fechafinal").val(fechaf);
                                             }
                                          },   
                                          eventLimit: true, 
                                 views: {
                                          agenda: {
                                                  eventLimit: 6
                                                  }
                                          },
                                  eventClick: function(calEvent, jsEvent, view) {
                                               $('#calendarioeditar').modal('show');
                                               $("#evento2").val(calEvent.title);
                                               $("#id2").val(calEvent.id);
                                               $("#fechainicial2").val(calEvent.start.format());
                                               $("#descripcion2").val(calEvent.description);
                                                $("#lugar2").val(calEvent.lugar);
                                                 $("#recursos2").val(calEvent.recursos);
                                                        }
                                          });

              // Guardar eventos a realizar
             $("#guarda").click(function(){
                         var parametros = $("#formguardar").serialize();
                         
                            $.ajax({
                            type: "POST",
                            url: "guardaragenda.php",
                            data: parametros,
                        
                            beforeSend: function(objeto){
                             },
                            success: function(datos){
                            $("#errores").html(datos);
                           
                       
                           location.reload();
                            }
                          });
                       event.preventDefault();
                      });
             // Eliminar Evento
                      $("#eliminar").click(function(){
                         var parametros = $("#formeditar").serialize();
                            $.ajax({
                            type: "POST",
                            url: "eliminar.php",
                            data: parametros,
                        
                            beforeSend: function(objeto){
                             
                            
                            },
                            success: function(datos){
                            $("#errores").html(datos);
                            location.reload();
                 
                            }
                          });
                     event.preventDefault();
                          });
                      // Editar Evento
                                   // Eliminar Evento
                      $("#editar").click(function(){
                         var parametros = $("#formeditar").serialize();
                            $.ajax({
                            type: "POST",
                            url: "modificar.php",
                            data: parametros,
                            beforeSend: function(objeto){
                            },
                            success: function(datos){
                            $("#errores").html(datos);
                            location.reload();
                 
                            }
                          });
                     event.preventDefault();
                          });
                      //Función para llenar calendario con eventos de la BD
                     function llenarcalendario(){
                              $.getJSON("traereventos.php",function(id){
                              $.each(id, function(i,cal){
                                $('#agenda').fullCalendar('renderEvent',
                                       {
                                            id: cal.id1,
                                            title: cal.evento,
                                            start: cal.fechainicial,
                                            end: cal.fechafinal,
                                            description:cal.descripcion,
                                              lugar:cal.lugar,
                                              recursos:cal.recursos,
                                      }, 
                                    true); 
                                    });
                            });
                            }

