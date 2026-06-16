<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Proyectos</h2>
    <a href="<?= base_url('proyecto/crear') ?>" class="btn btn-primary">Nuevo Proyecto</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="border-top-0 border-start-0 px-4 py-3">ID</th>
                        <th class="border-top-0 px-4 py-3">Proyecto</th>
                        <th class="border-top-0 px-4 py-3">Cliente</th>
                        <th class="border-top-0 px-4 py-3">Estado</th>
                        <th class="border-top-0 border-end-0 px-4 py-3 text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($proyectos)): foreach($proyectos as $p): ?>
                        <tr>
                            <td class="px-4 py-3 border-start-0"><?= $p->id ?></td>
                            <td class="px-4 py-3 fw-medium">
                                <?= $p->nombre ?>
                                <div class="small text-muted mb-2" title="<?= $p->descripcion ?>">
                                    <?= $p->descripcion ?>
                                </div>
                                <?php if(!empty($p->tareas)): ?>
                                <div class="mt-2">
                                    <strong class="small text-secondary">Tareas asociadas:</strong>
                                    <ul class="list-unstyled small mb-0 mt-1 ps-2 border-start border-2 border-primary">
                                        <?php foreach($p->tareas as $t): ?>
                                            <li class="mb-1">
                                                <span class="text-white"><?= $t->nombre ?></span> 
                                                <span class="text-muted">(<?= $t->asignado_a ?>)</span>
                                                - <i class="text-info"><?= $t->estado_nombre ?></i>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3"><?= $p->cliente_nombre ?: '<span class="text-muted">Sin cliente</span>' ?></td>
                            <td class="px-4 py-3">
                                <?php 
                                    $badge = 'bg-secondary';
                                    if(strtolower($p->estado_nombre) == 'planificado') $badge = 'bg-info text-dark';
                                    if(strtolower($p->estado_nombre) == 'en curso') $badge = 'bg-primary';
                                    if(strtolower($p->estado_nombre) == 'completado') $badge = 'bg-success';
                                    if(strtolower($p->estado_nombre) == 'cancelado') $badge = 'bg-danger';
                                ?>
                                <span class="badge <?= $badge ?>"><?= $p->estado_nombre ?></span>
                            </td>
                            <td class="px-4 py-3 border-end-0 text-end">
                                <a href="<?= base_url('proyecto/editar/'.$p->id) ?>" class="btn btn-sm btn-outline-secondary me-1">Editar</a>
                                <a href="<?= base_url('proyecto/eliminar/'.$p->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro de eliminar este proyecto y todas sus tareas?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted border-start-0 border-end-0">No hay proyectos registrados aún.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
