<?php
require_once ("/var/www/html/HOSPITALRX/modelo/conexionRX.php");
$id = $_GET['id'];
$query = mysqli_query($con,"SELECT * FROM  PRACTICAS");
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD de productos con PHP - MySQL - jQuery AJAX </title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="/HOSPITALRX/assets/css/custom.css">
</head>

<body>

    <div class="container">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-6">
                        <h2>Detalle<b>Practicas</b></h2>
                    </div>

                </div>

            </div>

            <div class='col-md-2'>
                <label>T. N°:</label>
            </div>
            <div class='col-md-4'>
                <input type="text" class="form-control" id="id" value="<?php echo $id; ?>" />
            </div>
        </div>
        <div class="col-md-4">
            <a href="#addProductModal" class="btn btn-success" data-toggle="modal"><i
                    class="material-icons">&#xE147;</i> <span></span></a>
        </div>
        <div class='clearfix'></div>
       
        <div id="loader"></div><!-- Carga de datos ajax aqui -->
        <div id="resultados"></div><!-- Carga de datos ajax aqui -->
        <div class='outer_div'></div><!-- Carga de datos ajax aqui -->

        <!-- Delete Modal HTML -->
        <?php include("html/modal_delete.php");?>
        <!-- Edit Modal HTML -->
        <?php include("html/modal_edit.php");?>
        <!-- Add Modal HTML -->
        <?php include("html/modal_add.php");?>
</body>
<script src="js/script.js"></script>
<script language=javascript>
function ventanaSecundaria(id) {

    window.open("detalle/index.php?dni=" + id, "ventana1", "width=1300,height=700,left=120, top=120")
}
</script>