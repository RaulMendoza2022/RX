<?php
/*session_start();
$usuario=$_SESSION['usuario'];
$ID_USUARIO=$_SESSION['id'];*/
require_once ("../../conexion3.php");


	/* Connect To Database*/
	

	
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
	$ID_VENTAS = intval($_REQUEST['query']);
	//$DNI2 = intval($_REQUEST['query']);
	/*$tables="PERSONAL";
	$campos="*";
	$sWhere="PERSONAL.DNI LIKE '%".$query."%' AND PERSONAL.REVISTA LIKE '%".$query2."%' AND PERSONAL.FUNCION LIKE '%".$query3."%'AND PERSONAL.APELLIDO LIKE '%".$query4."%' AND PERSONAL.NOMBRE LIKE '%".$query5."%' AND PERSONAL.ID_SERVICIO = '$query6'";
	$sWhere.=" order by PERSONAL.NOMBRE";*/
	
	
	$tables="DETALLE";
	$campos="*";
	$sWhere="order by DETALLE.ID_DETALLE DESC";
	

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
	$query = mysqli_query($con,"SELECT $campos FROM  $tables where DETALLE.ID_VENTAS='$ID_VENTAS' order by DETALLE.ID_DETALLE DESC LIMIT $offset,$per_page");
	//$query = mysqli_query($con,"SELECT $campos FROM  $tables  order by DETALLE.ID_DETALLE DESC LIMIT $offset,$per_page");
	//$query = mysqli_query($con,"SELECT $campos FROM  $tables where $sWhere");
	//loop through fetched data
	
 
 
		
	
	if ($numrows>0){
		
	?>
<div class="table-responsive">
    <table class="table table-striped table-bordered" id="tbl">
        <thead class="thead-dark">
					<tr>
						
						<th class='text-left'>PRACTICA</th>
						<th class='text-left'>Fre.</th>
						<th class='text-left'>Per.</th>
						<th class='text-left'>Izq.</th>
						<th class='text-left'>Der.</th>
						<th class='text-left'>Recu.</th>
						<th class='text-left'>Cant.</th>


						<th class='text-left'>EDIT./ELIM./HS.</th>
						
					</tr>
				</thead>
				<tbody>	
						<?php 
						$finales=0;
						while($row = mysqli_fetch_array($query)){	
							$id_detalle=$row['ID_DETALLE'];
							$id_practica=$row['ID_PRACTICA'];
							$id_pelicula=$row['id_peliculas'];
							$frente=$row['frente'];
							if($frente==1){$frente="checked";}else{$frente="";}
							$perfil=$row['perfil'];
							if($perfil==1){$perfil="checked";}else{$perfil="";}
							$derecha=$row['derecha'];
							if($derecha==1){$derecha="checked";}else{$derecha="";}
							$izquierda=$row['izquierda'];
							if($izquierda==1){$izquierda="checked";}else{$izquierda="";}
							$cantidad=$row['CANTIDAD'];
							/*$cd=$row['cd'];
							if($cd==1){$cd="checked";}else{$cd="";}
							$cantidadcd=$row['CANTIDADCD'];*/
							$valor="checked";
							$finales++;
							/********* DETALLE PRACTICA ********/
							$practicas = mysqli_query($con,"SELECT * FROM  PRACTICAS where PRACTICAS.ID_PRACTICA='$id_practica'");
							$row_practicas = mysqli_fetch_array($practicas);
							$practica=$row_practicas['DESCRIPCION'];
							/********* DETALLE PELICULA ********/
							$peliculas = mysqli_query($con,"SELECT * FROM  PELICULAS where PELICULAS.id_peliculas='$id_pelicula'");
							$row_peliculas = mysqli_fetch_array($peliculas);
							$pelicula=$row_peliculas['descripcion'];
						?>	
						<tr class="text-left">
							
							
							<td ><?php echo $practica;?></td>
							<td ><input type="checkbox" <?php echo $frente;?> /></td>
							<td ><input type="checkbox" <?php echo $perfil;?> /></td>
							<td ><input type="checkbox" <?php echo $izquierda;?> /></td>
							<td ><input type="checkbox" <?php echo $derecha;?> /></td>
							<td ><?php echo $pelicula;?></td>
							<td ><?php echo $cantidad;?></td>
							
							


							<td ><a href="#"  data-target="#editProductModal" class="edit" data-toggle="modal" data-detalle='<?php echo $id_detalle;?>' data-practica="<?php echo $id_practica;?>" data-pelicula="<?php echo $id_pelicula;?>" data-cantidad="<?php echo $cantidad;?>" ><i class="material-icons" data-toggle="tooltip" title="Editar" >&#xE254;</i></a>
							<a href="#deleteProductModal" class="delete" data-toggle="modal" data-id="<?php echo $id_detalle;?>"><i class="material-icons" data-toggle="tooltip" title="Eliminar">&#xE872;</i></a>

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
