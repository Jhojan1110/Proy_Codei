<h2 class="text-primary mb-3">Lista de Tareas</h2>
<a href="<?= base_url('tarea/crear') ?>" class="btn btn-success mb-3">Nueva Tarea</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>ID</th><th>Proyecto</th><th>Tarea</th><th>Asignado a</th><th>Fecha Entrega</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php if(!empty($tareas)): foreach($tareas as $t): ?>
        <tr>
            <td><?= $t->id ?></td>
            <td><?= $t->proyecto_nombre ?: 'Sin proyecto' ?></td>
            <td><?= $t->nombre ?></td>
            <td><?= $t->asignado_a ?></td>
            <td><?= $t->fecha_entrega ?></td>
            <td><?= $t->estado_nombre ?></td>
            <td>
                <a href="<?= base_url('tarea/editar/'.$t->id) ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="<?= base_url('tarea/eliminar/'.$t->id) ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar tarea?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
</div>
