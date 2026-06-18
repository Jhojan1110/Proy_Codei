<h2 class="text-success mb-3">Nueva Tarea</h2>
<form action="<?= base_url('tarea/crear') ?>" method="POST" class="w-50 card p-4">
    <div class="mb-3">
        <label class="form-label">Proyecto:</label>
        <select name="proyecto_id" class="form-select" required>
            <?php foreach($proyectos as $p): ?>
                <option value="<?= $p->id ?>"><?= $p->nombre ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre de la tarea:</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Asignado a:</label>
        <input type="text" name="asignado_a" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha de entrega:</label>
        <input type="date" name="fecha_entrega" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado:</label>
        <select name="estado_id" class="form-select" required>
            <?php foreach($estados as $e): ?>
                <option value="<?= $e->id ?>"><?= $e->nombre ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
