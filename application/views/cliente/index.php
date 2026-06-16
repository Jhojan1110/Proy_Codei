<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Clientes</h2>
    <a href="<?= base_url('cliente/crear') ?>" class="btn btn-primary">Nuevo Cliente</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="border-top-0 border-start-0 px-4 py-3">ID</th>
                        <th class="border-top-0 px-4 py-3">Nombre</th>
                        <th class="border-top-0 px-4 py-3">Contacto</th>
                        <th class="border-top-0 border-end-0 px-4 py-3 text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($clientes)): foreach($clientes as $c): ?>
                        <tr>
                            <td class="px-4 py-3 border-start-0"><?= $c->id ?></td>
                            <td class="px-4 py-3 fw-medium"><?= $c->nombre ?></td>
                            <td class="px-4 py-3"><?= $c->contacto ?></td>
                            <td class="px-4 py-3 border-end-0 text-end">
                                <a href="<?= base_url('cliente/editar/'.$c->id) ?>" class="btn btn-sm btn-outline-secondary me-1">Editar</a>
                                <a href="<?= base_url('cliente/eliminar/'.$c->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro de eliminar este cliente? Sus proyectos quedarán sin cliente asignado.');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted border-start-0 border-end-0">No hay clientes registrados aún.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
