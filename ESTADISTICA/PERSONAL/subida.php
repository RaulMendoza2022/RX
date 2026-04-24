<?php
	if (empty($_POST['edit_id'])){
		$errors[] = "ID está vacío.";
	} elseif (!empty($_POST['edit_id'])){
	require_once ("../conexion2.php");//Contiene funcion que conecta a la base de datos
	// escaping, additionally removing everything that could be (html/javascript-) code
	$DNI = mysqli_real_escape_string($con,(strip_tags($_POST["edit_dni"],ENT_QUOTES)));
	$SERVICIO = mysqli_real_escape_string($con,(strip_tags($_POST["edit_servicio"],ENT_QUOTES)));
	$NOMBRE = mysqli_real_escape_string($con,(strip_tags($_POST["edit_nombre"],ENT_QUOTES)));
    $APELLIDO = mysqli_real_escape_string($con,(strip_tags($_POST["edit_apellido"],ENT_QUOTES)));
    $FUNCION = mysqli_real_escape_string($con,(strip_tags($_POST["edit_funcion"],ENT_QUOTES)));
    $REVISTA = mysqli_real_escape_string($con,(strip_tags($_POST["edit_revista"],ENT_QUOTES)));
    $ESCALAFON = mysqli_real_escape_string($con,(strip_tags($_POST["edit_escalafon"],ENT_QUOTES)));
    $FOTO = mysqli_real_escape_string($con,(strip_tags($_POST["edit_foto"],ENT_QUOTES)));
	$HORARIO = mysqli_real_escape_string($con,(strip_tags($_POST["HORARIO"],ENT_QUOTES)));  

	$DNI=intval($_POST['edit_id']);
	// UPDATE data into database
    $sql = "UPDATE PERSONAL SET DNI='".$DNI."',ID_SERVICIO='".$SERVICIO."', NOMBRE='".$NOMBRE."', APELLIDO='".$APELLIDO."', FUNCION='".$FUNCION."',  REVISTA='".$REVISTA."', ESCALAFON='".$ESCALAFON."', FOTO='".$FOTO."', ID_HORARIO='".$HORARIO."'  WHERE DNI='".$DNI."' ";
    $query = mysqli_query($con,$sql);
    // if product has been added successfully
    if ($query) {
		
		/*************SUBIR IMAGEN AL SERVIDOR */
if($_FILES["file1"]["error"]){
   // echo "Se ha producido un error:".$_FILES["file1"]["error"];
}
else{
    $ruta="foto/".basename($_FILES["file1"]["name"]);
    $fichero=$_FILES["file1"]["tmp_name"];
if(@move_uploaded_file($fichero,$ruta)){
    $messages[] = "la foto OK";
}
else {
    $errors[] = "foto error";
}
}

$messages[] = "El EMPLEADO ha sido actualizado con éxito.";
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