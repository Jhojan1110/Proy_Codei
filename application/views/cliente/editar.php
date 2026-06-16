<div class="row mt-4">
    <div class="col-md-6 offset-md-3">
        <div class="card shadow-sm">
            <div class="card-header bg-transparent border-bottom">
                <h4 class="mb-0">Editar Cliente</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('cliente/editar/'.$cliente->id) ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Cliente</label>
                        <input type="text" name="nombre" class="form-control" value="<?= $cliente->nombre ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Información de Contacto</label>
                        <input type="text" name="contacto" class="form-control" value="<?= $cliente->contacto ?>" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('cliente') ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
