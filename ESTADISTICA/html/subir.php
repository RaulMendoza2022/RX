<?php
$archivo = $_FILES['file1']['tmp_name'];
$nombre = basename($_FILES['fiel1']['name']);
$tipo = $_FILES['fiel1']['type'];
$tamano = $_FILES['fiel1']['size'];
$ruta="../foto/".$nombre;

move_uploaded_file($archivo,$ruta);


?>
