function load(page){
	var parametros = {"action":"ajax","page":page};
	$("#loader").fadeIn('slow');
	$.ajax({
		url:'load_solicitudp.php',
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
			
			$(".outer_div").html(datos).fadeIn('slow');
			$("#loader").html("");		
		}
	});
	event.preventDefault();
}

$('#dataUpdate').on('show.bs.modal', function (event) {
	var button = $(event.relatedTarget) // Botón que activó el modal
	//var id = button.data('id') // Extraer la información de atributos de datos
	var numreg2 = button.data('numreg2')
	var fechaact2 = button.data('fechaact2') // Extraer la información de atributos de datos
	var identidad2= button.data('identidad2') // Extraer la información de atributos de datos
	var nombre2 = button.data('nombre2')// Extraer la información de atributos de datos
	var asunto2 = button.data('asunto2') // Extraer la información de atributos de datos
	var fechai2 = button.data('fechai2') // Extraer la información de atributos de datos
	var fechaf2 = button.data('fechaf2') // Extraer la información de atributos de datos
	var pago2 = button.data('pago2') // Extraer la información de atributos de datos
	var administrador2 = button.data('administrador2') // Extraer la información de atributos de datos
	var jefe2 = button.data('jefe2') // Extraer la información de atributos de datos
	var empleado2 = button.data('empleado2') // Extraer la información de atributos de datos
	

	
	
	var modal = $(this)
	modal.find('.modal-title').text('Modificar Pedido de Pago')
	modal.find('.modal-body #numreg2').val(numreg2)
	modal.find('.modal-body #fechaact2').val(fechaact2)
	modal.find('.modal-body #identidad2').val(identidad2)
	modal.find('.modal-body #nombre2').val(nombre2)
	modal.find('.modal-body #asunto2').val(asunto2)
	modal.find('.modal-body #fechai2').val(fechai2)
	modal.find('.modal-body #fechaf2').val(fechaf2)
	modal.find('.modal-body #pago2').val(pago2)
	modal.find('.modal-body #administrador2').val(administrador2)
	modal.find('.modal-body #jefe2').val(jefe2)
	modal.find('.modal-body #empleado2').val(empleado2)
	
	
	
	

	$('.alert').hide();//Oculto alert
})
		
$('#dataDelete').on('show.bs.modal', function (event) {
  	var button = $(event.relatedTarget) // Botón que activó el modal
  	var id = button.data('id') // Extraer la información de atributos de datos
  	var modal = $(this)
  	modal.find('#id').val(id)
})

$( "#actualidarDatos" ).submit(function( event ) {
	var parametros =new FormData( document.getElementById("actualidarDatos"));
	$.ajax({
		type: "POST",
		url: "modificar.php",
		data: parametros,
			cache: false,
		contentType:false,
		processData:false,
		dataType: "html",

		beforeSend: function(objeto){
			$("#datos_ajax").html("Mensaje: Cargando...");
		},
		success: function(datos){
			load(1);
			$("#datos_ajax").html(datos);
			var test = datos.val();
			if (test != "Error! El numero de cuenta esta registrada a nombre de otro maestro") {
				$('input[type="text"]').val('');
				$('input[type="number"]').val('');
				$('input[type="email"]').val('');
				$('textarea').val('');
			}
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
			actualizacion();
			$("#datos_ajax_register").html(datos);
			load(0);
			
		}
	});
	event.preventDefault();
});


function actualizacion() {
	var numero = $("#numeroReg").val();
	var tot = parseInt(numero) + 1;
	$("#numeroReg").val(tot);
	$("#identidad").val('');
	$("#nombre").val('');
	$("#tipor").val('');
	$("#fechai").val('');
	$("#duracion").val('');
	$("#fechaf").val('');
	$("#pago").val('');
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
