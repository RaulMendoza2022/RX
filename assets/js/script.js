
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
    var per_page=10;
   var parametros = {"action":"ajax","page":page,'query':query,'query2':query2,'query3':query3,'query4':query4,'query5':query5,'query6':query6,'per_page':per_page};
    $("#loader").fadeIn('slow');
    $.ajax({
        url:'ajax/listar_detalle.php',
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
  
  var DNI = $("#DNI").val(); 
  $('#EDIT_DNI').val(DNI)
  var APELLIDO = $("#APELLIDO").val(); 
  $('#EDIT_APELLIDO').val(APELLIDO)
  var NOMBRE = $("#NOMBRE").val(); 
  $('#EDIT_NOMBRE').val(NOMBRE)
  var SEXO = $("#SEXO").val(); 
  $('#EDIT_SEXO').val(SEXO)
  var FN = $("#FNACIMIENTO").val(); 
  $('#EDIT_FN').val(FN)
  var EDAD = $("#EDAD").val(); 
  $('#EDIT_EDAD').val(EDAD)
  var PROFESION = $("#PROFESION").val(); 
  $('#EDIT_PROFESION').val(PROFESION)
  var HC= $("#HC").val(); 
  $('#EDIT_HC').val(HC)
  var DOMICILIO= $("#DOMICILIO").val(); 
  $('#EDIT_DOMICILIO').val(DOMICILIO)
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
            buscarpersonal();
            $('#editProductModal').modal('hide');
          }
    });
  event.preventDefault();
});

/*********************** AGREGAR CARNET****************** */
$( "#add_empleado" ).submit(function( event ) {
  var parametros = new FormData(document.getElementById("add_empleado"));
    $.ajax({
            type: "POST",
            url: "ajax/guardar_tramite.php",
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
/*********************** AGREGAR PERSONA ****************** */
$( "#add_detalle" ).submit(function( event ) {
  var parametros = new FormData(document.getElementById("add_detalle"));
    $.ajax({
            type: "POST",
            url: "ajax/guardar_detalle.php",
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
