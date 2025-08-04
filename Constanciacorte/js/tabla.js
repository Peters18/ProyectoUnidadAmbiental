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
});

$('#dataUpdate').on('show.bs.modal', function (event) {
		  var button = $(event.relatedTarget) // Botón que activó el modal
		  var id = button.data('id') // Extraer la información de atributos de datos
		  var nombre1 = button.data('nombre1') // Extraer la información de atributos de datos
		  var nombre2 = button.data('nombre2') // Extraer la información de atributos de datos
		  var apellido1 = button.data('apellido1') // Extraer la información de atributos de datos
		  var apellido2 = button.data('apellido2') // Extraer la información de atributos de datos
		  
		  var modal = $(this)
		  modal.find('.modal-title').text('Modificar Empleado: '+id)
		  modal.find('.modal-body #nombre1').val(nombre1)
		  modal.find('.modal-body #nombre2').val(nombre2)
		  modal.find('.modal-body #apellido1').val(apellido1)
		  modal.find('.modal-body #apellido2').val(apellido2)
		  modal.find('.modal-body #id').val(id)
		  $('.alert').hide();//Oculto alert
		})