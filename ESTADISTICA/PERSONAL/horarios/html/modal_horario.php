<?php
require_once ("conexion2.php");
$query = mysqli_query($con,"SELECT * FROM  HS_PERSONAL ");
?>

<div id="horarioProductModal" class="modal fade">
    <div class="modal-dialog">
	    <div class="modal-content">

		 <form name="edit_personal" id="edit_personal">
			<div class="modal-header">						
						<h4 class="modal-title">Editar Horarios</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
					
			<div class="modal-body">					
					
					<div class="row">
						<div class="col-md-3">
							<label>DNI:</label>
						</div>	
						<div class="col-md-9">
							<input type="text" name="edit_dni"  id="edit_dni" value="<?php echo $dni?>" class="form-control" required>
						
						</div>	
					</div>	

					<div class="row">
					</div>	

					<div class="row">
						<div class="col-md-6">
							<label>TIPO</label>
							<input type="text" name="TIPO"  id="TIPO" class="form-control" required>
						</div>
					</div>	
					<div class="row">
						<div class="col-md-6">
							<label>FECHA DESDE</label>
							<input type="date" name="F_DESDE"  id="F_DESDE" class="form-control" required>
						</div>
						<div class="col-md-6">
							<label>FECHA HASTA</label>
							<input type="date" name="F_HASTA" id="F_HASTA" class="form-control" required>
						</div>
					</div>	
			</div>
			<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input type="submit" class="btn btn-info" value="Guardar datos">
			</div>
		</form>
		</div>
		</div>
		</div>
	
	</div>