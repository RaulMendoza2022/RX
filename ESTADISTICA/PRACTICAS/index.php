<?php include_once "/var/www/html/HOSPITALRX/includes/header.php";
require "/var/www/html/HOSPITALRX/modelo/conexion.php";
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
$usuarios = mysqli_query($conexion, "SELECT * FROM usuario");
$totalU= mysqli_num_rows($usuarios);

$practicas=mysqli_query($con,"SELECT *  FROM  PRACTICAS ");
?>

        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-5">
						<h2>Gestion de <b>Practicas RX</b></h2>
                    </div >
                    <div class="col-sm-4">
				
                    </div >
                    
                </div>
            </div>
			
         
            
            <section class="main row">
                       
                        <div class="row">
  
                            <div class="col-md-4">
                                <label>PRACTICA:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="text"    name="PRACTICA" id="PRACTICA"  />
                            </div>
                        </div> 
                       
                        <div class="col-md-4">
						    <a href="#addProductModal" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span></span></a>
			            </div>
                        </div> 
                            
                 </section>
 
			<div class='clearfix'></div>

			<div id="loader"></div><!-- Carga de datos ajax aqui -->
			<div id="resultados"></div><!-- Carga de datos ajax aqui -->
			<div class='outer_div'></div><!-- Carga de datos ajax aqui -->
            
			


	<!-- Add Modal HTML -->
	<?php include("html/modal_add.php");?>
    <!-- Delete Modal HTML -->
	<?php include("html/modal_delete.php");?>
    <!-- Add Detalle HTML -->
    <?#php include("html/modal_tramite.php");?>
    

	<script src="js/script2.js"></script>
 




<script>
						function buscarpersonal(){
  						//document.getElementById("APELLIDO").value="MENDOZA";
  						//document.getElementById("NOMBRE").value= document.getElementById("DNI").value;
						var valor = document.getElementById("DNI").value;  
                        
						var parametros = {"DNI" : valor  };
   						$.ajax({
           				type: "POST",
            			url: "ajax/buscar_personal.php",
            			data: parametros,
             			beforeSend: function(objeto){
               			$("#resultados2").html("Enviando...");
             			 },
            			success: function(datos){
						var res = datos.split("-");
						$("#resultados2").html(datos);
						$('#APELLIDO').val(res[3]+", "+res[4]);

						$('#SEXO').val(res[5]);
                        $('#SEXO2').val(res[5]);
						$('#EDAD').val(res[6]);
                        $('#EDAD2').val(res[6]);
						$('#FEMISION').val(res[7]+"-"+res[8]+"-"+res[9]);
                        $('#FEMISION2').val(res[7]+"-"+res[8]+"-"+res[9]);
						$('#FVENCIMIENTO').val(res[10]+"-"+res[11]+"-"+res[12]);
                        $('#FVENCIMIENTO2').val(res[10]+"-"+res[11]+"-"+res[12]);
                        $('#DOMICILIO').val(res[13]);
                        $('#FNACIMIENTO').val(res[14]+"-"+res[15]+"-"+res[16]);
                        $('#PROFESION2').val(res[17]);
                        $('#PROFESION').val(res[19]);
                        $('#HC').val(res[18]);
                        $('#DNI2').val(valor);

            			load(1);
            			$('#editProductModal').modal('hide');
         			 }
   					 });
 						 event.preventDefault();
					}
				</script>

<script language=javascript>
function ventanaSecundaria (id){
 
    window.open("detalle/index.php?id="+id,"ventana1","width=600,height=600,left=420, top=220")
}
</script>  
<?php include_once "/var/www/html/HOSPITALRX/includes/footer.php"; ?>


