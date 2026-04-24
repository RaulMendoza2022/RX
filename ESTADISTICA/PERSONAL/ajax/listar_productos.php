<?php
session_start();
$usuario=$_SESSION['usuario'];
$ID_USUARIO=$_SESSION['id'];
require_once ("../../modelo/conexion2.php");


	/* Connect To Database*/
	

	
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
	$query = mysqli_real_escape_string($con,(strip_tags($_REQUEST['query'], ENT_QUOTES)));
	$query2 = $_REQUEST['query2'];
	$query3 = $_REQUEST['query3'];
    $query4 = $_REQUEST['query4'];
	$query5 = $_REQUEST['query5'];
	$query6 = $_REQUEST['query6'];
	$query7 = $_REQUEST['query7'];
	if ($query6==7){$query6="";}
	$tables="PERSONAL";
	$campos="*";
	$sWhere="
	PERSONAL.DNI LIKE '%".$query."%' 
	AND PERSONAL.REVISTA LIKE '%".$query2."%' 
	AND PERSONAL.FUNCION LIKE '%".$query3."%'
	AND PERSONAL.APELLIDO LIKE '%".$query4."%' 
	AND PERSONAL.NOMBRE LIKE '%".$query5."%' 
	AND PERSONAL.ID_SERVICIO = '$query6'
	AND PERSONAL.ESTADO = '$query7'
	";
	$sWhere.=" order by PERSONAL.NOMBRE";
	
	
	include 'pagination.php'; //include pagination file
	//pagination variables
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = intval($_REQUEST['per_page']); //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
	//Count the total number of row in your table*/
	$count_query   = mysqli_query($con,"SELECT count(*) AS numrows FROM $tables where $sWhere ");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	else {echo mysqli_error($con);}
	$total_pages = ceil($numrows/$per_page);
	//main query to fetch the data
	$query = mysqli_query($con,"SELECT $campos FROM  $tables where $sWhere LIMIT $offset,$per_page");
	//loop through fetched data
	
 
	if ($numrows>0){
		?>
		<div class="table-responsive">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th class='text-left'>FOTO</th>
						<th class='text-left'>DNI</th>
						<th class='text-left'>NOMBRE</th>
						<th class='text-left'>APELLIDO </th>
						<th class='text-left'>SERVICIO </th>
						<th class='text-left'>REVISTA</th>
						<th class='text-left'>EDIT./ELIM./HS.</th>
						<th class='text-left'>ESTADO</th>
					</tr>
				</thead>
				<tbody>	
						<?php 
						$finales=0;
						while($row = mysqli_fetch_array($query)){	
							$DNI=$row['DNI'];
							$NOMBRE=$row['NOMBRE'];
							$APELLIDO=$row['APELLIDO'];
							$FUNCION=$row['FUNCION'];
							$REVISTA=$row['REVISTA'];
                            $ESCALAFON=$row['ESCALAFON'];
							$FOTO=$row['FOTO'];
							$HS=$row['HS'];
							$ESTADO=$row['ESTADO'];
							$ID_EFECTOR=$row['efector'];
							$finales++;

							$ID_SERVICIO=$row['ID_SERVICIO'];
							$SERVICIOS= mysqli_query($con,"SELECT * FROM  SERVICIO WHERE SERVICIO.ID_SERVICIO=$ID_SERVICIO");
							$row2 = mysqli_fetch_array($SERVICIOS);
							$SERVICIO=$row2['DESCRIPCION'];

							$EFECTORES= mysqli_query($con,"SELECT * FROM  EFECTOR WHERE id=$ID_EFECTOR");
							$row2 = mysqli_fetch_array($EFECTORES);
							$EFECTOR=$row2['nombre'];

							if ($ESTADO == "P"){$COLOR='red';$COLOR3='delete';	}
							else {$COLOR='black';$COLOR3='time';}
						?>	
						<tr class="text-left">
							<td><img  width="60px" src="/PERSONAL/foto/<?php echo $FOTO; ?>" /></td>
							
							<td class='text-center'><?php echo "<font color='$COLOR'>".$DNI."</font>";?></td>
							<td ><?php echo "<font color='$COLOR'>".$NOMBRE."</font>";?></td>
							<td ><?php echo "<font color='$COLOR'>".$APELLIDO."</font>";?></td>
							<td ><?php echo "<font color='$COLOR'>".$SERVICIO."</font>";?></td>
							<td ><?php echo "<font color='$COLOR'>".$REVISTA."</font>";?></td>
							
							<td ><a href="#"  data-target="#editProductModal" class="edit" 
											data-toggle="modal" 
											data-escalafon='<?php echo $ESCALAFON;?>' 
											data-nombre="<?php echo $NOMBRE?>" 
											data-apellido="<?php echo $APELLIDO?>" 
											data-funcion="<?php echo $FUNCION?>" 
											data-servicio="<?php echo $ID_SERVICIO?>"
											data-revista="<?php echo $REVISTA;?>" 
											data-foto="<?php echo $FOTO;?>" 
											data-hora="<?php echo $HORARIO;?>" 
											data-id="<?php echo $DNI; ?>" 
											data-hs="<?php echo $HS; ?>"
											data-efector="<?php echo $ID_EFECTOR; ?>">
									<i class="material-icons" data-toggle="tooltip" title="Editar" >&#xE254;</i></a>
							<a href="#deleteProductModal" class="delete" data-toggle="modal" data-id="<?php echo $DNI;?>"><i class="material-icons" data-toggle="tooltip" title="Eliminar">&#xE872;</i></a>
							<a href="#" class="time" onclick="javascript:ventanaSecundaria(<?php echo $DNI?>,);return false " ><i class="material-icons" data-toggle="tooltip" title="Horarios">timer</i></a>
							</td>
							<td ><?php echo "<font color='$COLOR'>".$ESTADO."</font>";?><a href="#estadoProductModal" class="<?php echo $COLOR3;?>"  
									data-toggle="modal" data-id="<?php echo $DNI;?>" data-estado="<?php echo $ESTADO;?>">
									<i class="material-icons" data-toggle="tooltip" title="Estado">&#xE837;</i>
								</a>
							</td>
							
						</tr>
						<?php }?>
						<tr>
							<td colspan='6'> 
								<?php 
									$inicios=$offset+1;
									$finales+=$inicios -1;
									echo "Mostrando $inicios al $finales de $numrows registros";
									echo paginate( $page, $total_pages, $adjacents);
								?>
							</td>
						</tr>
				</tbody>			
			</table>
		</div>	
 
	
	
	<?php	
	}	
}
?>          
  
<script language=javascript>
function ventanaSecundaria (dni){

    window.open("horarios/index.php?dni="+dni,"ventana1","width=700,height=500,left=120, top=120")
}
</script>  