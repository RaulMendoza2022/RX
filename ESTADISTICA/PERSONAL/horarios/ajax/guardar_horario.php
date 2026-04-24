<?php

		require_once ("../conexion2.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
    $F_DESDE = mysqli_real_escape_string($con,(strip_tags($_POST["FECHAINICIAL"],ENT_QUOTES)));
	$F_HASTA = mysqli_real_escape_string($con,(strip_tags($_POST["FECHAFINAL"],ENT_QUOTES)));
    $TIPO = mysqli_real_escape_string($con,(strip_tags($_POST["TIPO"],ENT_QUOTES)));
    $DNI = mysqli_real_escape_string($con,(strip_tags($_POST["DNI"],ENT_QUOTES)));

	
	// REGISTER data into database
    $sql = "INSERT INTO HS_PERSONAL (DNI, ID_HORARIO,F_DESDE, F_HASTA, TIPO) VALUES ('$DNI',NULL,'$F_DESDE','$F_HASTA','$TIPO')";
   	$query = mysqli_query($con,$sql);
	//$ultimo_id = mysql_insert_id($sql); 
	$ultimo_id=$con->insert_id;
	   // if product has been added successfully
    
	   $dias = array("Do","Lu","Ma","Mi","Ju","Vi","Sa");
	   $dia = (int) (date("w", strtotime($F_DESDE)));
/************ Calcular ultimo dia **********/
$dato = explode("-", $F_DESDE); 
$mes = $dato[1];
$anio = $dato[0];
$ultimoDia = date("d",(mktime(0,0,0,$mes+1,1,$anio)-1));
//$ultimoDia=31;
	   $cont=1;
	   $dias[$dia];

	   if ($query) {
        $messages[] = "El horario ha sido guardado con éxito.";
		if ($TIPO=="F"){
		$sql = "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '1', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
   		$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '2', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
		$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '3', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
		$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '4', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
		$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '5', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
		$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '6', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
		$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
		VALUES ('$ultimo_id', NULL, '0', 'T', NULL, NULL, NULL, NULL, NULL, NULL)";   
		} else{

			$sql = "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$cont', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
			$cont++;
		while($cont<=$ultimoDia){
			if ($dia>5){$dia=0;} else{ $dia++;}
			$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$cont', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
			$cont++;
		}
			/*if ($dia>5){$dia=0;} else{ $dia++;}
			$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$dias[$dia]', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
			if ($dia>5){$dia=0;} else{ $dia++;}
			$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$dias[$dia]', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
			if ($dia>5){$dia=0;} else{ $dia++;}
			$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$dias[$dia]', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
			if ($dia>5){$dia=0;} else{ $dia++;}
			$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$dias[$dia]', 'T', NULL, NULL, NULL, NULL, NULL, NULL);";
			if ($dia>5){$dia=0;} else{ $dia++;}
			$sql .= "INSERT INTO DETALLE_HS (ID_HORARIO, ID_DETALLE, DIA, ESTADO, HS_E1, HS_T1, HS_E2, HS_T2, HS_E3, HS_T3) 
			VALUES ('$ultimo_id', NULL, '$dias[$dia]', 'T', NULL, NULL, NULL, NULL, NULL, NULL)";  */

		}   
		$query = mysqli_multi_query($con,$sql);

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