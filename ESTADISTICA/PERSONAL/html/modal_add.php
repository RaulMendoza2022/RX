<?php
require_once ("conexion2.php");

$servicios = mysqli_query($con,"SELECT * FROM  SERVICIO ");
$efectores = mysqli_query($con,"SELECT * FROM  EFECTOR ");
?>
<div id="addProductModal" class="modal fade">
<div class="modal-dialog">
			<div class="modal-content">
			
				<form name="add_empleado" id="add_empleado" method="post" enctype="multipart/form-data">
					<div class="modal-header">						
						<h4 class="modal-title">Agregar Empleado</h4>
						<button id="btnCerrar" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					
					<div class="modal-body">	
						<div class="row">
							<div class="col-md-4">
								<img name="foto2" id="foto2" width="120px" src="../foto/imagen.jpg" />
							</div>
							<div class="col-md-2">
								<label>FOTO</label>
							</div>	
							<div class="col-md-6">	
								<input type="text" name="FOTO" id="FOTO" class="form-control" required>
							</div>
						</div>

						<div class="row">

							<div class="col-md-6">
								<br/>
								
									   <input type="file" name="file1" id="file1" class="btn btn-primary"   onchange="if(!this.value.length)return false; Nombre();"/>
										
								
								<br/>
							</div>
						</div>	


					
						<div class="row">
							<div class="col-md-3">
								<label>DNI</label>
							</div>	
							<div class="col-md-9">	
								<input type="text" name="DNI"  id="DNI" class="form-control" required>
							</div>
						</div>
			
						<div class="row">
							<div class="col-md-3">
								<label>APELLIDO</label>
							</div>	
							<div class="col-md-9">	
								<input type="text" name="APELLIDO" id="APELLIDO" class="form-control" required>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<label>NOMBRE</label>
							</div>	
							<div class="col-md-9">	
								<input type="text" name="NOMBRE" id="NOMBRE" class="form-control" required>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
									<label>REVISTA
							</div>	
							<div class="col-md-9">		
									<select name="REVISTA" id="REVISTA">
									<option value="PLANTA PERMANENTE">PLANTA PERMANENTE</option>;
									<option value="CONTRATADO">CONTRATADO</option>;
									<option value="REEPLAZANTE">REEPLAZANTE</option>;
									<option value="TRANSITORIO">TRANSITORIO</option>;
									<option value="BECADO">BECADO</option>;
									</select>
									</label>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
									<label>ESCALAFON
							</div>
							<div class="col-md-9">
									<select name="ESCALAFON" id="ESCALAFON">
									<option value="GENERAL">GENERAL</option>;
									<option value="PROFESIONAL">PROFESIONAL</option>;
									</select>
									</label>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<label>SERVICIO
								<select name="SERVICIO" id="SERVICIO">
								<?php
											while($row2 = mysqli_fetch_array($servicios)){
											$ID_SERVICIO=$row2['ID_SERVICIO'];	
											$DESCRICION=$row2['DESCRIPCION'];
								?>
								
								<option value= <?php echo $ID_SERVICIO ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
								</select>
								</label>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
								<label>FUNCION</label>
							</div>
							<div class="col-md-9">	
								<input type="text" name="FUNCION" id="FUNCION" class="form-control" required>
							</div>
							
						</div>	
						<div class="row">
							<div class="col-md-3">
								<label>HORAS SEMANAL</label>
							</div>	
							<div class="col-md-9">	
								<input type="text" name="HS_SEMANAL" id="HS_SEMANAL" class="form-control" required>
							</div>
						</div>
						<div class="row">

							<div class="col-md-6">
								<label>EFECTOR
								<select name="EFECTOR" id="EFECTOR">
								<?php
											while($row2 = mysqli_fetch_array($efectores)){
											$ID=$row2['id'];	
											$DESCRICION=$row2['nombre'];
								?>
								
								<option value= <?php echo $ID ?> ><?php echo utf8_encode($DESCRICION) ?></option>;
								<?php }?>	
								</select>
								</label>
							</div>
						</div>								
					</div>


					<div class="modal-footer">
						<input id="btnCancelar" type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input  type="submit" class="btn btn-success" value="Guardar datos">
					</div>
				</form>

				<script>
  					 	$("#btnCancelar").click(function(event) {
	  					$("#add_empleado")[0].reset();
						   });
				</script>
				<script>
  					 	$("#btnCerrar").click(function(event) {
	  					$("#add_empleado")[0].reset();
						   });
				</script>

			</div>
		</div>
	</div>

   