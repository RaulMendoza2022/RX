<?php
	if (empty($_POST['EDIT_DNI'])){
		$errors[] = "ID está vacío.";
	} elseif (!empty($_POST['EDIT_DNI'])){
		require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    

	$ID = mysqli_real_escape_string($con,(strip_tags($_POST["EDIT_ID"],ENT_QUOTES)));
	$DNI = mysqli_real_escape_string($con,(strip_tags($_POST["EDIT_DNI"],ENT_QUOTES)));
	$FECHA = mysqli_real_escape_string($con,(strip_tags($_POST["EDIT_FECHA"],ENT_QUOTES)));
    $MEDICO = mysqli_real_escape_string($con,(strip_tags($_POST["EDIT_MEDICO"],ENT_QUOTES)));
    $TIPO = mysqli_real_escape_string($con,(strip_tags($_POST["EDIT_TIPO"],ENT_QUOTES)));
    $RADIOLOGO = mysqli_real_escape_string($con,(strip_tags($_POST["EDIT_RADIOLOGO"],ENT_QUOTES)));
	
	// UPDATE data into database
	
	
    //$sql = "UPDATE HCBasica SET   domicilio='".$DOMICILIO."' WHERE DNI='".$DNI."' ";
	$sql = "UPDATE VENTAS SET 
							dni = 			'$DNI', 
							fecha = 		'$FECHA', 
							id_medico = 	'$MEDICO', 
							id_radiologo = 	'$RADIOLOGO',
							tipo = 			'$TIPO'
						 WHERE id = '$ID'";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
        $messages[] = "Lo Datos ha sido actualizado con éxito.";



	} else {
        $errors[] = "Lo sentimos, la actualización falló. Por favor, regrese y vuelva a intentarlo.";
    }
		
	} else 
	{
		$errors[] = "desconocidoxx.";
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