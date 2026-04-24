<?php
require_once ("conexion2.php");
$query = mysqli_query($con,"SELECT * FROM  NOVEDAD ");
?>

<div id="editProductModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form name="edit_personal" id="edit_personal">
				<div class="modal-header">						
						<h4 class="modal-title">Editar Horario</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
											
					</div>
			
					<div class="modal-body">
					<div class="form-group">
							<label>ID_HORARIO</label>
							<input type="text" name="edit_ID_HORARIO"  id="edit_ID_HORARIO" >
												
						</div>	
					<div class="form-group">

							<label> TIPO:
														
								<select name="edit_TIPO">
									<option value="F">FIJO</option>
									<option value="V" >ROTATIVO</option>
								</select>
													
							</label>
							
						</div>	

						<div class="form-group">
							<label>FECHA DESDE</label>
							<input type="date" name="edit_FECHAINICIAL"  id="edit_FECHAINICIAL" class="form-control" required>
							
						</div>
						<div class="form-group">
							<label>FECHA HASTA</label>
							<input type="date" name="edit_FECHAFINAL" id="edit_FECHAFINAL" class="form-control" required>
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