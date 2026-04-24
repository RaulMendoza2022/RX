<div id="estadoProductModal" class="modal fade">
		<div class="modal-dialog">
			<div class="modal-content">
				<form name="estado_product" id="estado_product">
					<div class="modal-header">						
						<h4 class="modal-title">Cambiar estado</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					</div>
					<div class="modal-body">					
						<p>¿Seguro que quieres cambiar el estado?</p>
						<p class="text-warning"><small></small></p>
                       <!-- <input type="hidden" name="estado_id" id="estado_id">
                        <input type="hidden" name="estado" id="estado">-->
						<input type="text" name="estado_id" id="estado_id">
                        <input type="text" name="estado_edit" id="estado_edit">
					</div>
					<div class="modal-footer">
						<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
						<input type="submit" class="btn btn-danger" value="Cambiar">
					</div>
				</form>
			</div>
		</div>
	</div>