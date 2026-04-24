<?php
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
$query = mysqli_query($con,"SELECT * FROM  HORARIO ");

$profesiones = mysqli_query($con,"SELECT *  FROM  PROFESION ");
?>
<div id="addProductModal" class="modal fade">
<div class="modal-dialog">
			<div class="modal-content">
			
				<form name="add_empleado" id="add_empleado" method="post" enctype="multipart/form-data">
					<div class="modal-header">						
						<h4 class="modal-title">Otorgar Carnet</h4>
						<button id="btnCerrar" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					
					<div class="modal-body">	

						<div class="row">
							<div class="col-md-3">
								<label>DNI:</label>
							</div>	
							<div class="col-md-6">	
								<input type="text" name="DNI"  id="DNI2" style="border:none;" readonly >
							</div>

						</div>
			
						<div class="row">
								<div class="col-md-3">
									<label>APELLIDO:</label>
								</div>	
								<div class="col-md-6">	
									<input type="text" name="APELLIDO" id="APELLIDO2" style="border:none;" readonly >
								</div>
						</div>
						<div class="row">		
								<div class="col-md-3">
									<label>NOMBRE:</label>
								</div>	
								<div class="col-md-6">
									<input type="text" name="NOMBRE" id="NOMBRE2" style="border:none;" readonly>
								</div>
						</div>

						<div class="row">
								<div class="col-md-3">
									<label>SEXO:</label>
								</div>	
								<div class="col-md-6">
									<input type="text" name="SEXO" id="SEXO2" style="border:none;" readonly >
								</div>
						</div>
						<div class="row">		
								<div class="col-md-3">
									<label>EDAD:</label>
								</div>	
								<div class="col-md-6">	
									<input type="text" name="EDAD" id="EDAD2" style="border:none;" readonly >
								</div>
						</div>

						<div class="row">
								<div class="col-md-3">
									<label>F.EMISION:</label>
								</div>	
								<div class="col-md-6">
									<input type="text" name="FEMISION" id="FEMISION2" style="border:none;" readonly >
								</div>
						</div>	
						<div class="row">	
								<div class="col-md-3">
								
									<label>VENCIMIENTO:</label>
								</div>	
								<div class="col-md-6">
									<input type="text" name="FVENCIMIENTO" id="FVENCIMIENTO2"  style="border:none;" readonly>
								</div>
						</div>

						<div class="row">
							<div class="col-md-3">
							<label>TRAMITE: </label>   
							</div> 
							<div class="col-md-6">
							<input type="hidden" name="TRAMITE" id="TRAMITE2" style="border:none;" readonly >
							<input type="text" name="TRAMITE" id="TRAMITE3" style="border:none;" readonly >
							</div>

						</div>


						


	
														
					</div>
					<div class="modal-footer">
						<input id="btnCancelar" type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input  type="submit" class="btn btn-success" value="Guardar datos">
					</div>
				</form>

				<script>
  					 	$("#btnCancelar").click(function(event) {
	  					$("#add_empleado")[0].reset();
						   });
				</script>
				<script>
  					 	$("#btnCerrar").click(function(event) {
	  					$("#add_empleado")[0].reset();
						   });
				</script>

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
						$('#APELLIDO').val(res[3]);
						$('#NOMBRE').val(res[4]);
						$('#SEXO').val(res[5]);
						$('#EDAD').val(res[6]);
						$('#FEMISION').val(res[7]+"-"+res[8]+"-"+res[9]);
						$('#FVENCIMIENTO').val(res[10]+"-"+res[11]+"-"+res[12]);
            			load(1);
            			$('#editProductModal').modal('hide');
         			 }
   					 });
 						 event.preventDefault();
					}
				</script>

			</div>
		</div>
	</div>

   