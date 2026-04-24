<?php include_once "/var/www/html/HOSPITALRX/includes/header.php";
require "/var/www/html/HOSPITALRX/modelo/conexionRX.php";
?>

<div class="table-wrapper">
    <div class="table-title">
        <div class="row">
            <div class="col-sm-5">
                <h2>Gestion de <b>Reportes</b></h2>
            </div>
        </div>
    </div>
    
        <section class="main row">
            <div class="row">
                <div class="col-md-1">
                    <label>AÑO:</label>
                </div>
                <div class="col-md-2">
                    <select id="anio" name="anio" onchange="load(1);">
                        <option value="2019">2019</option>
                        <option value="2020">2020</option>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                        <option value="2023">2023</option>
                        <option selected="2024">2024</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <label>MES:</label>
                </div>
                <div class="col-md-2">
                    <select id="mes" name="mes" onchange="load(1);">
                        <option value="1">Enero</option>
                        <option value="2">Febre.</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Sept.</option>
                        <option value="10">Oct.</option>
                        <option value="11">Nov.</option>
                        <option value="12">Dic.</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary" onclick="drawChart()">
                        <i class="material-icons">&#xE147;</i> Generar
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="#"
                        onclick="ventanaSecundaria(<?php echo $id; ?>, <?php echo $dni; ?>, document.getElementById('variable').value); return false;">
                        <i class="material-icons" data-toggle="tooltip" title="Detalle">&#xE415;</i>
                        <span></span>
                    </a>
                </div>
            </div>
        </section>

    


   

    <div id="loader"></div><!-- Carga de datos ajax aqui -->
    <div id="resultados"></div><!-- Carga de datos ajax aqui -->
    <div class='outer_div'></div><!-- Carga de datos ajax aqui -->
</div>
<input type="input" name="variable" id="variable"> <!-- Input oculto para la variable -->
<!-- Mostrar el valor de la variable en la página -->
<h3>Valor de la Variable del Gráfico</h3>
<p id="valorGrafico"></p>
<!-- Asegúrate de que este div esté presente para mostrar el gráfico -->
<div id="grafico" style="width: 900px; height: 500px;"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<!-- Script para crear el grafico -->
<script type="text/javascript">
google.charts.load("current", {
    packages: ["corechart"]
});
google.charts.setOnLoadCallback(drawChart);

function drawChart() {
    var data = google.visualization.arrayToDataTable([
        ['Task', 'Hours per Day'],
        ['Work', 11],
        ['Eat', 2],
        ['Commute', 2],
        ['Watch TV', 2],
        ['Sleep', 7]
    ]);

    var options = {
        title: 'My Daily Activities',
        is3D: true,
    };

    var chart = new google.visualization.PieChart(document.getElementById('grafico'));
    chart.draw(data, options);

    // Guardar la imagen del gráfico en el input oculto
    //document.getElementById('variable').value = chart.getImageURI();

    // Mostrar el valor de la variable en la página
    // document.getElementById('valorGrafico').innerText = chart.getImageURI();
    document.getElementById('variable').value = chart.getImageURI();
}
</script>
<script language="javascript">
function ventanaSecundaria(id, dni, variable) {
    window.open("reporte.php?id=" + id + "&dni=" + dni + "&grafico=", "ventana1",
        "width=900,height=500,left=120,top=120");
}

function generarReporte() {
    // Lógica para generar el reporte
}

function generarPDF() {
    // Lógica para generar el PDF
}
</script>

<?php include_once "/var/www/html/HOSPITALRX/includes/footer.php"; ?>