<?php
require_once ("conexion2.php");
$query = mysqli_query($con,"SELECT * FROM  HORARIO ");
$servicios = mysqli_query($con,"SELECT * FROM  SERVICIO ");
?>

<div id="editProductModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form action="subida.php" method="POST" enctype="multipart/form-data" name="edit_personal" id="edit_personal">
					<div class="modal-header">						
						<h4 class="modal-title">Editar Personal</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">
					<div class="row">
											
						<div class="col-md-5">	
							
							<input type="text" name="edit_dni"  id="edit_dni" class="form-control">
						</div>	
					</div>
					<div class="row">
								
						<div class="col-md-4">
							<img name="foto" id="foto" width="120px" src="" />
						</div>
						<div class="col-md-8">	
							
								<input type="text" name="edit_foto"  id="edit_foto" class="form-control">
								
														
						</div>
						<div class="col-md-12">	
						
						<input name="file1" id="file1" type="file" class="btn btn-primary"   onchange="if(!this.value.length)return false; Nombre();" >
						
					</div>
					</div>	
					<div class= "row">	
					<div class="col-md-12">		
					</div>	
					</div>		
					<div class="row">
  						<div class="col-md-4">
							<input type="hidden" name="edit_id" id="edit_id" >
						</div>	
					</div>
						<div class="row">
								<div class="col-md-6">
									<label>APELLIDO</label>
									<input type="text" name="edit_apellido" id="edit_apellido" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>NOMBRE</label>
									<input type="text" name="edit_nombre" id="edit_nombre" class="form-control" required>
								</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<label>FUNCION</label>
								<input type="text" name="edit_funcion" id="edit_funcion" class="form-control" required>
							</div>
							<div class="col-md-6">
								<label>SERVICIO
								<select name="edit_servicio" id="edit_servicio">
								<?php
											while($row2 = mysqli_fetch_array($servicios)){
											$ID_SERVICIO=$row2['ID_SERVICIO'];	
											$DESCRICION=$row2['DESCRIPCION'];
								?>
								<td ><?php echo $HS;?></td>
								<option value= <?php echo $ID_SERVICIO ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
							</select>
							</label>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6">
								<label>REVISTA
								<select name="edit_revista" id="edit_revista">
								<option value="PLANTA PERMANENTE">PLANTA PERMANENTE</option>;
								<option value="CONTRATADO">CONTRATADO</option>;
								<option value="REEPLAZANTE">REEPLAZANTE</option>;
								<option value="TRANSITORIO">TRANSITORIO</option>;
								<option value="BECADO">BECADO</option>;
								</select>
								</label>
							</div>

							<div class="col-md-6">
								<label >ESCALAFON
								<select name="edit_escalafon" id="edit_escalafon">
								<option value="GENERAL">GENERAL</option>;
								<option value="PROFESIONAL">PROFESIONAL</option>;
								</select>
								</label>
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
	