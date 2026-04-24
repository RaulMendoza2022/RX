<?php include_once "includes/header.php";
require "../conexion.php";
require_once ("conexion3.php");
$usuarios = mysqli_query($conexion, "SELECT * FROM usuario");
$totalU= mysqli_num_rows($usuarios);

$profesiones = mysqli_query($con,"SELECT *  FROM  PROFESION ");
$tramites = mysqli_query($con,"SELECT *  FROM  TRAMITES ");
$medicos = mysqli_query($con,"SELECT *  FROM  MEDICOS ");
$practicas=mysqli_query($con,"SELECT *  FROM  PRACTICAS "); 
                         
$fecha= date("Y-m-d"); 
?>


 

        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-5">
						<h2>Gestion de <b>Tramites</b></h2>
                    </div >
                    <div class="col-sm-4">
				
                    </div >
                    
                </div>
            </div>
			
         
            
            <section class="main row">
             

            <form class="col-md-12" >

                        <div class="row">
                            <div class="col-md-1">
								<label>DNI:</label>
							</div>
                            <div class="col-md-2">	
                                <input type="text" class="form-control" placeholder="Buscar"  id="DNI" name="DNI" required autofocus autocomplete="off" />
                            </div>
                       
			                

                        </div> 
                        <div class="row">
                              <hr style="border-color:red;">
                        </div>       
                        <div class="row">
                            <div class="col-md-1">
                                <label>PACIENTE:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="text"    id="APELLIDO"  style="border:none;" readonly/>
                            </div>
                            <div class="col-md-3">
                                <input type="text"   id="NOMBRE" style="border:none;" readonly />
                            </div>

                        </div>  

   
                        <hr style="border-color:red;">
                        <div class="row"> 

                            <div class="col-md-1">
                                <label>FECHA:</label>
                            </div>  
                            <div class="col-md-2"> 
                                <input type="date"   id="FECHA" value="<?php echo $fecha; ?>" />
                            </div>



                            <div class="col-md-1">
                                <label>MEDICO:</label>
                            </div>  

                            <div class="col-md-2">      
								<select name="medico" id="medico" onchange="buscarpersonal()">
								<?php
											while($row2 = mysqli_fetch_array($medicos)){
                                            $ID_MEDICO=$row2['ID_MEDICO'];	
                                            $APELLIDO=$row2['APELLIDO'];
								?>
								
								<option   value= <?php echo $ID_MEDICO ?> ><?php echo $APELLIDO ?></option>;
								<?php }?>	
							    </select>
						         
                            </div> 
                        </div> 
    <hr style="border-color:red;">
                    <div class="row"> 
                            <div class="col-md-1">
							<label>PRESTACION:</label>
							</div>
                            <div class="col-md-2">	
                                <input type="text" class="form-control" placeholder="Buscar"  id="ID_PRESTACION" name="ID_PRESTACION"  autocomplete="off" />
                            </div>
                            <div class="col-sm-1">
                            <input id="btnBuscar" type="submit" class="material-icons" value= "&#xE037;" onclick="buscarprestacion()">
			                 </div>
                            <div class="col-md-1">
                                <label>CANTIDAD:</label>
                            </div>  
                            <div class="col-md-2"> 
                                <input type="text"   id="CANTIDAD" value="1" />
                            </div>
                            <div class="col-sm-3">
                            <a href="#addProductModal" class="btn btn-success" data-toggle="modal" onclick="buscarpersonal()"> <span>Agregar</span></a>
			                </div> 
                        </div> 
                </form>	     
                           
          

                </section>
               

			
			<div class='clearfix'></div>
            <hr style="border-color:red;">
			<div id="loader"></div><!-- Carga de datos ajax aqui -->
			<div id="resultados"></div><!-- Carga de datos ajax aqui -->
			<div class='outer_div'></div><!-- Carga de datos ajax aqui -->
            
			


	<!-- Add Modal HTML -->
	<?php include("html/modal_add.php");?>
    <!-- Add Persona -->
    <?php include("html/modal_add_persona.php");?>
	<!-- Delete Modal HTML -->
	<?php include("html/modal_delete.php");?>
    
	<!-- Edit Modal HTML -->
	<?php include("html/modal_edit.php");?>
    <?php include("html/modal_edit_tramite.php");?>
	<script src="js/script.js"></script>
 



<?php include_once "includes/footer.php"; ?>
<script>
						function buscarpersonal(){
  						//document.getElementById("APELLIDO").value="MENDOZA";
  						//document.getElementById("NOMBRE").value= document.getElementById("DNI").value;
						var valor = document.getElementById("DNI").value;  
                        //var profesion = document.getElementById("profesion").value;
                        var cantidad = document.getElementById("CANTIDAD").value; 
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
						$('#APELLIDO').val(res[3]);
                        $('#APELLIDO2').val(res[3]);
                        $('#NOMBRE').val(res[4]);
                        $('#NOMBRE2').val(res[4]);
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
                        //$('#TRAMITE2').val(profesion);
                        //$('#TRAMITE3').val(profesion);
                        $('#CANTIDAD2').val(cantidad);
                        $('#CANTIDAD3').val(cantidad);
            			load(1);
            			$('#editProductModal').modal('hide');
         			 }
   					 });
 						 event.preventDefault();
					}
				</script>




