

function load(page){
	var parametros = {"action":"ajax","page":page};
	$("#loader").fadeIn('slow');
	$.ajax({
		url:'load_contratos.php',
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
		url: "BuscarContratos.php",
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
	//var id = button.data('id') // Extraer la información de atributos de datos
	var numcontrato1 = button.data('numcontrato1')
	var fecha1 = button.data('fecha1') // Extraer la información de atributos de datos
	var identidad1= button.data('identidad1') // Extraer la información de atributos de datos
	var nombre1 = button.data('nombre1')// Extraer la información de atributos de datos
	var tipor1 = button.data('tipor1') // Extraer la información de atributos de datos
	var fechai1 = button.data('fechai1') // Extraer la información de atributos de datos
	var duracion1 = button.data('duracion1') // Extraer la información de atributos de datos
	var fechaf1 = button.data('fechaf1') // Extraer la información de atributos de datos
	var pago1 = button.data('pago1') // Extraer la información de atributos de datos
	var empleado1 = button.data('empleado1') // Extraer la información de atributos de datos
	
	
	var modal = $(this)
modal.find('.modal-title').text('Modificar Contrato:'+numcontrato1)
	modal.find('.modal-body #numcontrato1').val(numcontrato1)
	modal.find('.modal-body #fecha1').val(fecha1)
	modal.find('.modal-body #identidad1').val(identidad1)
	modal.find('.modal-body #nombre1').val(nombre1)
	modal.find('.modal-body #tipor1').val(tipor1)
	modal.find('.modal-body #fechai1').val(fechaf1)
	modal.find('.modal-body #duracion1').val(duracion1)
	modal.find('.modal-body #fechaf1').val(fechaf1)
	modal.find('.modal-body #pago1').val(pago1)
	modal.find('.modal-body #empleado1').val(empleado1)
	
	
	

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
	$( "#duracion" ).keyup(function() {	

		var fecha=document.getElementById("fechai").value;

	let hoy = new Date(fecha);
	var meses=parseInt(document.getElementById("duracion").value)
	hoy.setDate(hoy.getDate());
	hoy.setMonth(hoy.getMonth()+meses);
	document.getElementById("fechaf").value=hoy.toISOString().slice(0,10);	

});

	$( "#duracion1" ).keyup(function() {	

		var fecha=document.getElementById("fechai1").value;

	let hoy = new Date(fecha);
	var meses=parseInt(document.getElementById("duracion1").value)
	hoy.setDate(hoy.getDate());
	hoy.setMonth(hoy.getMonth()+meses);
	document.getElementById("fechaf1").value=hoy.toISOString().slice(0,10);	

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
			actualizacion();
			$("#datos_ajax_register").html(datos);
			var test = datos.val();
			
		}
	});
	event.preventDefault();
});
function actualizacion() {
	var numero = $("#numcontrato").val();
	var tot = parseInt(numero) + 1;
	$("#numcontrato").val(tot);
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
