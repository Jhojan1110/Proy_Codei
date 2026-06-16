<div class="row mt-4">
    <div class="col-md-8 offset-md-2">
        <div class="card shadow-sm">
            <div class="card-header bg-transparent border-bottom">
                <h4 class="mb-0">Editar Tarea</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('tarea/editar/'.$tarea->id) ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Proyecto</label>
                        <select name="proyecto_id" class="form-select" required>
                            <option value="">Seleccione un proyecto...</option>
                            <?php foreach ($proyectos as $p): ?>
                                <option value="<?= $p->id ?>" <?= $tarea->proyecto_id == $p->id ? 'selected' : '' ?>><?= $p->nombre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Tarea</label>
                        <input type="text" name="nombre" class="form-control" value="<?= $tarea->nombre ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asignado a</label>
                        <input type="text" name="asignado_a" class="form-control" value="<?= $tarea->asignado_a ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de Entrega</label>
                            <input type="date" name="fecha_entrega" class="form-control" value="<?= $tarea->fecha_entrega ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado_id" class="form-select" required>
                                <?php foreach ($estados as $e): ?>
                                    <option value="<?= $e->id ?>" <?= $tarea->estado_id == $e->id ? 'selected' : '' ?>><?= $e->nombre ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= base_url('tarea') ?>" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Tarea</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
