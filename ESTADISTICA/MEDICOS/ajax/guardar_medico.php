<?php
	require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
	$MP = mysqli_real_escape_string($con,(strip_tags($_POST["MP"],ENT_QUOTES)));
	$APELLIDO = mysqli_real_escape_string($con,(strip_tags($_POST["APELLIDO"],ENT_QUOTES)));
	$NOMBRE = mysqli_real_escape_string($con,(strip_tags($_POST["NOMBRE"],ENT_QUOTES)));
	$DNI = mysqli_real_escape_string($con,(strip_tags($_POST["DNI"],ENT_QUOTES)));
	$CELULAR = mysqli_real_escape_string($con,(strip_tags($_POST["CELULAR"],ENT_QUOTES)));
	$ESPECIALIDAD = mysqli_real_escape_string($con,(strip_tags($_POST["ESPECIALIDAD"],ENT_QUOTES)));
	// REGISTER data into database
	$sql = "INSERT INTO MEDICOS(MP,APELLIDO,NOMBRE,DNI,CELULAR,ESPECIALIDAD) 
	VALUES ('$MP','$APELLIDO','$NOMBRE','$DNI','$CELULAR','$ESPECIALIDAD')";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
		$messages[] = "El Medico ha sido guardado con éxito.";



    } else {
        $errors[] = "Lo sentimos, el registro falló. Por favor, regrese y vuelva a intentarlo.";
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