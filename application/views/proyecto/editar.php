<div class="row mt-4">
    <div class="col-md-8 offset-md-2">
        <div class="card shadow-sm">
            <div class="card-header bg-transparent border-bottom">
                <h4 class="mb-0">Editar Proyecto</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('proyecto/editar/'.$proyecto->id) ?>" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre del Proyecto</label>
                        <input type="text" name="nombre" class="form-control" value="<?= $proyecto->nombre ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"><?= $proyecto->descripcion ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cliente</label>
                            <select name="cliente_id" class="form-select">
                                <option value="">Sin cliente asignado...</option>
                                <?php foreach ($clientes as $c): ?>
                                    <option value="<?= $c->id ?>" <?= $proyecto->cliente_id == $c->id ? 'selected' : '' ?>><?= $c->nombre ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado_id" class="form-select" required>
                                <?php foreach ($estados as $e): ?>
                                    <option value="<?= $e->id ?>" <?= $proyecto->estado_id == $e->id ? 'selected' : '' ?>><?= $e->nombre ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= base_url('proyecto') ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Proyecto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
