<?php
require_once ("conexion2.php");
$query = mysqli_query($con,"SELECT * FROM  HORARIO ");
?>

<div id="editProductModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form name="edit_personal" id="edit_personal">
					<div class="modal-header">						
						<h4 class="modal-title">Editar Personal</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">					
					<div class="form-group">
							<label>DNI</label>
							<input type="text" name="edit_dni"  id="edit_dni" class="form-control" required>
							<input type="hidden" name="edit_id" id="edit_id" >
							
						</div>
						<div class="form-group">
							<label>APELLIDO</label>
							<input type="text" name="edit_apellido" id="edit_apellido" class="form-control" required>
						</div>
						<div class="form-group">
							<label>NOMBRE</label>
							<input type="text" name="edit_nombre" id="edit_nombre" class="form-control" required>
						</div>
						<div class="form-group">
							<label>FUNCION</label>
							<input type="text" name="edit_funcion" id="edit_funcion" class="form-control" required>
						</div>
						<div class="form-group">
							<label>REVISTA</label>
							<input type="text" name="edit_revista" id="edit_revista" class="form-control" required>
						</div>		
						<div class="form-group">
							<label>ESCALAFON</label>
							<input type="text" name="edit_escalafon" id="edit_escalafon" class="form-control" required>
						</div>	
						<div class="form-group">
							<label>FOTO</label>
							<input type="text" name="edit_foto" id="edit_foto" class="form-control" required>
						</div>	
						<div class="form-group">
							<label> HORARIO:
							<select name="HORARIO">
								<?php
											while($row = mysqli_fetch_array($query)){
											$ID_HORARIO=$row['ID_HORARIO'];	
											$DESCRICION=$row['DESCRIPCION'];
								?>
								<td ><?php echo $HS;?></td>
								<option value= <?php echo $ID_HORARIO ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
							</select>
							</label>
							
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