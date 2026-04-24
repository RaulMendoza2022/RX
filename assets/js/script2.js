
document.addEventListener("DOMContentLoaded",()=>{
  let form = document.getElementById('edit_personal');

})

$(function() {
    load(1);
    //load2(1);
});
function load(page){
  var query=$("#dni").val();
  var query2=$("#revista").val();
  var query3=$("#funcion").val();
  var query4=$("#apellido").val();
  var query5=$("#nombre").val();
  var query6=$("#servicio").val();
    var per_page=10;
   var parametros = {"action":"ajax","page":page,'query':query,'query2':query2,'query3':query3,'query4':query4,'query5':query5,'query6':query6,'per_page':per_page};
    $("#loader").fadeIn('slow');
    $.ajax({
        url:'ajax/listar_prestacion.php',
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
function load2(page){
  var query=$("#id_tramite_det").val();

    var per_page=10;
   var parametros = {"action":"ajax","page":page,'query':query,'per_page':per_page};
    $("#loader2").fadeIn('slow');
    $.ajax({
        url:'ajax/listar_detalle.php',
        data: parametros,
         beforeSend: function(objeto){
        $("#loader2").html("Cargando...");
      },
        success:function(data){
            $(".outer_div2").html(data).fadeIn('slow');
            $("#loader2").html("");
        }
    })
}

  /********************** DATOS EDITAR *********************************/
$('#editTramiteModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Botón que activó el modal.

  var ID = button.data('id') 
  $('#EDIT_ID').val(ID)
  var DNI = button.data('dni') 
  $('#EDIT_DNI').val(DNI)
  var FECHA = button.data('fecha') 
  $('#EDIT_FECHA').val(FECHA)
  var MEDICO = button.data('medico') 
  $('#EDIT_MEDICO').val(MEDICO)
  var TIPO = button.data('tipo')  
  $('#EDIT_TIPO').val(TIPO)
  var RADIOLOGO = button.data('radiologo') 
  $('#EDIT_RADIOLOGO').val(RADIOLOGO)
 
})


$('#deleteProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal
  var id = button.data('id') 
  $('#delete_id').val(id)
})
/******************* DETALLE ************************** */
$('#addDetalleModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal
  var id = button.data('id') 
  $('#id_tramite_det').val(id)
})

$('#estadoProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal

  var id = button.data('id') 
  $('#estado_id').val(id)

  var ESTADO = button.data('estado') 
  $('#estado').val(ESTADO)
})
/******************** EDITAR AJAX ***********************/
$( "#edit_personal" ).submit(function( event ) {
  var parametros = new FormData(document.getElementById("edit_personal"));
    $.ajax({
            type: "POST",
            url: "ajax/editar_personal.php",
            data: parametros,
            processData:false,
            contentType: false,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
            load(1);
            
            $('#editTramiteModal').modal('hide');
          }
    });
  event.preventDefault();
});


/*********************** AGREGAR PERSONA ****************** */
$( "#add_prestacion" ).submit(function( event ) {
  var parametros = new FormData(document.getElementById("add_prestacion"));
    $.ajax({
            type: "POST",
            url: "ajax/guardar_prestacion.php",
            data: parametros,
            processData:false,
            contentType: false,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);

           
            load(1);

            
          }
    });
  event.preventDefault();
});
/**************** ELIMINAR ************/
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
$( "#estado_product" ).submit(function( event ) {
  var parametros = $(this).serialize();
    $.ajax({
            type: "POST",
            url: "ajax/estado_producto.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Enviando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
            load(1);
            $('#estadoProductModal').modal('hide');
          }
    });

  event.preventDefault();
});
