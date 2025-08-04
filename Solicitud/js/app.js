	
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

function load(page){
	var parametros = {"action":"ajax","page":page};
	$("#loader").fadeIn('slow');
	$.ajax({
		url:'load_solicitud.php',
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
		url: "BuscarSolicitud.php",
		data: parametros,
		beforeSend: function(objeto){
			$("#loader").html("<img src='loader.gif'>");
		},
		success: function(datos){
			$("#loader").html("");	
			$(".outer_div").html(datos).fadeIn('slow');
				
		}
	});
	event.preventDefault();
}

$('#dataUpdate').on('show.bs.modal', function (event) {
	var button = $(event.relatedTarget) // Botón que activó el modal
	var numero = button.data('numero') // Extraer la información de atributos de datos
	var id = button.data('id') // Extraer la información de atributos de datos
	var fecha = button.data('fecha') // Extraer la información de atributos de datos
	var asunto = button.data('asunto') // Extraer la información de atributos de datos
	var jefe = button.data('jefe') // Extraer la información de atributos de datos
	var admin = button.data('admin') // Extraer la información de atributos de datos
	
	var modal = $(this)
	modal.find('.modal-title').text('Modificación de Solicitudes')
	modal.find('.modal-body #numeroEd').val(numero)
	modal.find('.modal-body #idEd').val(id)
	modal.find('.modal-body #fechaEd').val(fecha)
	modal.find('.modal-body #asuntosEd').val(asunto)
	modal.find('.modal-body #jefeEd').val(jefe)
	modal.find('.modal-body #administradorEd').val(admin)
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
			load(0);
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
			$("#datos_ajax_register").html(datos);
			actualizacion();
			load(0);
		}
	});
	event.preventDefault();
});

function actualizacion() {
	var numero = $("#numeroReg").val();
	var tot = parseInt(numero) + 1;
	$("#numeroReg").val(tot);
	$("#asuntosReg").val('');
}
		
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
					$(".datos_ajax_delete").html(datos);
					
					$('#dataDelete').modal('hide');
					load(1);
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
