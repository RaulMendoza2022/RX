<?php
	if (empty($_POST['estado_id'])){
		$errors[] = "Id vacío.";
	} elseif (!empty($_POST['estado_id'])){
	require_once ("../../modelo/conexion2.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    $DNI_estado=intval($_POST['estado_id']);
    $ESTADO=$_POST['estado_edit'];
    
    if ($ESTADO=="A"){$ESTADO2="P";} else{$ESTADO2="A";}
            
	
 
	// DELETE FROM  database
    
    $sql = "UPDATE PERSONAL SET ESTADO='".$ESTADO2."'   WHERE DNI='".$DNI_estado."' ";

    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
        $messages[] = "El emplado DNI:".$DNI_estado." a cambiado de estado:"."   ".$ESTADO."--->".$ESTADO2;
    } else {
        $errors[] = "Lo sentimos, la accion falló. Por favor, regrese y vuelva a intentarlo.";
    }
		
	} else 
	{
		$errors[] = "desconocido.";
	}
if (isset($errors)){
			
			?>
			<div class="alert alert-danger" role="alert">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
					<strong>Error!</strong> 
					<?php
						foreach ($errors as $error) {
								echo $error;
							}
						?>
			</div>
			<?php
			}
			if (isset($messages)){
				
				?>
				<div class="alert alert-success" role="alert">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<strong>¡Bien hecho!</strong>
						<?php
							foreach ($messages as $message) {
									echo $message;
								}
							?>
				</div>
				<?php
			}
?>