<?php
	if (empty($_POST['DNI'])){
		$errors[] = "DNI ";
	} elseif (!empty($_POST['DNI'])){
		require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
	
	$dni = mysqli_real_escape_string($con,(strip_tags($_POST["DNI"],ENT_QUOTES)));
	$fecha=mysqli_real_escape_string($con,(strip_tags($_POST["FECHA"],ENT_QUOTES)));
	$id_medico = mysqli_real_escape_string($con,(strip_tags($_POST["medico"],ENT_QUOTES)));
	$id_radiologo = mysqli_real_escape_string($con,(strip_tags($_POST["radiologo"],ENT_QUOTES)));
	//$id_radiologo =0;
	$tipo = mysqli_real_escape_string($con,(strip_tags($_POST["tipo"],ENT_QUOTES)));
	
	$sql = "INSERT INTO VENTAS(dni, fecha, id_medico, id_radiologo, tipo) VALUES ('$dni','$fecha','$id_medico','$id_radiologo','$tipo')";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
		$messages[] = "El TRAMITE ha sido guardado con éxito.";

    } else {
        $errors[] = "Lo sentimos, el registro falló. Por favor, regrese y vuelva a intentarlo. RX";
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