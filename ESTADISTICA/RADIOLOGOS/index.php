<?php include_once "/var/www/html/HOSPITALRX/includes/header.php";
require "/var/www/html/HOSPITALRX/modelo/conexion.php";
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
?>

<div class="table-wrapper">
    <div class="table-title">
        <div class="row">
            <div class="col-sm-5">
                <h2>Gestion de <b>Radiologos RX</b></h2>
            </div>
            <div class="col-sm-4">

            </div>

        </div>
    </div>



    <section class="main row">

        <div class="row">
            <div class="col-md-4">
                <div class="col-md-1">
                    <a href="#addProductModal" class="btn btn-success" data-toggle="modal"><i
                            class="material-icons">&#xE147;</i> <span></span></a>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                <div class="col-md-2">
                    <label>MP:</label>
                </div>
                <div class="col-md-4">
                    <input type="text" name="MP" id="MP" />
                </div>
                </div>
            </div>
        </div>


</div>

</section>

<div class='clearfix'></div>

<div id="loader"></div><!-- Carga de datos ajax aqui -->
<div id="resultados"></div><!-- Carga de datos ajax aqui -->
<div class='outer_div'></div><!-- Carga de datos ajax aqui -->




<!-- Add Modal HTML -->
<?php include("html/modal_add.php");?>
<!-- Delete Modal HTML -->
<?php include("html/modal_delete.php");?>
<!-- Add Detalle HTML -->
<?#php include("html/modal_tramite.php");?>


<script src="js/script2.js"></script>


<?php include_once "/var/www/html/HOSPITALRX/includes/footer.php"; ?>