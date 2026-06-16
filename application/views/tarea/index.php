<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Tareas</h2>
    <a href="<?= base_url('tarea/crear') ?>" class="btn btn-primary">Nueva Tarea</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="border-top-0 border-start-0 px-4 py-3">ID</th>
                        <th class="border-top-0 px-4 py-3">Tarea</th>
                        <th class="border-top-0 px-4 py-3">Proyecto</th>
                        <th class="border-top-0 px-4 py-3">Asignado a</th>
                        <th class="border-top-0 px-4 py-3">Entrega</th>
                        <th class="border-top-0 px-4 py-3">Estado</th>
                        <th class="border-top-0 border-end-0 px-4 py-3 text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($tareas)): foreach($tareas as $t): ?>
                        <tr>
                            <td class="px-4 py-3 border-start-0"><?= $t->id ?></td>
                            <td class="px-4 py-3 fw-medium"><?= $t->nombre ?></td>
                            <td class="px-4 py-3"><?= $t->proyecto_nombre ?: '<span class="text-muted">Sin proyecto</span>' ?></td>
                            <td class="px-4 py-3"><?= $t->asignado_a ?></td>
                            <td class="px-4 py-3"><?= $t->fecha_entrega ?></td>
                            <td class="px-4 py-3">
                                <?php
                                    $badge = 'bg-secondary';
                                    if($t->estado_nombre == 'Planificado') $badge = 'bg-info text-dark';
                                    if($t->estado_nombre == 'En Desarrollo') $badge = 'bg-primary';
                                    if($t->estado_nombre == 'Concluido') $badge = 'bg-success';
                                ?>
                                <span class="badge <?= $badge ?>"><?= $t->estado_nombre ?></span>
                            </td>
                            <td class="px-4 py-3 border-end-0 text-end">
                                <a href="<?= base_url('tarea/editar/'.$t->id) ?>" class="btn btn-sm btn-outline-secondary me-1">Editar</a>
                                <a href="<?= base_url('tarea/eliminar/'.$t->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro de eliminar esta tarea?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted border-start-0 border-end-0">No hay tareas registradas aún.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
