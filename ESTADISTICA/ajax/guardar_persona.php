<?php
	if (empty($_POST['HC'])){
		$errors[] = "Ingrese la HC de la persona.";
	} elseif (!empty($_POST['HC'])){
		require_once ("../conexion3.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
	$HC = mysqli_real_escape_string($con,(strip_tags($_POST["HC"],ENT_QUOTES)));
	$DNI = mysqli_real_escape_string($con,(strip_tags($_POST["DNI"],ENT_QUOTES)));
	$APELLIDO = mysqli_real_escape_string($con,(strip_tags($_POST["APELLIDO"],ENT_QUOTES)));
	$NOMBRE = mysqli_real_escape_string($con,(strip_tags($_POST["NOMBRE"],ENT_QUOTES)));
	$SEXO = mysqli_real_escape_string($con,(strip_tags($_POST["SEXO"],ENT_QUOTES)));
	$FNACIMIENTO = mysqli_real_escape_string($con,(strip_tags($_POST["FNACIMIENTO"],ENT_QUOTES)));
	$DOMICILIO = mysqli_real_escape_string($con,(strip_tags($_POST["DOMICILIO"],ENT_QUOTES)));
	
	// REGISTER data into database
	$sql = "INSERT INTO HCBasica(id_hc, DNI, Apellido, Nombre, FechaNacimiento, Sexo, domicilio, estado_civil) 
	VALUES ('$HC','$DNI','$APELLIDO','$NOMBRE','$FNACIMIENTO','$SEXO','$DOMICILIO','0')";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
		$messages[] = "LA PERSONA ha sido guardado con éxito.".$_FILES['file1']['tmp_name'].$NOMBRE;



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