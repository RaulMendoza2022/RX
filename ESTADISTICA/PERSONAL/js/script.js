
document.addEventListener("DOMContentLoaded",()=>{
  let form = document.getElementById('edit_personal');

})

$(function() {
    load(1);
});
function load(page){
  var query=$("#dni").val();
  var query2=$("#revista").val();
  var query3=$("#funcion").val();
  var query4=$("#apellido").val();
  var query5=$("#nombre").val();
  var query6=$("#servicio").val();
  var query6=$("#servicio").val();
  var query7=$("#estado").val();
    var per_page=10;
   var parametros = {"action":"ajax",   "page":page,
            'query':query,
            'query2':query2,
            'query3':query3,
            'query4':query4,
            'query5':query5,
            'query6':query6,
            'query7':query7,
            'per_page':per_page};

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
function Nombre(){
  var NOM= document.getElementById('file1').files[0].name;

   $('#FOTO').val(NOM)
   
 }
function Nombre2(){
  
 var FOTO= document.getElementById('archivo').files[0].name;

    $('#edit_foto').val(FOTO)
    

  } 
  /********************** DATOS EDITAR *********************************/
$('#editProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // Botón que activó el modal.
  var SERVICIO = button.data('servicio') 
  $('#edit_servicio').val(SERVICIO)
  var APELLIDO = button.data('apellido') 
  $('#edit_apellido').val(APELLIDO)
  var NOMBRE = button.data('nombre') 
  $('#edit_nombre').val(NOMBRE)
  var FUNCION = button.data('funcion') 
  $('#edit_funcion').val(FUNCION)
  var REVISTA = button.data('revista') 
  $('#edit_revista').val(REVISTA)
  var ESCALAFON = button.data('escalafon') 
  $('#edit_escalafon').val(ESCALAFON)
  var FOTO = button.data('foto') 
  $('#edit_foto').val(FOTO)
  $("#foto").attr("src","../PERSONAL/foto/"+FOTO);
  var HS = button.data('hs') 
  $('#edit_hs').val(HS)
  var EFECTOR = button.data('efector') 
  $('#edit_efector').val(EFECTOR)
  var SERVICIO = button.data('servicio') 
  $('#SERVICIO').val(SERVICIO)
  var id = button.data('id') 
  $('#edit_dni').val(id)
  $('#edit_id').val(id)
})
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

$('#deleteProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal
  var id = button.data('id') 
  $('#delete_id').val(id)
})

$('#estadoProductModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget) // boton que activo el modal

  var id = button.data('id') 
  $('#estado_id').val(id)

  var ESTADO = button.data('estado') 
  $('#estado_edit').val(ESTADO)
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
            $('#editProductModal').modal('hide');
          }
    });
  event.preventDefault();
});

/*********************** AGREGAR ****************** */
$( "#add_empleado" ).submit(function( event ) {
  var parametros = new FormData(document.getElementById("add_empleado"));
    $.ajax({
            type: "POST",
            url: "ajax/guardar_empleado.php",
            data: parametros,
            processData:false,
            contentType: false,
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
