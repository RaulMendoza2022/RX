<?php
	if (empty($_POST['edit_id'])){
		$errors[] = "ID está vacío.";
	} elseif (!empty($_POST['edit_id'])){
	require_once ("../../conexion3.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    $id_detalle = mysqli_real_escape_string($con,(strip_tags($_POST["edit_id"],ENT_QUOTES)));
	$id_ventas = mysqli_real_escape_string($con,(strip_tags($_POST["edit_ventas"],ENT_QUOTES)));
	$id_practica = mysqli_real_escape_string($con,(strip_tags($_POST["edit_PRACTICA"],ENT_QUOTES)));
    $id_pelicula = mysqli_real_escape_string($con,(strip_tags($_POST["edit_PELICULA"],ENT_QUOTES)));
    $cantidad = mysqli_real_escape_string($con,(strip_tags($_POST["edit_CANTIDAD"],ENT_QUOTES)));
	
	// CANTIDAD ANTERIOR
	$PELICULAS = mysqli_query($con,"SELECT * FROM  DETALLE where DETALLE.ID_DETALLE='$id_detalle'");
	$rowPELICULAS  = mysqli_fetch_array($PELICULAS);
	$id_peliculas=$rowPELICULAS ['id_peliculas'];
	$cantidad_anterior=$rowPELICULAS ['CANTIDAD'];
	// determinar cantadidad a incrementar o decrementar
	
	// calcular stock
	$STOCKS = mysqli_query($con,"SELECT stock FROM  PELICULAS where PELICULAS.id_peliculas='$id_peliculas'");
	$rowSTOCK  = mysqli_fetch_array($STOCKS);

	if ($cantidad>$cantidad_anterior){
		$cantidad_redu=$cantidad-$cantidad_anterior;
		$STOCK=$rowSTOCK ['stock']-$cantidad_redu;
		}
	if ($cantidad<$cantidad_anterior){
		$cantidad_redu=$cantidad_anterior-$cantidad;
		$STOCK=$rowSTOCK ['stock']+$cantidad_redu;
		}
	if ($cantidad==$cantidad_anterior){$STOCK=$rowSTOCK ['stock'];}

	// UPDATE data into database

    $sql = "UPDATE DETALLE SET 	ID_VENTAS='".$id_ventas."', 
								ID_PRACTICA='".$id_practica."', 
								id_peliculas='".$id_pelicula."', 
								CANTIDAD='".$cantidad."'    
			WHERE ID_DETALLE='".$id_detalle."' ";
    $query = mysqli_query($con,$sql);

	// ACTUALIZAR STOCK
	$sql = "UPDATE PELICULAS SET  stock='".$STOCK."'  WHERE PELICULAS.id_peliculas='".$id_peliculas."' ";
	$query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
        $messages[] = "La practica sido actualizado con éxito.";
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