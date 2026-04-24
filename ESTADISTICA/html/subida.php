<?php
if($_FILES["fichero"]["error"]){
    echo "Se ha producido un error:".$_FILES["fichero"]["error"];
}
else{
    $ruta="PERSONAL/foto/".basename($_FILES["fichero"]["name"]);
    $fichero=$_FILES["fichero"]["tmp_name"];
if(@move_uploaded_file($fichero,$ruta)){
echo "OK";
   echo $ruta;
    
    echo $fichero;
}
else {
    echo"error" ;
    
    echo $ruta;
    
    echo $fichero;
}
}
?>
