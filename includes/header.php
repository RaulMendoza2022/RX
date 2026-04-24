<?php session_start();
$id_user = $_SESSION['idUser'];
include "/var/www/html/HOSPITALRX/modelo/conexion.php";
$query = mysqli_query($conexion, "SELECT usuario FROM usuario where idusuario = '$id_user'");
$row = mysqli_fetch_array($query);
$usuario=$row['usuario'];
/*if (empty($_SESSION['active'])) {
    header('location: /var/www/html/HOSPITALRX/ESTADISTICA/');
}*/
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Panel RX</title>
  <link href="/HOSPITALRX/assets/css/styles.css" rel="stylesheet" />
    <link href="/HOSPITALRX/assets/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link rel="stylesheet" href="/HOSPITALRX/assets/js/jquery-ui/jquery-ui.min.css">
    <script src="/HOSPITALRX/assets/js/all.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/HOSPITALRX/assets/css/custom.css">
<script src="/HOSPITALRX/assets/js/jquery.js"></script>

<link rel="stylesheet" href="/includes/font/iconfont/material-icons.css">
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand" href="index.php">Rayos X</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
        <label class="navbar-brand">Hospital Ntra. Sra. del Rosario</label>
        <!-- Navbar-->
        
        <ul class="navbar-nav ml-auto">
     
            <li class="nav-item dropdown">   
                <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user fa-fw"></i><?php echo $usuario."  ";?></a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#nuevo_pass">Perfil</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="salir.php">Cerrar Sessión</a>
                </div>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="/HOSPITALRX/ESTADISTICA/PRESTACIONES/tramiteRX.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Prestaciones
                        </a>

                        <a class="nav-link" href="hclinica.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            H.Clinica
                        </a>

                        <a class="nav-link" href="/HOSPITALRX/ESTADISTICA/PRACTICAS/">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Practicas
                        </a>
                        <a class="nav-link" href="/HOSPITALRX/ESTADISTICA/MEDICOS/">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Medicos
                        </a>
                        <a class="nav-link" href="/HOSPITALRX/ESTADISTICA/RADIOLOGOS/">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Radiologos
                        </a>

                        <a class="nav-link" href="/HOSPITALRX/ESTADISTICA/REPORTES/">
                            <div class="sb-nav-link-icon"><i>&#xf080;</i></div>
                            Reportes
                        </a>


                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid mt-2">