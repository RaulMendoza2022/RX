<?php
	
	/* Connect To Database*/
	
	require_once ("../../conexion2.php");
	
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
	//$DNI2 = intval($_REQUEST['query']);
	$DNI2 = intval($_REQUEST['query']);
 	//$DNI2=$_GET['dni'];
	$tables="COMPENZATORIO";
	$campos="*";
	$sWhere=" COMPENZATORIO.DNI LIKE '%".$DNI2."%'";
	$sWhere.=" order by COMPENZATORIO.FECHA";
	
	$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sabado");
	include 'pagination.php'; //include pagination file
	//pagination variables
	$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
	$per_page = intval($_REQUEST['per_page']); //how much records you want to show
	$adjacents  = 4; //gap between pages after number of adjacents
	$offset = ($page - 1) * $per_page;
	//Count the total number of row in your table*/
	$count_query   = mysqli_query($con,"SELECT count(*) AS numrows FROM $tables ");
	if ($row= mysqli_fetch_array($count_query)){$numrows = $row['numrows'];}
	else {echo mysqli_error($con);}
	$total_pages = ceil($numrows/$per_page);
	//main query to fetch the data
	$query = mysqli_query($con,"SELECT * FROM  HS_PERSONAL  WHERE HS_PERSONAL.DNI=$DNI2");

	//loop through fetched data
	
 
 
		
	
	if ($numrows>0){
		
	?>
		<div class="table-responsive">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						 <th>ID</th>
						<th>TIPO</th>
						<th>F_DESDE</th>
						<th>F_HASTA </th>
                        <th>ACCIONES</th>
					<th></th>
					</tr>
				</thead>
				<tbody>	
						<?php 
						$finales=0;
						
		while($row = mysqli_fetch_array($query)){	
							$ID_HORARIO=$row['ID_HORARIO'];
							$F_DESDE=$row['F_DESDE'];
							$F_HASTA=$row['F_HASTA'];
							$TIPO=$row['TIPO'];
							$finales++;

						?>	
						<tr class="<?php echo $text_class;?>">
							<td ><?php echo $ID_HORARIO;?></td>
							<td ><?php echo $TIPO;?></td>
							<td ><?php echo $F_DESDE;?></td>
							<td ><?php echo $F_HASTA;?></td>
							<td>
								<a href="#"  data-target="#editProductModal" class="edit" data-toggle="modal" data-f_final='<?php echo $F_HASTA;?>' data-f_inicial='<?php echo $F_DESDE;?>'  data-tipo='<?php echo $TIPO;?>' data-id='<?php echo $ID_HORARIO;?>' ><i class="material-icons" data-toggle="tooltip" title="Editar" >&#xE254;</i></a>
								<a href="#deleteProductModal" class="delete" data-toggle="modal" data-id="<?php echo $ID_HORARIO;?>"><i class="material-icons" data-toggle="tooltip" title="Eliminar">&#xE872;</i></a>
								<a href="#"  data-target="#horarioDetProductModal" class="edit" data-toggle="modal" data-id='<?php echo $ID_HORARIO;?>' data-FECHAFINAL='<?php echo $F_HASTA;?>' data-FECHAINICIAL="<?php echo $F_DESDE;?>"  ><i class="material-icons" data-toggle="tooltip" title="horarios" >event</i></a>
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