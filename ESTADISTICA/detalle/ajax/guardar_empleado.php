<?php

	require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    $ID = mysqli_real_escape_string($con,(strip_tags($_POST["id"],ENT_QUOTES)));
	$CANTIDAD = mysqli_real_escape_string($con,(strip_tags($_POST["CANTIDAD"],ENT_QUOTES)));
	//$CANTIDADCD = mysqli_real_escape_string($con,(strip_tags($_POST["CANTIDADCD"],ENT_QUOTES)));
    $PRACTICA = mysqli_real_escape_string($con,(strip_tags($_POST["PRACTICA"],ENT_QUOTES)));
	$PELICULA =0;
	//$PELICULA = mysqli_real_escape_string($con,(strip_tags($_POST["PELICULA"],ENT_QUOTES)));
	$FRENTE = mysqli_real_escape_string($con,(strip_tags($_POST["FRENTE"],ENT_QUOTES)));
	if ($FRENTE=="on"){$FRENTE=1;}else{$FRENTE=0;}
	$PERFIL = mysqli_real_escape_string($con,(strip_tags($_POST["PERFIL"],ENT_QUOTES)));
	if ($PERFIL=="on"){$PERFIL=1;}else{$PERFIL=0;}
	$IZQUIERDA = mysqli_real_escape_string($con,(strip_tags($_POST["IZQUIERDA"],ENT_QUOTES)));
	if ($IZQUIERDA=="on"){$IZQUIERDA=1;}else{$IZQUIERDA=0;}
	$DERECHA = mysqli_real_escape_string($con,(strip_tags($_POST["DERECHA"],ENT_QUOTES)));
	if ($DERECHA=="on"){$DERECHA=1;}else{$DERECHA=0;}
	//$CD = mysqli_real_escape_string($con,(strip_tags($_POST["CD"],ENT_QUOTES)));
	//if ($CD=="on"){$CD=1;}else{$CD=0;}

	/*$FRENTE = 1;
	$PERFIL = 1;
	$IZQUIERDA = 0;
	$DERECHA = 0;*/
	// CONSULTAR STOCK
	/*$STOCKS = mysqli_query($con,"SELECT stock FROM  PELICULAS where PELICULAS.id_peliculas='$PELICULA'");
	$rowSTOCK  = mysqli_fetch_array($STOCKS);
	$STOCK=$rowSTOCK ['stock']-$CANTIDAD;*/

	// REGISTER data into database

	//if($STOCK>=0){
	
		
		$sql = "INSERT INTO DETALLE (
								ID_VENTAS, 
								ID_PRACTICA,
								id_peliculas,
								frente,
								perfil,
								izquierda,
								derecha,
								CANTIDAD)

				VALUES  (	'$ID',
							'$PRACTICA',
							'$PELICULA',
							'$FRENTE',
							'$PERFIL',
							'$IZQUIERDA',
							'$DERECHA',
							'$CANTIDAD')";
		$query = mysqli_query($con,$sql);
	//}else {
    //    $errors[] = "no hay stock";
    //}

    // if product has been added successfully
    if ($query) {
		$sql = "UPDATE PELICULAS SET  stock='".$STOCK."'  WHERE id_peliculas='".$PELICULA."' ";
    	$query = mysqli_query($con,$sql);
        $messages[] = "El Detalle ha sido guardado con éxito.";
    } else {
        $errors[] = "Lo sentimos, el registro falló. Por favor, regrese y vuelva a intentarlo. ".$FRENTE.$PERFIL;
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