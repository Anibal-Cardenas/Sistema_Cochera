<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ready'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <strong>¡Listo para nuevo registro!</strong> 
            Ingresa los datos del siguiente vehículo.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-box-arrow-in-down"></i> Registrar Ingreso de Vehículo</h4>
                </div>
                <div class="card-body">
                    <form method="post" action="index.php?controller=Parking&action=ingreso" id="formIngreso">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Placa del Vehículo *</label>
                                <input 
                                    type="text" 
                                    name="placa" 
                                    class="form-control form-control-lg text-uppercase" 
                                    placeholder="Ej: ABC-123" 
                                    required 
                                    autofocus
                                    pattern="[A-Za-z0-9\-]{3,10}"
                                    title="Ingrese una placa válida (3-10 caracteres)"
                                >
                                <small class="text-muted">Ingrese la placa del vehículo</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tipo de Vehículo *</label>
                                <select name="tipo" class="form-select" required>
                                    <option value="auto" selected>🚗 Auto</option>
                                    <option value="moto">🏍️ Moto</option>
                                    <option value="camion">🚛 Camión</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Modalidad de Pago *</label>
                                <select name="modalidad" class="form-select" required>
                                    <option value="hora" selected>⏱️ Por Hora (Por defecto)</option>
                                    <option value="dia">📅 Por Día</option>
                                    <option value="mes">📆 Por Mes</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Nota:</strong> Al registrar el ingreso se descargará automáticamente un ticket PDF. Entregue este ticket al cliente.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Registrar Ingreso y Generar Ticket
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tarifas de referencia -->
            <div class="card mt-3">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">📋 Tarifas de Referencia</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tipo</th>
                                    <th>Por Hora</th>
                                    <th>Por Día</th>
                                    <th>Por Mes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $tarifasByTipo = [];
                                foreach ($tarifas as $t) {
                                    $tarifasByTipo[$t['tipo']][$t['modalidad']] = $t['precio'];
                                }
                                
                                foreach (['auto' => '🚗 Auto', 'moto' => '🏍️ Moto', 'camion' => '🚛 Camión'] as $tipo => $label):
                                ?>
                                <tr>
                                    <td><?php echo $label; ?></td>
                                    <td>S/ <?php echo number_format($tarifasByTipo[$tipo]['hora'] ?? 0, 2); ?></td>
                                    <td>S/ <?php echo number_format($tarifasByTipo[$tipo]['dia'] ?? 0, 2); ?></td>
                                    <td>S/ <?php echo number_format($tarifasByTipo[$tipo]['mes'] ?? 0, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Convertir placa a mayúsculas automáticamente
document.querySelector('input[name="placa"]').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
});

// Auto-ocultar alerta de listo
if (window.location.search.includes('msg=ready')) {
    setTimeout(function() {
        const alert = document.querySelector('.alert-info');
        if (alert) {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }
        const url = new URL(window.location);
        url.searchParams.delete('msg');
        window.history.replaceState({}, '', url);
    }, 3000);
}
</script>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
