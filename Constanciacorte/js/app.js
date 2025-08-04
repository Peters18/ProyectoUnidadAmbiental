function load(page){
	var parametros = {"action":"ajax","page":page};
	$("#loader").fadeIn('slow');
	$.ajax({
		url:'load_constancias.php',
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
		url: "BuscarConstancia.php",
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
	var numconstancia1 = button.data('numconstancia1')
	var fecha1 = button.data('fecha1') // Extraer la información de atributos de datos
	var identidad1= button.data('identidad1') // Extraer la información de atributos de datos
	var nombre1 = button.data('nombre1')// Extraer la información de atributos de datos
	var lugar1 = button.data('lugar1') // Extraer la información de atributos de datos
	var categoria1 = button.data('categoria1') // Extraer la información de atributos de datos
	var tipoa1 = button.data('tipoa1') // Extraer la información de atributos de datos
	var cantidad1 = button.data('cantidad1') // Extraer la información de atributos de datos
	var observaciones1 = button.data('observaciones1') // Extraer la información de atributos de datos
	var recomendacion1 = button.data('recomendacion1') // Extraer la información de atributos de datos
	var pago1 = button.data('pago1') // Extraer la información de atributos de datos
	var empleado1 = button.data('empleado1') // Extraer la información de atributos de datos
	var fotoc1 = button.data('fotoc1')

	
	
	var modal = $(this)
	modal.find('.modal-title').text('Modificar Constancia:'+numconstancia1)
	modal.find('.modal-body #numconstancia1').val(numconstancia1)
	modal.find('.modal-body #fecha1').val(fecha1)
	modal.find('.modal-body #identidad1').val(identidad1)
	modal.find('.modal-body #nombre1').val(nombre1)
	modal.find('.modal-body #lugar1').val(lugar1)
	modal.find('.modal-body #categoria1').val(categoria1)
	modal.find('.modal-body #tipoa1').val(tipoa1)
	modal.find('.modal-body #cantidad1').val(cantidad1)
	modal.find('.modal-body #observaciones1').val(observaciones1)
	modal.find('.modal-body #recomendacion1').val(recomendacion1)
	modal.find('.modal-body #pago1').val(pago1)
	modal.find('.modal-body #empleado1').val(empleado1)
	modal.find('.modal-body #fotoc1').val(fotoc1)
	
	
	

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
			$("#datos_ajax_register").html(datos);
			actualizacion();
			load(0);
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

function actualizacion() {
	var numero = $("#numconstancia").val();
	var tot = parseInt(numero) + 1;
	$("#numconstancia").val(tot);
	$("#identidad").val('');
	$("#nombre").val('');
	$("#lugar").val('');
	$("#tipoa").val('');
	$("#cantidad").val('');
	$("#observaciones").val('');
	$("#recomendacion").val('');
	$("#pago").val('');
}


