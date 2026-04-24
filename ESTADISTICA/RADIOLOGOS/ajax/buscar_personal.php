<?php
	if (empty($_POST['DNI'])){
		
		$errors[] = "Ingresa el DNI del empleado.";
	} elseif (!empty($_POST['DNI'])){
			require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
 

	// UPDATE data into database
    $DNI=$_POST['DNI'];  
	//$DNI=26285871;
	$query = mysqli_query($con,"SELECT * FROM  HCBasica  WHERE DNI='".$DNI."'");
	$row2 = mysqli_fetch_array($query);
	$APELLIDO=$row2['Apellido'];
	$NOMBRE=$row2['Nombre'];
	$SEXO=$row2['Sexo'];
	$DOMICILIO=$row2['domicilio'];
	$FN=$row2['FechaNacimiento'];
	$PROFESION=$row2['profesion'];
	//$query2 = mysqli_query($con,"SELECT * FROM  PROFESION  WHERE id='".$PROFESION."'");
	//$row3 = mysqli_fetch_array($query2);
	//$PROFESION_D=$row3['descripcion'];
	$PROFESION_D="null";
	$HC=$row2['id_hc'];
	$hoy = date('Y-m-d');

	$f_hasta = strtotime ( '+1 year' , strtotime ( $hoy ) ) ;
	$f_hasta = date ( 'Y-m-j' , $f_hasta );

	$EDAD=$hoy-$FN;
	
    if ($DNI==$row2['DNI']) {
		
        $messages[] = "-".$APELLIDO."-".$NOMBRE."-".$SEXO."-".$EDAD."-".$hoy."-".$f_hasta."-".$DOMICILIO."-".$FN."-".$PROFESION_D."-".$HC."-".$PROFESION."-";
    } else {
        $errors[] = "persona  NO EXISTE";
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