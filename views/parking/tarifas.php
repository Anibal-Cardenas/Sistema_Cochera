<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <h3 class="mb-4"><i class="bi bi-cash-coin"></i> Gestión de Tarifas</h3>

    <!-- Agrupar tarifas por tipo de vehículo -->
    <?php
    // Organizar tarifas por tipo
    $tarifasPorTipo = [];
    foreach ($tarifas as $t) {
        $tarifasPorTipo[$t['tipo']][$t['modalidad']] = $t;
    }
    
    $tiposConfig = [
        'auto' => ['label' => 'Automóviles', 'icon' => '🚗', 'color' => 'primary'],
        'moto' => ['label' => 'Motocicletas', 'icon' => '🏍️', 'color' => 'success'],
        'camion' => ['label' => 'Camiones', 'icon' => '🚛', 'color' => 'warning']
    ];
    ?>

    <?php foreach ($tiposConfig as $tipoKey => $config): ?>
        <?php if (isset($tarifasPorTipo[$tipoKey])): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-<?php echo $config['color']; ?> text-white">
                    <h5 class="mb-0">
                        <span style="font-size: 1.5rem;"><?php echo $config['icon']; ?></span>
                        <?php echo $config['label']; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php 
                        $modalidades = ['hora' => ['label' => 'Por Hora', 'icon' => 'clock'], 
                                       'dia' => ['label' => 'Por Día', 'icon' => 'calendar-day'], 
                                       'mes' => ['label' => 'Por Mes', 'icon' => 'calendar-month']];
                        
                        foreach ($modalidades as $modKey => $modInfo):
                            $tarifa = $tarifasPorTipo[$tipoKey][$modKey] ?? null;
                            if ($tarifa):
                        ?>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card h-100 border-<?php echo $config['color']; ?>">
                                    <div class="card-body">
                                        <h6 class="card-subtitle mb-3 text-muted">
                                            <i class="bi bi-<?php echo $modInfo['icon']; ?>"></i>
                                            <?php echo $modInfo['label']; ?>
                                        </h6>
                                        
                                        <form method="post" action="index.php?controller=Parking&action=tarifaSave" class="tarifa-form">
                                            <input type="hidden" name="id" value="<?php echo $tarifa['id']; ?>">
                                            <input type="hidden" name="tipo" value="<?php echo $tarifa['tipo']; ?>">
                                            <input type="hidden" name="modalidad" value="<?php echo $tarifa['modalidad']; ?>">
                                            
                                            <div class="input-group input-group-lg">
                                                <span class="input-group-text">S/</span>
                                                <input 
                                                    type="number" 
                                                    step="0.01" 
                                                    name="precio" 
                                                    class="form-control form-control-lg text-center fw-bold" 
                                                    value="<?php echo number_format($tarifa['precio'], 2, '.', ''); ?>" 
                                                    required
                                                    id="precio_<?php echo $tarifa['id']; ?>"
                                                >
                                            </div>
                                            
                                            <div class="d-grid gap-2 mt-3">
                                                <button type="submit" class="btn btn-<?php echo $config['color']; ?> btn-save" disabled>
                                                    <i class="bi bi-check-circle"></i> Guardar Cambios
                                                </button>
                                            </div>
                                        </form>
                                        
                                        <small class="text-muted d-block mt-2">
                                            <i class="bi bi-info-circle"></i> ID: <?php echo $tarifa['id']; ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="alert alert-info">
        <i class="bi bi-lightbulb"></i>
        <strong>Nota:</strong> Modifica el precio en cualquier tarifa y haz clic en "Guardar Cambios" para actualizar. 
        Los cambios se aplicarán inmediatamente a los nuevos ingresos.
    </div>
</div>

<script>
// Detectar cambios en los inputs de precio para habilitar botón de guardar
document.querySelectorAll('.tarifa-form input[name="precio"]').forEach(input => {
    const originalValue = input.value;
    const form = input.closest('form');
    const btnSave = form.querySelector('.btn-save');
    
    input.addEventListener('input', function() {
        if (this.value !== originalValue) {
            btnSave.disabled = false;
            btnSave.classList.add('pulse-animation');
        } else {
            btnSave.disabled = true;
            btnSave.classList.remove('pulse-animation');
        }
    });
    
    // Al enviar el formulario
    form.addEventListener('submit', function(e) {
        btnSave.innerHTML = '<i class="bi bi-hourglass-split"></i> Guardando...';
        btnSave.disabled = true;
    });
});
</script>

<style>
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse-animation {
    animation: pulse 1s infinite;
}

.card-body .input-group-text {
    font-size: 1.2rem;
    font-weight: bold;
}

.card-body input.form-control {
    font-size: 1.5rem;
}

.btn-save:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
