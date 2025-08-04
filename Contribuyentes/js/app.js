

function load(page){
	var parametros = {"action":"ajax","page":page};
	$("#loader").fadeIn('slow');
	$.ajax({
		url:'load_contribuyente.php',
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
		url: "BuscarContribuyente.php",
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
	var id = button.data('id') // Extraer la información de atributos de datos
	var codigo = button.data('codigo') // Extraer la información de atributos de datos
	var nombre1 = button.data('nombre1') // Extraer la información de atributos de datos
	var nombre2 = button.data('nombre2') // Extraer la información de atributos de datos
	var apellido1 = button.data('apellido1') // Extraer la información de atributos de datos
	var apellido2 = button.data('apellido2') // Extraer la información de atributos de datos
	var direccion1 = button.data('direccion1') // Extraer la información de atributos de datos
	var ntelefono1 = button.data('ntelefono1') // Extraer la información de atributos de datos
	var estadocivil1 = button.data('estadocivil1') // Extraer la información de atributos de datos
	var municipio1 = button.data('municipio1')
	var departamento1 = button.data('departamento1')
	var sexo1 = button.data('sexo1')
	var ocupacion1 = button.data('ocupacion1')
	//var correoe = button.data('correoe') // Extraer la información de atributos de datos
	//var ncuenta = button.data('ncuenta') // Extraer la información de atributos de datos
	//var salario = button.data('salario') // Extraer la información de atributos de datos
	//var escuela = button.data('escuela') // Extraer la información de atributos de datos

	var modal = $(this)
	modal.find('.modal-title').text('Modificar Contribuyente: '+id)
	modal.find('.modal-body #codigo').val(codigo)
	modal.find('.modal-body #nombre1').val(nombre1)
	modal.find('.modal-body #nombre2').val(nombre2)
	modal.find('.modal-body #apellido1').val(apellido1)
	modal.find('.modal-body #apellido2').val(apellido2)
	modal.find('.modal-body #direccion1').val(direccion1)
	modal.find('.modal-body #ntelefono1').val(ntelefono1)
	modal.find('.modal-body #estadocivil1').val(estadocivil1)
	modal.find('.modal-body #municipio1').val(municipio1)
	modal.find('.modal-body #departamento1').val(departamento1)
	modal.find('.modal-body #sexo1').val(sexo1)
	modal.find('.modal-body #ocupacion1').val(ocupacion1)

	//modal.find('.modal-body #correoe').val(correoe)
	//modal.find('.modal-body #ncuenta').val(ncuenta)
	//modal.find('.modal-body #salario').val(salario)
	//modal.find('.modal-body #escuela').val(escuela)
	modal.find('.modal-body #id').val(id)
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
			$("#guardarDatos")[0].reset();
		},
		success: function(datos){
			load(1);
			$("#datos_ajax_register").html(datos);

			
			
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
