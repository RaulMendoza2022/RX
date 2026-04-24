<?php

	require_once ("../conexion3.php");//Contiene funcion que conecta a la base de datos
	//$sql = "UPDATE PERSONAL SET DNI='".$DNI."', NOMBRE='".$NOMBRE."', APELLIDO='".$APELLIDO."', FUNCION='".$FUNCION."',  REVISTA='".$REVISTA."', ESCALAFON='".$ESCALAFON."', FOTO='".$FOTO."', ID_HORARIO='".$HORARIO."'  WHERE DNI='".$DNI."' ";	
	$sql = "UPDATE DETALLE_HS 
				
				SET 
					
   		
					ESTADO = :ESTADO ,		
					HS_E1 = :HS_E1 ,
					HS_T1 = :HS_T1 ,  
					HS_E2 = :HS_E2 , 
					HS_T2 = :HS_T2 , 
					HS_E3 = :HS_E3 , 
					HS_T3 = :HS_T3   
				
				WHERE DETALLE_HS.ID_DETALLE = :ID_DETALLE";
	$stmt=$con->prepare($sql);

	$stmt->bindParam(':ID_DETALLE', $ID_DETALLE);
	//$stmt->bindParam(':DIA', $DIA );
	$stmt->bindParam(':ESTADO', $ESTADO );
	$stmt->bindParam(':HS_E1', $HS_E1);
	$stmt->bindParam(':HS_T1', $HS_T1);
	$stmt->bindParam(':HS_E2', $HS_E2 );
	$stmt->bindParam(':HS_T2', $HS_T2 );
	$stmt->bindParam(':HS_E3', $HS_E3 );
	$stmt->bindParam(':HS_T3', $HS_T3 );
	
	$cont=1;
	//$ID_HORARIO   	= $_POST['ID_HORARIO'];
	$ultimoDia=32;
while ($cont<33)	{ 
	$ID_DETALLE		= $_POST['ID_DETALLE'.$cont];
	$DIA      		= $_POST['DIA'.$cont];
	$ESTADO 		= $_POST['ESTADO'.$cont];
	$HS_E1 =  (!empty($_POST['HE_1'.$cont]))    ?  $_POST['HE_1'.$cont]    : NULL ;
	$HS_T1 =  (!empty($_POST['HT_1'.$cont]))    ?  $_POST['HT_1'.$cont]    : NULL ;
	$HS_E2 = (!empty($_POST['HE_2'.$cont])) ?  $_POST['HE_2'.$cont] : NULL ;
	$HS_T2 =  (!empty($_POST['HT_2'.$cont]))    ?  $_POST['HT_2'.$cont]    : NULL;
	$HS_E3 = (!empty($_POST['HE_3'.$cont])) ?  $_POST['HE_3'.$cont] : NULL ;
	$HS_T3 =  (!empty($_POST['HT_3'.$cont])) ?  $_POST['HT_3'.$cont] : NULL ;
try{	
	$stmt->execute();
	$messages[] = "Se ha insertado correctamente";
	}catch(Exception $e){
	$errors[] =  "No fue posible la inserción. Error: ".$e->GetMessage(); 
	}finally{	
	$con=null;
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
			$cont++;
		}
?>