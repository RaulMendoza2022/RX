<?php
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
$query = mysqli_query($con,"SELECT * FROM  HORARIO ");

$profesiones = mysqli_query($con,"SELECT *  FROM  PROFESION ");
?>
<div id="addPersonaModal" class="modal fade">
<div class="modal-dialog">
			<div class="modal-content">
			
				<form name="add_persona" id="add_persona" method="post" enctype="multipart/form-data">
					<div class="modal-header">						
						<h4 class="modal-title">Nueva Persona</h4>
						<button id="btnCerrar" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					
					<div class="modal-body">	

						<div class="row">

							<div class="col-md-1">
								<label>HC:</label>
							</div>	
							<div class="col-md-4">	
								<input type="text" name="HC"  id="HC" class="form-control" required>
							</div>
							<div class="col-md-1">
								<label>DNI:</label>
							</div>	
							<div class="col-md-6">	
								<input type="text" name="DNI"  id="DNI" class="form-control" required>
							</div>

						</div>
			
						<div class="row">
								<div class="col-md-6">
									<label>APELLIDO</label>
									<input type="text" name="APELLIDO" id="APELLIDO" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>NOMBRE</label>
									<input type="text" name="NOMBRE" id="NOMBRE" class="form-control" required>
								</div>
						</div>

						<div class="row">
								<div class="col-md-6">
									<label>SEXO</label>
									<input type="text" name="SEXO" id="SEXO" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>F.NACIMIENTO</label>
									<input type="text" name="FNACIMIENTO" id="FNACIMIENTO" class="form-control" required>
								</div>

						</div>
						<div class="row">
								<div class="col-md-12">
									<label>DOMICILIO</label>
									<input type="text" name="DOMICILIO" id="DOMICILIO" class="form-control" required>
								</div>

						</div>
														
					</div>
					<div class="modal-footer">
						<input id="btnCancelar" type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input  type="submit" class="btn btn-success" value="Guardar datos" >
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

   