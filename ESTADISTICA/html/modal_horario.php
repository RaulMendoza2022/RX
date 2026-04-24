<?php
require_once ("conexion3.php");
$query = mysqli_query($con,"SELECT * FROM  HORARIO ");
?>

<div id="horarioProductModal" class="modal fade">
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

                        <div class="table-responsive">
			                <table class="table table-striped table-hover">
				            <thead>
					            <tr>
                       					<th class='text-right'>DIA</th>
						                <th class='text-right'>ENTRADA</th>
                                        <th class='text-right'>HORAS</th>
						                <th class='text-right'>ESTADO</th>
						        </tr>
				            </thead>
                            <tbody>	
								<?php
                                $dias = array("domingo","lunes","martes","mi&eacute;rcoles","jueves","viernes","s&aacute;bado");
                                $query = mysqli_query($con,"SELECT * FROM  HORARIO  INNER JOIN DETALLE_HS on HORARIO.ID_HORARIO=DETALLE_HS.ID_HORARIO" );
											while($row = mysqli_fetch_array($query)){
											$DIA=$row['DIA'];
                                            $HS_ENTRADA=$row['HS_ENTRADA'];
                                            $HS_TRABAJO=$row['HS_TRABAJO'];
                                            $ESTADO=$row['ESTADO'];
								?>
                             <tr class="<?php echo $text_class;?>"> 
                                    <td ><?php echo $dias[$DIA];?></td>
							        
                                    <td ><?php echo $HS_ENTRADA;?></td> 
                                    <td ><?php echo $HS_TRABAJO;?></td> 
                                    <td ><?php echo $ESTADO;?></td>        
								<?php }?>	
							
                            </tbody>			
			                </table>
		                </div>		
							

					

					<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input type="submit" class="btn btn-info" value="Guardar datos">
					</div>
				</form>
			</div>
		</div>
	</div>