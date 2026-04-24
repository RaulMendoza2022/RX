$(function() {
    load(1);
});
function load(page){
    var query=$("#dni").val();
    var per_page=10;
    var parametros = {'action':'ajax','page':page,'query':query,'per_page':per_page};
    $("#loader").fadeIn('slow');
    $.ajax({
        url:'ajax/listar_productos.php',
        data: parametros,
         beforeSend: function(objeto){
        $("#loader").html("Cargando...");
      },
        success:function(data){
            $(".outer_div").html(data).fadeIn('slow');
            $("#loader").html("");
        }
    })
}
/********************** editar  ********************************** */
$('#editProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Botón que activó el modal.

  var FECHAINICIAL = button.data('f_inicial') 
   
  $('#edit_FECHAINICIAL').val(FECHAINICIAL)

  var FECHAFINAL = button.data('f_final') 
  $('#edit_FECHAFINAL').val(FECHAFINAL)

  var TIPO = button.data('tipo') 
  $('#edit_TIPO').val(TIPO)

  var id = button.data('id') 
  $('#edit_ID_HORARIO').val(id)

})
/************************* horarios ********************************* */
$('#horarioProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Botón que activó el modal.

  var APELLIDO = button.data('apellido') 
  $('#edit_apellido').val(APELLIDO)
  var NOMBRE = button.data('nombre') 
  $('#edit_nombre').val(NOMBRE)
  
  var HORARIO = button.data('hora') 
  $('#HORARIO').val(HORARIO)

  var id = button.data('id') 
  $('#edit_dni').val(id)
  $('#edit_id').val(id)
})

/************************** detalle hs ******************************* */
$('#horarioDetProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal
  var id = button.data('id') 
  var f_inicial = button.data('FECHAINICIAL') 

  $('#ID_HORARIO').val(id)


  var parametros = {'action':'ajax','id':id, 'f_inicial':f_inicial};
  $("#loader").fadeIn('slow');
  $.ajax({
      url:'ajax/listar_det_hora.php',
      data: parametros,
       beforeSend: function(objeto){
      $("#loader2").html("Cargando...");
    },
      success:function(data){
          $(".outer_div2").html(data).fadeIn('slow');
          $("#loader2").html("");
      }
  })
  $('#HT_1').val(id)
})

/************************** eliminar ******************************* */
$('#deleteProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal
  var id = button.data('id') 
  $('#delete_id').val(id)
})

/************************** editar ********************** */
$( "#edit_personal" ).submit(function( event ) {
  var parametros = $(this).serialize();
    $.ajax({
            type: "POST",
            url: "ajax/editar_horario.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
            load(1);
            $('#editProductModal').modal('hide');
          }
    });
  event.preventDefault();
});

/****************AGREGAR  HORARIOS ************** */
$( "#add_empleado" ).submit(function( event ) {
  var parametros = $(this).serialize();
    $.ajax({
            type: "POST",
            url: "ajax/guardar_horario.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
            load(1);
            $('#addProductModal').modal('hide');
          }
    });
  event.preventDefault();
});
/****************AGREGAR DETALLE HORARIOS ************** */
$( "#add_det_hs" ).submit(function( event ) {
  var parametros = $(this).serialize();
    $.ajax({
            type: "POST",
            url: "ajax/guardar_det_hs.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
            load(1);
            $('#horarioDetProductModal').modal('hide');
          }
    });
  event.preventDefault();
});

/************************** ELIMINAR ******************************** */
$( "#delete_product" ).submit(function( event ) {
  var parametros = $(this).serialize();
    $.ajax({
            type: "POST",
            url: "ajax/eliminar_producto.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
            load(1);
            $('#deleteProductModal').modal('hide');
          }
    });

  event.preventDefault();
});

