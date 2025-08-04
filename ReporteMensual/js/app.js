
	/*$(document).ready(function () {
		$("#filtro").keyup(function(event) {
			var parametros = document.getElementById("filtro").value;
			$("#loader").fadeIn('slow');
			$.ajax({
				url:'paises_ajax.php',
				data: parametros,
			 	beforeSend: function(objeto){
					$("#loader").html("<img src='loader.gif'>");
				},
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$("#loader").html("");
				}
			})
		})
	})*/


/*$(buscar_datos());

function buscar_datos(consulta){
	$.ajax({
		url:'buscarcontribuyente.php',
		type: 'POST',
		data: 'html',
		data: {consulta: consulta},
	})
	.done(function(respuesta){
		$("#datos_ajax_register").html(respuesta);
		})
	.fail(function(){
		console.log("error");
	})
}

$(document).on('keyup', '#idenpara', function(){
    var valor = $(this).val();

    if (valor != "") {
    	buscar_datos(valor);
    }else{
    	buscar_datos();
    }
});*/


	 



function load(page){
	var parametros = {"action":"ajax","page":page};
	$("#loader").fadeIn('slow');
	$.ajax({
		url:'load_armas.php',
		data: parametros,
		 beforeSend: function(objeto){
		$("#loader").html("<img src='loader.gif'>");
		},
		success:function(data){
		
			$(".outer_div").html(data).fadeIn('slow');
			$("#loader").html("");
		}
	})
}

$( "#filterButton" ).click(function( event ) {
	filtrado();
});

$( "#filter" ).keyup(function( event ) {
	var x = event.keyCode;
    if (x == 13) {  // 27 is the ESC key
        filtrado();
    }
});

function filtrado() {
	var parametros = $("#filter").serialize();
	$.ajax({
		type: "POST",
		url: "BuscarArma.php",
		data: parametros,
		beforeSend: function(objeto){
			$("#loader").html("<img src='loader.gif'>");
		},
		success: function(datos){
		
			$(".outer_div").html(datos).fadeIn('slow');
			$("#loader").html("");		
		}
	});
	event.preventDefault();
}

$('#dataUpdate').on('show.bs.modal', function (event) {
	var button = $(event.relatedTarget) // Botón que activó el modal
	//var id = button.data('id') // Extraer la información de atributos de datos
	var registro1 = button.data('registro1')
	var codigo1 = button.data('codigo1') // Extraer la información de atributos de datos
	var dia1 = button.data('dia1') // Extraer la información de atributos de datos
	var mes1 = button.data('mes1') // Extraer la información de atributos de datos
	var ano1 = button.data('ano1') // Extraer la información de atributos de datos
	var identidad1 = button.data('identidad1') // Extraer la información de atributos de datos
	var nombre1ac = button.data('nombre1ac') // Extraer la información de atributos de datos
	var nombre2ac = button.data('nombre2ac') // Extraer la información de atributos de datos
	var apellido1ac = button.data('apellido1ac') // Extraer la información de atributos de datos
	var apellido2ac = button.data('apellido2ac')
	var tipo1 = button.data('tipo1')
	var calibre1 = button.data('calibre1')
	var marca1 = button.data('marca1')
	var serie1 = button.data('serie1')
	var color1 = button.data('color1')
	var tomo1 = button.data('tomo1')
	var folio1 = button.data('folio1')
	var observaciones1 = button.data('observaciones1')
	var pago1 = button.data('pago1')
	//var correoe = button.data('correoe') // Extraer la información de atributos de datos
	//var ncuenta = button.data('ncuenta') // Extraer la información de atributos de datos
	//var salario = button.data('salario') // Extraer la información de atributos de datos
	//var escuela = button.data('escuela') // Extraer la información de atributos de datos

	var modal = $(this)
	modal.find('.modal-title').text('Modificar Registro:'+registro1)
	modal.find('.modal-body #registro1').val(registro1)
	modal.find('.modal-body #codigo1').val(codigo1)
	modal.find('.modal-body #dia1').val(dia1)
	modal.find('.modal-body #mes1').val(mes1)
	modal.find('.modal-body #ano1').val(ano1)
	modal.find('.modal-body #identidad1').val(identidad1)
	modal.find('.modal-body #nombre1ac').val(nombre1ac)
	modal.find('.modal-body #nombre2ac').val(nombre2ac)
	modal.find('.modal-body #apellido1ac').val(apellido1ac)
	modal.find('.modal-body #apellido2ac').val(apellido2ac)
	modal.find('.modal-body #tipo1').val(tipo1)
	modal.find('.modal-body #calibre1').val(calibre1)
	modal.find('.modal-body #marca1').val(marca1)
	modal.find('.modal-body #serie1').val(serie1)
	modal.find('.modal-body #color1').val(color1)
	modal.find('.modal-body #tomo1').val(tomo1)
	modal.find('.modal-body #folio1').val(folio1)
	modal.find('.modal-body #observaciones1').val(observaciones1)
	modal.find('.modal-body #pago1').val(pago1)

	//modal.find('.modal-body #correoe').val(correoe)
	//modal.find('.modal-body #ncuenta').val(ncuenta)
	//modal.find('.modal-body #salario').val(salario)
	//modal.find('.modal-body #escuela').val(escuela)
	//modal.find('.modal-body #registro1').val(registro1)
	$('.alert').hide();//Oculto alert
})
		
$('#dataDelete').on('show.bs.modal', function (event) {
  	var button = $(event.relatedTarget) // Botón que activó el modal
  	var id = button.data('id') // Extraer la información de atributos de datos
  	var modal = $(this)
  	modal.find('#id').val(id)
})

$( "#actualidarDatos" ).submit(function( event ) {
	var parametros = $(this).serialize();
	$.ajax({
		type: "POST",
		url: "modificar.php",
		data: parametros,
		beforeSend: function(objeto){
			$("#datos_ajax").html("Mensaje: Cargando...");
		},
		success: function(datos){
			$("#datos_ajax").html(datos);
			var test = datos.val();
			if (test != "Error! El numero de cuenta esta registrada a nombre de otro maestro") {
				$('input[type="text"]').val('');
				$('input[type="number"]').val('');
				$('input[type="email"]').val('');
				$('textarea').val('');
			}
			load(1);
		}
	});
	event.preventDefault();
});
		
$( "#guardarDatos" ).submit(function( event ) {
	var parametros = $(this).serialize();
	$.ajax({
		type: "POST",
		url: "agregar.php",
		data: parametros,
		beforeSend: function(objeto){
			$("#datos_ajax_register").html("Mensaje: Cargando...");
		},
		success: function(datos){
			load(1);
			$("#datos_ajax_register").html(datos);
			var test = datos.val();
			if ((test != "Error! El número de indentidad ya existe, verifique los datos.")||(test != "Error! El numero de cuenta esta registrada a nombre de otro maestro")) {
				$('input[type="text"]').val('');
				$('input[type="number"]').val('');
				$('input[type="email"]').val('');
				$('textarea').val('');
			}
			
		}
	});
	event.preventDefault();
});
		
		$( "#eliminarDatos" ).submit(function( event ) {
		var parametros = $(this).serialize();
			 $.ajax({
					type: "POST",
					url: "eliminar.php",
					data: parametros,
					 beforeSend: function(objeto){
						$(".datos_ajax_delete").html("Mensaje: Cargando...");
					  },
					success: function(datos){
					load(1);
					$(".datos_ajax_delete").html(datos);
					
					$('#dataDelete').modal('hide');

				  }
			});
		  event.preventDefault();
		});

		$( "#identidadBuscar" ).keyup(function( event ) {
		alert(parametros);
			 $.ajax({
					type: "POST",
					url: "buscar.php",
					data: parametros,
					 beforeSend: function(objeto){
						$("#loader").html("<img src='loader.gif'>");
					  },
					success: function(datos){
					$(".outer_div").html(datos).fadeIn('slow');
					$("#loader").html("");
					
				  }
			});
		  event.preventDefault();
		});

/*
$(document).ready(function() {
            $('#identidad').keyup( function(event) {   
           
                var texto = document.getElementById("identidad").value;
                   var contarcarac= texto.split("_");
                var contar=contarcarac.length;
              if(contar>1)
                {
  
                }
              
              else{
               
                $.getJSON("buscarcontribuyente.php",{ parametro :  $("#identidad").val()}, function(id){
                  
                   $("#nombre1").val(contr.nombre1);
                   $("#nombre2").val(contr.nombre);
                  $("#apellido1").val(contr.apellido1);
                  $("#apellido2").val(contr.apellido2);

                  });
                  }
                  });
                });*/


/*$(function() {
     $("#identidad").keyup(function(event){
        $.get("buscarcontribuyente.php",{ parametro: $("#identidad").val()},function(data){
            $("#identidad").val(data.parametro);
        },"json");
                  $("#nombre1").val(contr.nombre1);
                  $("#nombre2").val(contr.nombre);
                  $("#apellido1").val(contr.apellido1);
                  $("#apellido2").val(contr.apellido2);
     });
 });*/