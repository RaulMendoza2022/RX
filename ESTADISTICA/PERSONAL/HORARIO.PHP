<html> 
<body> 
  
<?php 
require_once ("../conexion2.php");
$result = mysqli_query($con,"SELECT * FROM HORARIO"); 

if ($row = mysqli_fetch_array($result)){ 
   echo "<table border = '1'> \n"; 
   echo "<tr><td>CODIGO</td><td>DESCRIPCION</td></tr> \n"; 
   do { 
      echo "<tr><td>".$row["ID_HORARIO"]."</td><td>".$row["DESCRIPCION"]."</td></tr> \n"; 
   } while ($row = mysqli_fetch_array($result)); 
   
   echo "</table> \n"; 
} else { 
echo "¡ No se ha encontrado ningún registro !"; 
} 
?> 
  
</body> 
</html>