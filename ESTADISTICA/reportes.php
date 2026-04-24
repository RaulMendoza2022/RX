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
$id=1;
$dni=26285871;
?>

        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-5">
						<h2>Gestion de <b>Reportes</b></h2>
                    </div >
                    <div class="col-sm-4">
				
                    </div >
                    
                </div>
            </div>
			
         
            
            <section class="main row">
             

            <form name="add_prestacion" id="add_prestacion" method="post" enctype="multipart/form-data" >

 

                        <div class="row"> 
                            <div class="col-md-1">
                                <label>FECHA Desde:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="date"   name="FECHA" id="FECHA"   />
                            </div>
                            <div class="col-md-1">
                                <label>FECHA Hasta:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="date"   name="FECHA" id="FECHA"   />
                            </div>
                        </div>   
                       
                            <div class="col-sm-3">
                            <input  type="submit" class="btn btn-success" value="Generar">

                            <a href="#" onclick="javascript:ventanaSecundaria(<?php echo $id?>,<?php echo $dni?>);return false " ><i class="material-icons" data-toggle="tooltip" title="Detalle">list</i></a>
			                </div> 
                        </div> 
                </form>	
                 
                 </section>
 
			<div class='clearfix'></div>

			<div id="loader"></div><!-- Carga de datos ajax aqui -->
			<div id="resultados"></div><!-- Carga de datos ajax aqui -->
			<div class='outer_div'></div><!-- Carga de datos ajax aqui -->
            
			


	<!-- Add Modal HTML -->
	<?php include("html/modal_add.php");?>
    <!-- Add Persona -->
    <?php include("html/modal_add_persona.php");?>
	<!-- Delete Modal HTML -->
	<?php include("html/modal_delete.php");?>
    <!-- Add Detalle HTML -->
    <?php include("html/modal_tramite.php");?>
    
	<!-- Edit Modal HTML -->
	<?php include("html/modal_edit.php");?>
<script language=javascript>
function ventanaSecundaria (id,dni){
    window.open("carnet.php?id="+id+"&dni="+dni+"","ventana1","width=900,height=500,left=120, top=120")
}
</script>  
