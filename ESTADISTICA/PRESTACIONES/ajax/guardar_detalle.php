<?php
	if (empty($_POST['ID_PRESTACION'])){
		$errors[] = "Ingresa ID ";
	} elseif (!empty($_POST['ID_PRESTACION'])){
		require_once ("../conexion3.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
	
	$ID_PRESTACION = mysqli_real_escape_string($con,(strip_tags($_POST["ID_PRESTACION"],ENT_QUOTES)));
	$ID_VENTAS=mysqli_real_escape_string($con,(strip_tags($_POST["N_TRAMITE"],ENT_QUOTES)));
	$CANTIDAD = mysqli_real_escape_string($con,(strip_tags($_POST["CANTIDAD"],ENT_QUOTES)));

	$sql = "INSERT INTO DETALLE(ID_VENTAS, ID_PRESTACION, CANTIDAD) VALUES ('$ID_VENTAS','$ID_PRESTACION',$CANTIDAD)";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
		$messages[] = "El TRAMITE ha sido guardado con éxito.";

    } else {
        $errors[] = "Lo sentimos, el registro falló. Por favor, regrese y vuelva a intentarlo. xx";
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