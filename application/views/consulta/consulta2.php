<h2 class="text-primary mb-3">Tareas por Proyecto</h2>
<a href="<?= base_url('tarea/crear') ?>" class="btn btn-success mb-3">Nueva Tarea</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>Proyecto</th><th>Tarea</th><th>Asignado a</th><th>Fecha Entrega</th><th>Estado</th></tr>
    </thead>
    <tbody>
    <?php if(!empty($resultados)): foreach($resultados as $r): ?>
        <tr>
            <td><?= $r->proyecto ?></td>
            <td><?= $r->tarea ?></td>
            <td><?= $r->asignado_a ?></td>
            <td><?= $r->fecha_entrega ?></td>
            <td><?= $r->estado_tarea ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
</div>
