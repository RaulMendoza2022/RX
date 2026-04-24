<?php
	require_once ("../../conexion2.php");
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
	$id = intval($_REQUEST['id']);
	$f_inicial = intval($_REQUEST['f_inicial']);
	//$f_inicial = "2021-01-01";
 	$tables="DETALLE_HS";
	$campos="*";
	$query = mysqli_query($con,"SELECT * FROM  DETALLE_HS  WHERE DETALLE_HS.ID_HORARIO=$id");
	$row = mysqli_fetch_array($query);
	$id_hs=$row['ID_HORARIO'];

	$query1 = mysqli_query($con,"SELECT * FROM  HS_PERSONAL  WHERE HS_PERSONAL.ID_HORARIO=$id_hs");
	$row1 = mysqli_fetch_array($query1);
	$TIPO=$row1['TIPO'];
	$f_desde=$row1['F_DESDE'];
	$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sabado");
	$query = mysqli_query($con,"SELECT * FROM  DETALLE_HS  WHERE DETALLE_HS.ID_HORARIO=$id");
	?>
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th >N°</th>
						<th>DIA</th>
						<th>Est.</th>
						<th style="text-align: center;">Entr.</th>
						<th >Salid.</th>
                        <th style="text-align: center;">Entr.</th>
						<th >Salid.</th>
                        <th style="text-align: center;">Entr.</th>
						<th>Salid.</th>
					<th></th>
					</tr>
				</thead>
				<tbody>	
						<?php 
					
	$cont=1;	
	$num=date('N', strtotime($f_desde));
	if ($num>6){$num=0;}
			
while($row = mysqli_fetch_array($query)){	
           		
							$id_hs=$row['ID_HORARIO'];
							$id_det=$row['ID_DETALLE'];
							$dia=$row['DIA'];
							$estado=$row['ESTADO'];
							$he1=$row['HS_E1'];
                            $ht1=$row['HS_T1'];
							$he2=$row['HS_E2'];
                            $ht2=$row['HS_T2'];
							$he3=$row['HS_E3'];
                            $ht3=$row['HS_T3'];
							$periodo=$_GET['mes'];
							$fechaComoEntero2 = $periodo."-".$dia;
							$dia_semana = (int) (date("w", strtotime($fechaComoEntero2)));
						?>	
								<tr>

<td>							
<input type="hidden"  name="<?php echo "ID_DETALLE".$cont;?>" id="<?php echo "ID_DETALLE".$cont;?>" size=20  style="font-size:10px; width:20px; border: 0" value="<?php echo $id_det;?>" >
<input type="text"  name="<?php echo "DIA".$cont;?>" id="<?php echo "DIA".$cont;?>" size=20  style="font-size:10px; width:20px; border: 0" value="<?php echo $dia;?>" >
</td>
<td>
<input type="text"  name="<?php echo "NUM".$cont;?>" id="<?php echo "NUM".$cont;?>"  size=20  style="font-size:10px; width:20px; border: 0" value="<?php 
 if ($TIPO=="V"){echo $dias[$num];}else {echo $dias[$dia];}?>">
</td>

<td>
<input type="text"  name="<?php echo "ESTADO".$cont;?>" id="<?php echo "ESTADO".$cont;?>"  size=20  style="font-size:10px; width:20px; border: 0" value="<?php echo $estado;?>">
</td>
<td>
    <input  type="text"   name="<?php echo "HE_1".$cont;?>" id="<?php echo "HE_1".$cont;?>"  size=30 style="font-size:10px; width:45px; border: 0" value="<?php echo $he1;?>">
</td>
<td>
<input type="text" name="<?php echo "HT_1".$cont;?>" id="<?php echo "HT_1".$cont;?>"  size=30  style="font-size:10px; width:45px; border: 0" value="<?php echo  $ht1;?>" >
</td>
<td>
    <input  type="text"   name="<?php echo "HE_2".$cont;?>" id="<?php echo "HE_2".$cont;?>"  size=40 style="font-size:10px; width:45px; border: 0" value="<?php echo $he2;?>">
</td>
<td>
<input type="text" name="<?php echo "HT_2".$cont;?>" id="<?php echo "HT_2".$cont;?>"  size=20  style="font-size:10px; width:45px; border: 0"  value="<?php echo  $ht2;?>">
</td>
<td>
    <input  type="text"   name="<?php echo "HE_3".$cont;?>" id="<?php echo "HE_3".$cont;?>"  size=40 style="font-size:10px; width:45px; border: 0" value="<?php echo $he3;?>">
</td>
<td>
<input type="text" name="<?php echo "HT_3".$cont;?>" id="<?php echo "HT_3".$cont;?>"  size=20  style="font-size:10px; width:45px; border: 0" value="<?php echo  $ht3;?>" >
</td>
</tr>

						<?php $cont++; $num++;
						if ($num>6){$num=0;}
					}
						?>
						
				</tbody>			
			</table>
		</div>	
 
<?php }	?>     