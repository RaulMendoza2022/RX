<?php
	if (empty($_POST['edit_ID_HORARIO'])){
		$errors[] = "ID está vacío.";
	} elseif (!empty($_POST['edit_ID_HORARIO'])){
	require_once ("../conexion2.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    $ID_HORARIO = mysqli_real_escape_string($con,(strip_tags($_POST["edit_ID_HORARIO"],ENT_QUOTES)));
	$F_DESDE = mysqli_real_escape_string($con,(strip_tags($_POST["edit_FECHAINICIAL"],ENT_QUOTES)));
    $F_HASTA= mysqli_real_escape_string($con,(strip_tags($_POST["edit_FECHAFINAL"],ENT_QUOTES)));
    $TIPO = mysqli_real_escape_string($con,(strip_tags($_POST["edit_TIPO"],ENT_QUOTES)));
    

	//$DNI=intval($_POST['edit_id']);
	// UPDATE data into database
    $sql = "UPDATE HS_PERSONAL SET ID_HORARIO='".$ID_HORARIO."', F_DESDE='".$F_DESDE."', F_HASTA='".$F_HASTA."', TIPO='".$TIPO."'  WHERE ID_HORARIO='".$ID_HORARIO."' ";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
        $messages[] = "El producto ha sido actualizado con éxito.";
    } else {
        $errors[] = "Lo sentimos, la actualización falló. Por favor, regrese y vuelva a intentarlo.";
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