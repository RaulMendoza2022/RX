<?php
/*-------------------------
	Autor: Obed Alvarado
	Web: obedalvarado.pw
	Mail: info@obedalvarado.pw
	---------------------------*/
    // DB credentials.
	/*define('DB_HOST','localhost');
	define('DB_USER','raul');
	define('DB_PASS','rmendoza');
	define('DB_NAME','HOSPITAL');
	# conectare la base de datos
    $con=@mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if(!$con){
        die("imposible conectarse: ".mysqli_error($con));
    }
    if (@mysqli_connect_errno()) {
        die("Conexión falló: ".mysqli_connect_errno()." : ". mysqli_connect_error());
    }*/

	$server = "localhost";
	$user = "raul";
	$password = "rmendoza";
	$dbname = "HOSPITAL";
	try {
	// Conectar
	$con = new PDO("mysql:host=$server;dbname=$dbname", $user, $password);
	// Establecer el nivel de errores a EXCEPTION
	$con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (PDOException $e){
		echo "Error: " . $e->getMessage();
	}

?>