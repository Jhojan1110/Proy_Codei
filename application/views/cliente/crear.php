<h2 class="text-info mb-3">Nuevo Cliente</h2>
<form action="<?= base_url('cliente/crear') ?>" method="POST" class="w-50 card p-4">
    <div class="mb-3">
        <label class="form-label">Nombre:</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Contacto (email):</label>
        <input type="text" name="contacto" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
