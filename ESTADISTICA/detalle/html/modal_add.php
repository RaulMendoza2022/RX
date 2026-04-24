<?php
require_once ("../conexion3.php");
$id = $_GET['id'];
$query = mysqli_query($con,"SELECT * FROM  PRACTICAS");
$peliculas = mysqli_query($con,"SELECT * FROM  PELICULAS");
?>

<div id="addProductModal" class="modal fade">
<div class="modal-dialog">
		<div class="modal-content">
			<form name="add_empleado" id="add_empleado">
					<div class="modal-header">						
						<h4 class="modal-title">Agregar Detalle</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						
						<img src="../../menu/imagenes/user.png"><?php session_start();echo $_SESSION['usuario'];?>	
					</div>
			
				<div class="modal-body">
					<div class="form-group">
							
							<input type="hidden" name="id"  id="id" value=<?php echo $id;?>>
												
					</div>	
					<div class="form-group">

							<label> Practica:
							<select name="PRACTICA">
								<?php
											while($row = mysqli_fetch_array($query)){
											$ID_NOVEDAD=$row['ID_PRACTICA'];	
											$DESCRICION=$row['DESCRIPCION'];
								?>
								<td ><?php echo $HS;?></td>
								<option value= <?php echo $ID_NOVEDAD ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
							</select>
							</label>
							
					</div>	
						<div >
						    <label>Frente:   </label>

							<input type="checkbox" name="FRENTE" id="FRENTE" >
						</div>
						<div >
							<label>Perfil:   </label>

								<input type="checkbox" name="PERFIL" id="PERFIL" >
						</div>
							
						<div >
							<label>Izquierda:</label>
							<input type="checkbox" name="IZQUIERDA" id="IZQUIERDA" >
						</div>	
						<div >
							<label>Derecha:  </label>
							<input type="checkbox" name="DERECHA" id="DERECHA" >
						</div>	
						<div class="form-group">


						</div>
						<div class="form-group">
							<label>Cantidad:</label>
							<input type="text" name="CANTIDAD" id="CANTIDAD" class="form-control" required>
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

   