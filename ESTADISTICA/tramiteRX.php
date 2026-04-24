<?php include_once "includes/header.php";
require "../conexion.php";
require_once ("conexion3.php");
$usuarios = mysqli_query($conexion, "SELECT * FROM usuario");
$totalU= mysqli_num_rows($usuarios);

$profesiones = mysqli_query($con,"SELECT *  FROM  PROFESION ");
$tramites = mysqli_query($con,"SELECT *  FROM  TRAMITES ");
$medicos = mysqli_query($con,"SELECT *  FROM  MEDICOS ");
$radiologos = mysqli_query($con,"SELECT *  FROM  RADIOLOGOS ");
$practicas=mysqli_query($con,"SELECT *  FROM  PRACTICAS ");
?>

        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-5">
						<h2>Gestion de <b>Prestaciones RX</b></h2>
                    </div >
                    <div class="col-sm-4">
				
                    </div >
                    
                </div>
            </div>
			
         
            
            <section class="main row">
             

            <form name="add_prestacion" id="add_prestacion" method="post" enctype="multipart/form-data" >

                        <div class="row">
                            <div class="col-md-1">
								<label>DNI:</label>
							</div>
                            <div class="col-md-2">	
                                <input type="text" class="form-control" placeholder="Buscar"  id="DNI" name="DNI" required autofocus autocomplete="off" />
                            </div>
                            <div class="col-sm-1">
                            <input id="btnBuscar" type="submit" class="material-icons" value= "&#xE037;" onclick="buscarpersonal()">
			                </div> 

                            <div class="col-md-4">
                                <label>APELLIDO Y NOMBRE:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="text"    id="APELLIDO"  style="border:none;" readonly/>
                            </div>


                        </div> 
                        <div class="row">
                              <hr style="border-color:red;">
                        </div>       

                        <div class="row"> 
                            <div class="col-md-1">
                                <label>FECHA:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="date"   name="FECHA" id="FECHA"   />
                            </div>
                            <div class="col-md-1">
                                <label>MEDICO:</label>
                            </div>  

                            <div class="col-md-4">      
								<select name="medico" id="medico" >
								<?php
											while($row2 = mysqli_fetch_array($medicos)){
                                            $ID_MEDICO=$row2['ID_MEDICO'];	
                                            $APELLIDO=$row2['APELLIDO'].", ".$row2['NOMBRE'];
								?>
								
								<option   value= <?php echo $ID_MEDICO ?> ><?php echo $APELLIDO ?></option>;
								<?php }?>	
							    </select>
						         
                            </div> 

                            <div class="col-md-1">
                                <label>ORIGEN:</label>
                            </div>  
                            <div class="col-md-2">      
								<select name="tipo" id="tipo" >

								<option   value= "Consultorio" >Consultorio</option>;
								<option   value= "Sala" >Sala</option>;	
							    <option   value= "Guardia" >Guardia</option>;
                                <option   value= "C.Privado" >C.Privado</option>;
                                </select>
						         
                            </div> 
                        <div class="row">
                            <div class="col-md-4">
                                <label>RADIOLOGO:</label>
                            </div>  

                            <div class="col-md-4">      
								<select name="radiologo" id="radiologo" >
								<?php
											while($row2 = mysqli_fetch_array($radiologos)){
                                            $ID_MEDICO=$row2['id_radiologo'];	
                                            $APELLIDO=$row2['apellido'].", ".$row2['nombre'];
								?>
								
								<option   value= <?php echo $ID_MEDICO ?> ><?php echo $APELLIDO ?></option>;
								<?php }?>	
							    </select>
						         
                            </div> 
                        </div>     
                        </div>   
                       
                            <div class="col-sm-3">
                            <input  type="submit" class="btn btn-success" value="Agregar">
			                </div> 
                        </div> 
                </form>	
                 
                 </section>
 
			<div class='clearfix'></div>

			<div id="loader"></div><!-- Carga de datos ajax aqui -->
			<div id="resultados"></div><!-- Carga de datos ajax aqui -->
			<div class='outer_div'></div><!-- Carga de datos ajax aqui -->
            
			


	<!-- Add Modal HTML -->
	<?//php include("html/modal_add.php");?>
    <!-- Add Persona -->
    <?//php include("html/modal_add_persona.php");?>
	<!-- Edit Modal HTML -->
	<?php include("html/modal_edit_tramite.php");?>
    <!-- Delete Modal HTML -->
	<?php include("html/modal_delete.php");?>
    <!-- Add Detalle HTML -->
    <?php include("html/modal_tramite.php");?>
    

	<script src="js/script2.js"></script>
 




<script>
						function buscarpersonal(){
  						//document.getElementById("APELLIDO").value="MENDOZA";
  						//document.getElementById("NOMBRE").value= document.getElementById("DNI").value;
						var valor = document.getElementById("DNI").value;  
                        
						var parametros = {"DNI" : valor  };
   						$.ajax({
           				type: "POST",
            			url: "ajax/buscar_personal.php",
            			data: parametros,
             			beforeSend: function(objeto){
               			$("#resultados2").html("Enviando...");
             			 },
            			success: function(datos){
						var res = datos.split("-");
						$("#resultados2").html(datos);
						$('#APELLIDO').val(res[3]+", "+res[4]);

						$('#SEXO').val(res[5]);
                        $('#SEXO2').val(res[5]);
						$('#EDAD').val(res[6]);
                        $('#EDAD2').val(res[6]);
						$('#FEMISION').val(res[7]+"-"+res[8]+"-"+res[9]);
                        $('#FEMISION2').val(res[7]+"-"+res[8]+"-"+res[9]);
						$('#FVENCIMIENTO').val(res[10]+"-"+res[11]+"-"+res[12]);
                        $('#FVENCIMIENTO2').val(res[10]+"-"+res[11]+"-"+res[12]);
                        $('#DOMICILIO').val(res[13]);
                        $('#FNACIMIENTO').val(res[14]+"-"+res[15]+"-"+res[16]);
                        $('#PROFESION2').val(res[17]);
                        $('#PROFESION').val(res[19]);
                        $('#HC').val(res[18]);
                        $('#DNI2').val(valor);

            			load(1);
            			$('#editProductModal').modal('hide');
         			 }
   					 });
 						 event.preventDefault();
					}
				</script>

<script language=javascript>
function ventanaSecundaria (id){
 
    window.open("detalle/index.php?id="+id,"ventana1","width=600,height=600,left=420, top=220")
}
</script>  
<?php include_once "includes/footer.php"; ?>


