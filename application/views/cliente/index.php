<h2 class="text-primary mb-3">Lista de Clientes</h2>
<a href="<?= base_url('cliente/crear') ?>" class="btn btn-success mb-3">Nuevo Cliente</a>
<div class="card p-3">
<table class="table table-bordered table-hover">
    <thead>
        <tr><th>ID</th><th>Nombre</th><th>Contacto</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php if(!empty($clientes)): foreach($clientes as $c): ?>
        <tr>
            <td><?= $c->id ?></td>
            <td><?= $c->nombre ?></td>
            <td><?= $c->contacto ?></td>
            <td>
                <a href="<?= base_url('cliente/editar/'.$c->id) ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="<?= base_url('cliente/eliminar/'.$c->id) ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Eliminar cliente?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
</div>
