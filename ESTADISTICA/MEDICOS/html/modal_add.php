<div id="addProductModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form name="add_medico" id="add_medico">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Medico</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                </div>

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-1">
                            <label>MP:</label>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="MP" id="MP" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label>DNI:</label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="DNI" id="DNI" class="form-control" required>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label>APELLIDO</label>
                            <input type="text" name="APELLIDO" id="APELLIDO" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>NOMBRE</label>
                            <input type="text" name="NOMBRE" id="NOMBRE" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label>CELULAR:</label>
                            <input type="text" name="CELULAR" id="CELULAR" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label>ESPECIALIDAD</label>
                            <input type="text" name="ESPECIALIDAD" id="ESPECIALIDAD" class="form-control" required>
                        </div>

                    </div>
					

                </div>
                <div class="modal-footer">
                    <input type="button" class="btn btn-default" data-dismiss="modal" value="Cancelar">
                    <input type="submit" class="btn btn-success" value="Guardar datos">
                </div>

            </form>
        </div>
    </div>
</div>