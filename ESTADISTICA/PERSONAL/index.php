<?php

include_once "includes/header.php";
require_once ("../modelo/conexion2.php");
$usuario=$_SESSION['usuario'];
$ID_USUARIO=$_SESSION['id'];
$servicios = mysqli_query($con,"SELECT ID_SERVICIO FROM  USUARIO_SER WHERE USUARIO_SER.ID_USUARIO='$ID_USUARIO'");
?>

        
            
            <section class="main row">
             

            <form class="col-md-12" >
                            <div class="col-md-2">
                                <label for="dni">DNI:</label>
                                <input type="text" class="form-control" placeholder="Buscar"  id="dni" name="dni" onkeyup="load(1);" />
                            </div>
                            <div class="col-md-3">
                                <label>APELLIDO:</label>
                                <input type="text" class="form-control" placeholder="Buscar"  id="apellido" onkeyup="load(1);" />
                            </div>
                            <div class="col-md-3">
                                <label>NOMBRE:</label>
                                <input type="text" class="form-control" placeholder="Buscar"  id="nombre" onkeyup="load(1);" />
                            </div>

                            <div class="col-md-4">
                                <label for="funcion">FUNCION:</label>
                                <input type="text" class="form-control" placeholder="Buscar"  id="funcion"name="funcion" onkeyup="load(1);" />
                            </div>


                            <div class="col-md-3">
                                <label>REVISTA:</label>
                                <select id="revista" name="revista" onchange="load(1);">
                                    <option value="PLANTA">PLANTA PERMANENTE</option> 
                                    <option value="CONTRATADO">CONTRATADO</option> 
                                    <option value="REEMPLAZANTE">REEMPLAZANTE</option>
                                    <option value="PROVICIONAL">PROVICIONAL</option> 
                                    <option value="BECADO">BECADO</option> 
                                    <option value="TRANSITORIO">TRANSITORIO</option>
                                    <option selected  value="">TODOS</option>

                                </select>
                               
                            </div>

                            <div class="col-md-3">
                                <label>SERVICIO
								<select name="servicio" id="servicio" onchange="load(1);">
								<?php
											while($row2 = mysqli_fetch_array($servicios)){
                                            $ID_SERVICIO=$row2['ID_SERVICIO'];	
                                            $servicios2 = mysqli_query($con,"SELECT DESCRIPCION FROM  SERVICIO WHERE SERVICIO.ID_SERVICIO='$ID_SERVICIO'");
                                            $row3 = mysqli_fetch_array($servicios2);
                                            $DESCRICION=$row3['DESCRIPCION'];
								?>
								
								<option  value= <?php echo $ID_SERVICIO ?> ><?php echo $DESCRICION ?></option>;
								<?php }?>	
							    </select>
						        </label>    
                            </div>  
                            <div class="col-md-3">
                                <label>ESTADO:</label>
                                <select id="estado" name="estado" onchange="load(1);">
                                    <option value="A">ACTIVO</option> 
                                    <option value="P">PASIVO</option>
                                </select>
                            </div>
                </form>	     
                           
                            

                </section>
               
                <div class="col-sm-2">
                        <br>
                        <a href="#addProductModal" class="btn btn-success" data-toggle="modal"><i class="material-icons">&#xE147;</i> <span>Agregar</span></a>
			</div>
			
			<div class='clearfix'></div>
			<hr>
			<div id="loader"></div><!-- Carga de datos ajax aqui -->
			<div id="resultados"></div><!-- Carga de datos ajax aqui -->
			<div class='outer_div'></div><!-- Carga de datos ajax aqui -->
            
			
    </div>
    <?php include_once "includes/footer.php"; ?>
        	<!-- Modal Estado HTML -->
	<?php include("html/modal_estado.php");?>
	<!-- Edit Modal HTML -->
	<?php include("html/modal_add.php");?>
	<!-- Edit Modal HTML -->
	<?php include("html/modal_edit.php");?>
	<!-- Delete Modal HTML -->
	<?php include("html/modal_delete.php");?>
	<!-- Modal Horario HTML -->
    <?php include("html/modal_horario.php");?>

	<script src="js/script.js"></script>


