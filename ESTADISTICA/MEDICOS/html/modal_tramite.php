
<div class="container"> 
<div  class="modal fade" id="addDetalleModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <form name="add_detalle" id="add_detalle"  method="post" enctype="multipart/form-data" >
            <div class="modal-header">						
						<h4 class="modal-title">Detalle Prestaciones</h4>
						<button id="btnCerrar" type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
            <div class="modal-body">
            <div class="row">
                            <div class="col-md-1">
								<label>N°:</label>
							</div>
                            <div class="col-md-4">	
                                <input type="text" class="form-control" placeholder="Buscar"  id="id_tramite_det" name="id_tramite_det"  />
                            </div>
            </div>


  
            <div class="row">
            
                            <div class="col-md-4">
							<label>PRESTACION:</label>
							</div>
                            <div class="col-md-3">	
                                <input type="text" class="form-control"  id="ID_PRESTACION" name="ID_PRESTACION"  />
                            </div>
            </div>                 
            <div class="row">
                            <div class="col-md-4">
                                <label>CANTIDAD:</label>
                            </div>  
                            <div class="col-md-3"> 
                                <input type="text"  class="form-control" name="CANTIDAD" id="CANTIDAD" value="1" />
                            </div>
                                            
            </div>     
            <div class="row"> 
                    <div class="col-sm-3">
			                <input  type="submit" class="btn btn-success" value="Agregar">
                    </div>
            </div> 
 
 

            <div id="loader2"></div><!-- Carga de datos ajax aqui -->
			<div id="resultados2"></div><!-- Carga de datos ajax aqui -->
			<div class='outer_div2'></div><!-- Carga de datos ajax aqui --> 

            <div class="modal-footer">

						<input id="btnCancelar" type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input  type="submit" class="btn btn-success" value="Guardar datos">
            </div> 
    </form>

</div>
</div>   
</div> 





