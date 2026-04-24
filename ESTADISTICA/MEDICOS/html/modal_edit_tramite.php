<?php
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
//$query = mysqli_query($con,"SELECT * FROM  HORARIO ");
$radiologos = mysqli_query($con,"SELECT * FROM  RADIOLOGOS");
$medicos = mysqli_query($con,"SELECT * FROM  MEDICOS");

?>
<div id="editTramiteModal" class="modal fade">
    <div class="modal-dialog">
		   <div class="modal-content">
        		<form name="edit_personal" id="edit_personal" method="post" enctype="multipart/form-data">
			 		<div class="modal-header">						
						<h4 class="modal-title">Editar Prestacion</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		     		</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-md-3">
								<label>ID</label>
							</div>	
							<div class="col-md-6">	
								<input type="text" name="EDIT_ID"  id="EDIT_ID"  readonly>
							</div>

						</div>
						<div class="row">
							<div class="col-md-3">
								<label>DNI</label>
							</div>	
							<div class="col-md-6">	
								<input type="text" name="EDIT_DNI"  id="EDIT_DNI" >
							</div>

						</div>
						<div class="row">
								<div class="col-md-6">
									<label>FECHA</label>
									<input type="date" name="EDIT_FECHA" id="EDIT_FECHA" class="form-control" required>
								</div>
						</div>			
						<div class="row">
							<div class="col-md-2">
							<label>MEDICO:
							</div> 	
							<div class="col-md-2"> 
								<select name="EDIT_MEDICO" id="EDIT_MEDICO" onchange="load(1);">
								<?php
											while($row3 = mysqli_fetch_array($medicos)){
                                            $ID_MEDICO=$row3['ID_MEDICO'];	
                                            $APELLIDO=$row3['APELLIDO'];
											$NOMBRE=$row3['NOMBRE'];
								?>
								
								<option  value= <?php echo $ID_MEDICO ?> ><?php echo $APELLIDO.",".$NOMBRE ?></option>;
								<?php }?>	
							    </select>
						        </label>    
							</div>

						</div>
					
					<div class="row">
							<div class="col-md-4">
                                <label>ORIGEN:</label>
                            </div>  
                            <div class="col-md-2">      
								<select name="EDIT_TIPO" id="EDIT_TIPO" >

								<option   value= "Consultorio" >Consultorio</option>;
								<option   value= "Sala" >Sala</option>;	
							    <option   value= "Guardia" >Guardia</option>;
                                <option   value= "C.Privado" >C.Privado</option>;
                                </select>
						         
                            </div> 
					</div>
					<div class="row">
							<div class="col-md-4">
							<label>RADIOLOGO:
							</div>
							<div class="col-md-2"> 
								<select name="EDIT_RADIOLOGO" id="EDIT_RADIOLOGO" onchange="load(1);">
								<?php
											while($row2 = mysqli_fetch_array($radiologos)){
                                            $ID_RADIOLOGO=$row2['id_radiologo'];	
                                            $APELLIDO=$row2['apellido'];
								?>
								
								<option  value= <?php echo $ID_RADIOLOGO ?> ><?php echo $APELLIDO ?></option>;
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
