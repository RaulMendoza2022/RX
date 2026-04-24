<?php include_once "includes/header.php";
include "../conexion.php";
include "conexion3.php";
$id_user = $_SESSION['idUser'];
$permiso = "medicos";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
}
if (!empty($_POST)) {
    $alert = "";
    if (empty($_POST['dni']) || empty($_POST['mp']) || empty($_POST['apellido']) || empty($_POST['nombre'])) {
        $alert = '<div class="alert alert-danger" role="alert">
        Todo los campos son obligatorios
        </div>';
    } else {
        $dni = $_POST['dni'];
        $mp = $_POST['mp'];
        $apellido = $_POST['apellido'];
        $nombre = ($_POST['nombre']);
        $especialidad = ($_POST['especialidad']);
        $telefono = ($_POST['telefono']);

        $query1 = mysqli_query($con, "SELECT * FROM MEDICOS where DNI = '$dni'");
        $result = mysqli_fetch_array($query1);
        if ($result > 0) {
            $alert = '<div class="alert alert-warning" role="alert">
                        El medico ya existe
                    </div>';
        } else {
            $query_insert = mysqli_query($con, "INSERT INTO MEDICOS(MP,APELLIDO,NOMBRE,DNI,CELULAR,ID_ESPECIALIDAD) 
                                                            values ('$mp', '$apellido', '$nombre', '$dni','$telefono','$especialidad')");
            if ($query_insert) {
                $alert = '<div class="alert alert-primary" role="alert">
                            medico registrado
                        </div>';
                header("Location: medicos.php");
            } else {
                $alert = '<div class="alert alert-danger" role="alert">
                        Error al registrar medicos
                    </div>';
            }
        }
    }
}
?>
<button class="btn btn-primary" type="button" data-toggle="modal" data-target="#nuevo_usuario"><i class="fas fa-plus"></i></button>
   <!-----------------------MODAL AGREGAR MEDICOS ---------------------->
<div id="nuevo_usuario" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="my-modal-title">Nuevo Medico</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" autocomplete="off">
                <div class="row">
                    <div class="col-md-4">
                        <label for="nombre">DNI:</label>
                    </div>    
                    <div class="col-md-8">
                        <input type="text" class="form-control" placeholder="Ingrese DNI" name="dni" id="dni">
                    </div>
                </div>    
                <div class="row">
                    <div class="col-md-4">
                        <label for="correo">MP:</label>
                    </div>    
                    <div class="col-md-8">
                        <input type="text" class="form-control" placeholder="Ingrese Matricula Prof." name="mp" id="mp">
                    </div>
                </div>
                <div class="row">
                <!-----------------------MODAL AGREGAR MEDICOS ---------------------->   </div>    
                <div class="row">
                    <div class="col-md-4">
                        <label for="clave">NOMBRE:</label>
                    </div>    
                    <div class="col-md-8">
                        <input type="text" class="form-control" placeholder="Ingrese Nombre" name="nombre" id="nombre">
                    </div>
                </div>   
                <div class="row">
                    <div class="col-md-4">
                        <label for="clave">ESPECIALIDAD:</label>
                    </div>    
                    <div class="col-md-8">    
                        <input type="text" class="form-control" placeholder="Ingrese Especialidad" name="especialidad" id="especialidad">
                    </div>
                </div>     
                <div class="row">
                    <div class="col-md-4">
                        <label for="clave">TELEFONO:</label>
                    </div>
                    <div class="col-md-8">    
                        <input type="text" class="form-control" placeholder="Ingrese Telefono" name="telefono" id="telefono">
                    </div>
                </div>    
                    <input type="submit" value="Registrar" class="btn btn-primary">
                </form>
            </div>
        </div>
    </div>
</div>
   <!-----------------------lISTAR   MEDICOS      ---------------------->
<div class="table-responsive">
    <?php echo isset($alert) ? $alert : ''; ?>  
    <table class="table table-hover table-striped table-bordered mt-2" id="tbl">
        <thead class="thead-dark">
            <tr>
                
                <th>ID</th>
                <th>DNI</th>
                <th>MP</th>
                <th>APELLIDO</th>
                <th>NOMBRE</th>
                <th>ESPECIALIDAD</th>
                <th>CEL</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php ?>
            <?php
            //include "../conexion.php";
            require_once ("conexion3.php");
            //$profesiones = mysqli_query($con,"SELECT *  FROM  PROFESION ");
            $query = mysqli_query($con, "SELECT * FROM MEDICOS ORDER BY ID_MEDICO DESC");
            $result = mysqli_num_rows($query);
            if ($result > 0) {
                while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>

                        <td><?php echo $data['ID_MEDICO']; ?></td>
                        <td><?php echo $data['DNI']; ?></td>
                        <td><?php echo $data['MP']; ?></td>
                        <td><?php echo $data['APELLIDO']; ?></td>
                        <td><?php echo $data['NOMBRE']; ?></td>
                        <td><?php echo $data['ID_ESPECIALIDAD']; ?></td>
                        <td><?php echo $data['CELULAR']; ?></td>
                        <td>
                            
                                
                                <a href="editar_medico.php?id=<?php echo $data['ID_MEDICO']; ?>" class="btn btn-success"><i class='fas fa-edit'></i></a>
                                <form action="eliminar_medico.php?id=<?php echo $data['ID_MEDICO']; ?>" method="post" class="confirmar d-inline">
                                    <button class="btn btn-danger" type="submit"><i class='fas fa-trash-alt'></i> </button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
            <?php }?>
        </tbody>
    </table>
</div>
<?php include_once "includes/footer.php"; ?>