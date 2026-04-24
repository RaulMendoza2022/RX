<?php
require_once ("conexion2.php");
$query = mysqli_query($con,"SELECT * FROM  PRACTICAS");
$peliculas = mysqli_query($con,"SELECT * FROM  PELICULAS");
$id = $_GET['id'];
?>

<div id="editProductModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form name="edit_personal" id="edit_personal">
				<div class="modal-header">						
						<h4 class="modal-title">Editar Detalle</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						
						<img src="../../menu/imagenes/user.png"><?php session_start();echo $_SESSION['usuario'];?>	
					</div>
			
					<div class="modal-body">
						<div class="form-group">
							<label>N° Tramite</label>
							<input type="text" name="edit_ventas"  id="edit_ventas" value=<?php echo $id;?>>
												
						</div>	
						<div class="form-group">
							<label>ID</label>
							<input type="text" name="edit_id"  id="edit_id" >
												
						</div>	
						<div class="form-group">

							<label> PRACTICA:
							<select name="edit_PRACTICA" id="edit_PRACTICA">
								<?php
											while($row = mysqli_fetch_array($query)){
											$ID_NOVEDAD=$row['ID_PRACTICA'];	
											$DESCRICION=$row['DESCRIPCION'];
								?>
								<option value= <?php echo $ID_NOVEDAD ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
							</select>
							</label>
							
						</div>	

						<div class="form-group">



						</div>
						<div class="form-group">
							<label>cANT.:</label>
							<input type="text" name="edit_CANTIDAD" id="edit_CANTIDAD" class="form-control" required>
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