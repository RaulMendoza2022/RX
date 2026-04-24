<?php
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
$query = mysqli_query($con,"SELECT * FROM  HORARIO ");
$servicios = mysqli_query($con,"SELECT * FROM  SERVICIO ");
?>
<div id="editProductModal" class="modal fade">
    <div class="modal-dialog">
		   <div class="modal-content">
        		<form name="edit_personal" id="edit_personal" method="post" enctype="multipart/form-data">
			 		<div class="modal-header">						
						<h4 class="modal-title">Editar Persona</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		     		</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-md-3">
								<label>DNI</label>
							</div>	
							<div class="col-md-6">	
								<input type="text" name="EDIT_DNI"  id="EDIT_DNI"  readonly>
							</div>

						</div>
			
						<div class="row">
								<div class="col-md-6">
									<label>APELLIDO</label>
									<input type="text" name="EDIT_APELLIDO" id="EDIT_APELLIDO" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>NOMBRE</label>
									<input type="text" name="EDIT_NOMBRE" id="EDIT_NOMBRE" class="form-control" required>
								</div>
						</div>

						<div class="row">
								<div class="col-md-6">
									<label>SEXO</label>
									<select  name="EDIT_SEXO" id="EDIT_SEXO">
   										<option value="M">Masculino</option> 
   										<option value="F">Femenino</option> 
   										<option value="A">Indefinido</option>
									</select>
								</div>
								<div class="col-md-6">
									<label>HC</label>
									<input type="text" name="EDIT_HC" id="EDIT_HC"  readonly>
								</div>

						</div>

						<div class="row">
								<div class="col-md-6">
									<label>F.NACIMIENTO</label>
									<input type="date" name="EDIT_FN" id="EDIT_FN" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>EDAD:</label>
									<input type="text" name="EDIT_EDAD" id="EDIT_EDAD"  readonly>
								</div>
						</div>
						<div class="row">
								<div class="col-md-12">
									<label>DOMICILIO:</label>
									<input type="text" name="EDIT_DOMICILIO" id="EDIT_DOMICILIO" class="form-control" required>
								</div>

						</div>
						<div class="row">
							<div class="col-md-6">
							<label>PROFESION
								<select name="EDIT_PROFESION" id="EDIT_PROFESION" onchange="load(1);">
								<?php
											while($row2 = mysqli_fetch_array($profesiones)){
                                            $ID_PROFESION=$row2['id'];	
                                            $DESCRICION=$row2['descripcion'];
								?>
								
								<option  value= <?php echo $ID_PROFESION ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
							    </select>
						        </label>    
							</div>

						</div>
					</div>
						<div class="modal-footer">
							<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
							<input  type="submit" class="btn btn-success" value="Guardar datos">
						</div>

		   
		   		</form>
			</div>
	</div>
</div>
