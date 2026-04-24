<?php
	if (empty($_POST['delete_id'])){
		$errors[] = "Id vacío.";
	} elseif (!empty($_POST['delete_id'])){
	require_once ("../../conexion3.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    $ID_DETALLE=intval($_POST['delete_id']);

 	// calcular CANTIDAD A REPONER
	$PELICULAS = mysqli_query($con,"SELECT * FROM  DETALLE where DETALLE.ID_DETALLE='$ID_DETALLE'");
	$rowPELICULAS  = mysqli_fetch_array($PELICULAS);
	$id_peliculas=$rowPELICULAS ['id_peliculas'];
	$CANTIDAD=$rowPELICULAS ['CANTIDAD'];
	//$CANTIDAD=2;
	// calcular stock FINAL
	$STOCKS = mysqli_query($con,"SELECT stock FROM  PELICULAS where PELICULAS.id_peliculas='$id_peliculas'");
	$rowSTOCK  = mysqli_fetch_array($STOCKS);
	$STOCK=$rowSTOCK ['stock']+$CANTIDAD;
	//$STOCK=5;
	// DELETE FROM  database
    $sql = "DELETE FROM  DETALLE WHERE ID_DETALLE='$ID_DETALLE'";
    $query = mysqli_query($con,$sql);
	// ACTUALIZAR STOCK
	$sql = "UPDATE PELICULAS SET  stock='".$STOCK."'  WHERE PELICULAS.id_peliculas='".$id_peliculas."' ";
	$query = mysqli_query($con,$sql);

    // if product has been added successfully
    if ($query) {
        $messages[] = "la practica ha sido eliminado con éxito.";
    } else {
        $errors[] = "Lo sentimos, la eliminación falló. Por favor, regrese y vuelva a intentarlo.";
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