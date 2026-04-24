<?php
/*-------------------------
	Autor: Obed Alvarado
	Web: obedalvarado.pw
	Mail: info@obedalvarado.pw
	---------------------------*/
    // DB credentials.
	define('DB_HOST','localhost');
	define('DB_USER','raul');
	define('DB_PASS','rmendoza');
	define('DB_NAME','RX');
	# conectare la base de datos
    $con2=@mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if(!$con2){
        die("imposible conectarse: ".mysqli_error($con2));
    }
    if (@mysqli_connect_errno()) {
        die("Conexión falló: ".mysqli_connect_errno()." : ". mysqli_connect_error());
    }
?>
