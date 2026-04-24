<?php
require_once ("conexion2.php");
$DNI = $_GET['dni'];
$query = mysqli_query($con,"SELECT * FROM  NOVEDAD ");

?>

<div id="addProductModal" class="modal fade">
<div class="modal-dialog">
			<div class="modal-content">
				<form name="add_empleado" id="add_empleado">
					<div class="modal-header">						
						<h4 class="modal-title">Agregar Empleado</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						
						<img src="../../menu/imagenes/user.png"><?php session_start();echo $_SESSION['usuario'];?>	
					</div>
			
					<div class="modal-body">
					<div class="form-group">
							<label>DNI</label>
							<input type="text" name="DNI"  id="DNI" value=<?php echo $DNI;?>>
												
						</div>	
					<div class="form-group">

							<label> TIPO:
														
							<select name="TIPO">
								<option value="F">FIJO</option>
								<option value="V" selected>ROTATIVO</option>
							</select>
						
							</label>
							
						</div>	

						<div class="form-group">
							<label>FECHA DESDE</label>
							<input type="date"  name="FECHAINICIAL"  id="FECHAINICIAL" class="form-control" required>
							
						</div>
						<div class="form-group">
							<label>FECHA HASTA</label>
							<input type="date" name="FECHAFINAL" id="FECHAFINAL" class="form-control" required>
						</div>
		
					</div>
					<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input type="submit" class="btn btn-success" value="Guardar datos">
					</div>
				</form>
			</div>
		</div>
	</div>

   