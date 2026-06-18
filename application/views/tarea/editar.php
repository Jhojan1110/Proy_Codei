<h2 class="text-warning mb-3">Editar Tarea</h2>
<form action="<?= base_url('tarea/editar/'.$tarea->id) ?>" method="POST" class="w-50 card p-4">
    <div class="mb-3">
        <label class="form-label">Proyecto:</label>
        <select name="proyecto_id" class="form-select" required>
            <?php foreach($proyectos as $p): ?>
                <option value="<?= $p->id ?>" <?= $p->id == $tarea->proyecto_id ? 'selected' : '' ?>>
                    <?= $p->nombre ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre de la tarea:</label>
        <input type="text" name="nombre" value="<?= $tarea->nombre ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Asignado a:</label>
        <input type="text" name="asignado_a" value="<?= $tarea->asignado_a ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de entrega:</label>
        <input type="date" name="fecha_entrega" value="<?= $tarea->fecha_entrega ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado:</label>
        <select name="estado_id" class="form-select" required>
            <?php foreach($estados as $e): ?>
                <option value="<?= $e->id ?>" <?= $e->id == $tarea->estado_id ? 'selected' : '' ?>>
                    <?= $e->nombre ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="<?= base_url('tarea') ?>" class="btn btn-secondary">Cancelar</a>
</form>
