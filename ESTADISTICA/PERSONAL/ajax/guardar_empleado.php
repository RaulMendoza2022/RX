<?php
	if (empty($_POST['DNI'])){
		$errors[] = "Ingresa el DNI del empleado.";
	} elseif (!empty($_POST['DNI'])){
		require_once ("../../modelo/conexion2.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
	$DNI = mysqli_real_escape_string($con,(strip_tags($_POST["DNI"],ENT_QUOTES)));
	$SERVICIO = mysqli_real_escape_string($con,(strip_tags($_POST["SERVICIO"],ENT_QUOTES)));
	$NOMBRE = mysqli_real_escape_string($con,(strip_tags($_POST["NOMBRE"],ENT_QUOTES)));
    $APELLIDO = mysqli_real_escape_string($con,(strip_tags($_POST["APELLIDO"],ENT_QUOTES)));
    $FUNCION = mysqli_real_escape_string($con,(strip_tags($_POST["FUNCION"],ENT_QUOTES)));
    $REVISTA = mysqli_real_escape_string($con,(strip_tags($_POST["REVISTA"],ENT_QUOTES)));
	$ESCALAFON = mysqli_real_escape_string($con,(strip_tags($_POST["ESCALAFON"],ENT_QUOTES)));
	$HS_SEMANAL = mysqli_real_escape_string($con,(strip_tags($_POST["HS_SEMANAL"],ENT_QUOTES)));
	$FOTO = mysqli_real_escape_string($con,(strip_tags($_POST["FOTO"],ENT_QUOTES)));
	$EFECTOR = mysqli_real_escape_string($con,(strip_tags($_POST["EFECTOR"],ENT_QUOTES)));
	$ESTADO="A";
	
	// REGISTER data into database
	$sql = "INSERT INTO PERSONAL
			(DNI, ID_SERVICIO,APELLIDO,NOMBRE , FUNCION, REVISTA, ESCALAFON, FOTO, ESTADO,HS, efector) 
			VALUES 
			('$DNI','$SERVICIO','$APELLIDO','$NOMBRE','$FUNCION','$REVISTA','$ESCALAFON','$FOTO','$ESTADO','$HS_SEMANAL','$EFECTOR')";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
		$messages[] = "El EMPLEADO ha sido guardado con éxito.".$_FILES['file1']['tmp_name'].$NOMBRE;

		$nombre = $FOTO;

		$dir_definitivo = "/var/www/html/PERSONAL/foto/";
		
		move_uploaded_file($_FILES['file1']['tmp_name'],$dir_definitivo.$nombre);

    } else {
        $errors[] = "Lo sentimos, el registro falló. Por favor, regrese y vuelva a intentarlo.";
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