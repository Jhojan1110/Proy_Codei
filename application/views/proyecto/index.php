<h2 class="text-primary mb-3">Lista de Proyectos</h2>
<a href="<?= base_url('proyecto/crear') ?>" class="btn btn-success mb-3">Nuevo Proyecto</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>ID</th><th>Proyecto</th><th>Descripción</th><th>Cliente</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php if(!empty($proyectos)): foreach($proyectos as $p): ?>
        <tr>
            <td><?= $p->id ?></td>
            <td><?= $p->nombre ?></td>
            <td><?= $p->descripcion ?></td>
            <td><?= $p->cliente_nombre ?: 'Sin cliente' ?></td>
            <td><?= $p->estado_nombre ?></td>
            <td>
                <a href="<?= base_url('proyecto/editar/'.$p->id) ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="<?= base_url('proyecto/eliminar/'.$p->id) ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
</div>
