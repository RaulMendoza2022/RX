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
<link rel="stylesheet" href="css/custom.css">

	<title>Menu Principal</title>
         
</head> 

<body>

    <div class="container">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-6">
						<h2>HOSPITAL NTRA. SRA. DEL ROSARIO <b>Abra Pampa- Jujuy</b></h2>
					</div>
				<div class="col-sm-6">
					<nav>
						<ul>
							<li><a href="#">Inicio</a></li>
							<li><a href="#">Contacto</a></li>
							<li><a href="#">Ayuda</a></li>
							<li><a href="#">Cerrar Secion</a></li>				
						</ul>
					</nav><!-- / nav -->
				</div>
        </div>
    </div>

			<div class='col-sm-4 pull-right'>
				<div id="custom-search-input">
                            <div class="input-group col-md-12">
							
							<?php 
								// MENU
								
								$foto1 = "personal.png";
								$foto2 = "estadistica.png";
								$foto3 = "laboratorio.png";
								$foto4 = "enfermeria.png";
								$foto5 = "aps.jpg";
								$foto6 = "sistemas.jpg";
							
								echo '<a href="PERSONAL/index.php"><img src="imagenes/'.$foto1.'" border="0"  width="150" height="150"></a>';
								echo '    ';
								echo '<img src="imagenes/'.$foto2.'" border="0" width="150" height=150">';  
								echo '    ';
								echo '<img src="imagenes/'.$foto3.'" border="0" width="150" height="150">';
								echo '<img src="imagenes/'.$foto4.'" border="0" width="150" height="150">';
								echo '    ';
								echo '<img src="imagenes/'.$foto5.'" border="0" width="150" height="150">';
								echo '<img src="imagenes/'.$foto6.'" border="0" width="150" height="150">';
								?> 		
							
							</div>
							
                </div>
			</div>
		
	<section id="main-content">
		<article>
			<div class="content"> 
				
				
			</div>
</article> <!-- /article -->
</section> <!-- / #main-content -->
 



<footer id="main-footer">
		<p>&copy; 2018 <a href="http://192.168.210.8">msaludjujuy.gog.ar</a></p>
</footer> <!-- / #main-footer -->
	 
<!-- Login Modal HTML -->
	 <?php include("html/modal_login.php");?>
</body> 
</html> 