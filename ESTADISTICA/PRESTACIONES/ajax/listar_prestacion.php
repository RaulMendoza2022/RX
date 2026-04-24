<?php
/*session_start();
$usuario=$_SESSION['usuario'];
$ID_USUARIO=$_SESSION['id'];*/

require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
//require_once ("../conexion4.php");

	/* Connect To Database*/
	

	
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
	//$query = mysqli_real_escape_string($con,(strip_tags($_REQUEST['query'], ENT_QUOTES)));
	//$query = 1;
	/*$query2 = $_REQUEST['query2'];
	$query3 = $_REQUEST['query3'];
    $query4 = $_REQUEST['query4'];
	$query5 = $_REQUEST['query5'];
	$query6 = $_REQUEST['query6'];*/
	//if ($query6==7){$query6="";}
	/*$tables="PERSONAL";
	$campos="*";
	$sWhere="PERSONAL.DNI LIKE '%".$query."%' AND PERSONAL.REVISTA LIKE '%".$query2."%' AND PERSONAL.FUNCION LIKE '%".$query3."%'AND PERSONAL.APELLIDO LIKE '%".$query4."%' AND PERSONAL.NOMBRE LIKE '%".$query5."%' AND PERSONAL.ID_SERVICIO = '$query6'";
	$sWhere.=" order by PERSONAL.NOMBRE";*/
	
	
	$tables="VENTAS";
	$campos="*";
	//$sWhere="order by DETALLE.ID_DETALLE DESC";
	

	include 'pagination.php'; //include pagination file
	//pagination variables
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = 10; //cuantos registros quieres mostrar
	$adjacents  = 4; //espacio entre páginas después del número de adyacentes
	$offset = ($page - 1) * $per_page;
	//Count the total number of row in your table*/
	$count_query   = mysqli_query($con,"SELECT count(*) AS numrows FROM $tables  ");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	else {echo mysqli_error($con);}
	$total_pages = ceil($numrows/$per_page);
	//main query to fetch the data
	$query = mysqli_query($con,"SELECT $campos FROM  $tables  order by VENTAS.id DESC LIMIT $offset,$per_page");
	//$query = mysqli_query($con,"SELECT $campos FROM  $tables where $sWhere");
	//loop through fetched data
	
 
 
		
	
	if ($numrows>0){
		
	?>
<div class="table-responsive">
    <table class="table table-striped table-bordered" id="tbl">
        <thead class="thead-dark">
					<tr>
						<th class='text-left'>N°</th>
						<th class='text-left'>FECHA</th>
						<th class='text-left'>DNI</th>
						<th class='text-left'>Apellido y Nombre </th>
						<th class='text-left'>MEDICO</th>
						<th class='text-left'>RADIOLOGO</th>
						<th class='text-left'>ORIGEN</th>
						<th class='text-left'></th>
						<th class='text-left'></th>
						
					</tr>
				</thead>
				<tbody>	
						<?php 
						$finales=0;
						while($row = mysqli_fetch_array($query)){	
							$id=$row['id'];
							$fecha=$row['fecha'];
							$dni=$row['dni'];
							$id_medico=$row['id_medico'];
							$id_radiologo=$row['id_radiologo'];
							$tipo=$row['tipo'];
							$finales++;

						// DATOS DEL MEDICO
							$queryM = mysqli_query($con,"SELECT * FROM  MEDICOS  WHERE ID_MEDICO='$id_medico'");
							$rowM = mysqli_fetch_array($queryM);
							$medico=$rowM['APELLIDO'].", ".$rowM['NOMBRE'];
						// DATOS DEL RADIOLOGO
							$queryR = mysqli_query($con,"SELECT * FROM  RADIOLOGOS  WHERE id_radiologo='$id_radiologo'");
							$rowR = mysqli_fetch_array($queryR);
							$radiolgo=$rowR['apellido'].", ".$rowR['nombre'];	
						
						// DATOS DEL PACIENTE
						$queryHC = mysqli_query($con,"SELECT * FROM  HCBasica  WHERE DNI='$dni'");
						$rowHC = mysqli_fetch_array($queryHC);
						$paciente=$rowHC['Apellido'].", ".$rowHC['Nombre'];
						?>	
						<tr class="text-left">
							
							
							<td ><?php echo $id;?></td>
							<td ><?php echo $fecha;?></td>
							<td ><?php echo $dni;?></td>
							<td ><?php echo $paciente;?></td>
							<td ><?php echo $medico;?></td>
							<td ><?php echo $radiolgo;?></td>
							<td ><?php echo $tipo;?></td>
							

							<td >
								<a href="#"  data-target="#editTramiteModal" class="edit" 
									data-toggle="modal" 
									data-id='<?php echo $id;?>' 
									data-fecha="<?php echo $fecha?>" 
									data-dni="<?php echo $dni?>" 
									data-paciente="<?php echo $paciente?>" 
									data-medico="<?php echo $id_medico; ?>" 
									data-radiologo="<?php echo $id_radiologo; ?>"
									data-tipo="<?php echo $tipo; ?>">
									<i class="material-icons" data-toggle="tooltip" title="Editar" >&#xE254;</i>
								</a>
								<a href="#deleteProductModal" class="delete" data-toggle="modal" data-id="<?php echo $id;?>"><i class="material-icons" data-toggle="tooltip" title="Eliminar">&#xE872;</i></a>
								
							</td>
							<td >
							<a href="#" onclick="javascript:ventanaSecundaria(<?php echo $id?>);return false " ><i class="material-icons" data-toggle="tooltip" title="Detalle">list</i></a>
							</td>

							
						</tr>
						<?php }?>
						<tr>
							<td colspan='10'> 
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

 
