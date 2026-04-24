<?php
require_once ("conexion2.php");
$query = mysqli_query($con,"SELECT * FROM  HS_PERSONAL ");
?>

<div  id="horarioDetProductModal" class="modal fade" >
    <div class="modal-dialog modal-dialog-centered" style="width:2550px;">
	    <div class="modal-content">

		 <form name="add_det_hs" id="add_det_hs">
			<div class="modal-header">						
						<h4 class="modal-title">Editar Horarios</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
					
			<div class="container-fluid">					
					
					<div class="row">
	
						<div class="col-md-9">
							<input type="hidden" name="ID_HORARIO"  id="ID_HORARIO"  >
						</div>
						<?php
						?>
					</div>	


					<div class="row">
						<div class="col-md-12">
							<div id="loader2"></div><!-- Carga de datos ajax aqui -->
							<div id="resultados2"></div><!-- Carga de datos ajax aqui -->
							<div class='outer_div2'></div><!-- Carga de datos ajax aqui -->
						</div>
					</div>

			</div>


			<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input type="submit" class="btn btn-info"  value="Guardar datos">
			</div>
		</form>
		</div>
		</div>
		</div>
	
