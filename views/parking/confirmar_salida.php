<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0 fs-5">
                        <i class="bi bi-box-arrow-up"></i> Confirmar Salida de Vehículo
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Información del vehículo -->
                    <div class="alert alert-warning mb-4">
                        <h5 class="alert-heading fs-6 mb-0">
                            <i class="bi bi-exclamation-triangle"></i> Revisa la información antes de confirmar
                        </h5>
                    </div>

                    <div class="row mb-4 g-3">
                        <div class="col-md-6 col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted mb-3">Datos del Vehículo</h6>
                                    <p class="mb-2">
                                        <strong>ID:</strong> 
                                        <span class="badge bg-secondary">#<?php echo $ingreso['id']; ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Placa:</strong> 
                                        <span class="fs-4 fw-bold text-primary"><?php echo htmlspecialchars($ingreso['placa']); ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Tipo:</strong>
                                        <?php 
                                        $iconos = ['auto' => '🚗', 'moto' => '🏍️', 'camion' => '🚛'];
                                        echo $iconos[$ingreso['tipo']] ?? '';
                                        echo ' ' . ucfirst($ingreso['tipo']); 
                                        ?>
                                    </p>
                                    <p class="mb-0">
                                        <strong>Modalidad:</strong> 
                                        <?php echo ucfirst($ingreso['modalidad']); ?>
                                        <small class="text-muted">(S/ <?php echo number_format($ingreso['tarifa_precio'], 2); ?> por <?php echo $ingreso['modalidad']; ?>)</small>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="text-muted mb-3">Tiempos</h6>
                                    <p class="mb-2">
                                        <strong><i class="bi bi-box-arrow-in-down text-success"></i> Ingreso:</strong><br>
                                        <span class="fs-6"><?php echo date('d/m/Y H:i:s', strtotime($ingreso['ingreso_at'])); ?></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong><i class="bi bi-box-arrow-up text-danger"></i> Salida:</strong><br>
                                        <span class="fs-6"><?php echo date('d/m/Y H:i:s', strtotime($salida_at)); ?></span>
                                    </p>
                                    <p class="mb-0">
                                        <strong><i class="bi bi-clock-history"></i> Tiempo Transcurrido:</strong><br>
                                        <span class="badge bg-info text-dark fs-6">
                                            <?php 
                                            if ($diff->days > 0) echo $diff->days . ' días, ';
                                            echo $diff->h . ' horas, ' . $diff->i . ' minutos';
                                            ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cálculo del monto -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-calculator"></i> Cálculo del Monto</h5>
                        </div>
                        <div class="card-body text-center">
                            <p class="text-muted mb-2">Total a Cobrar:</p>
                            <h1 class="display-3 display-sm-1 text-success fw-bold mb-0">
                                S/ <?php echo number_format($total, 2); ?>
                            </h1>
                            
                            <hr class="my-4">
                            
                            <div class="text-start">
                                <small class="text-muted">
                                    <strong>Detalle del cálculo:</strong><br>
                                    <?php if ($ingreso['modalidad'] === 'hora'): ?>
                                        <i class="bi bi-info-circle"></i> Por hora: Se cobra por cada hora o fracción.<br>
                                        Tiempo: <?php 
                                        $horas = ceil(($fecha_salida->getTimestamp() - $fecha_ingreso->getTimestamp()) / 3600);
                                        echo $horas . ' hora(s)';
                                        ?> × S/ <?php echo number_format($ingreso['tarifa_precio'], 2); ?> = S/ <?php echo number_format($total, 2); ?>
                                    <?php elseif ($ingreso['modalidad'] === 'dia'): ?>
                                        <i class="bi bi-info-circle"></i> Por día: Se cobra por cada día completo.<br>
                                        Tiempo: <?php 
                                        $dias = max(1, (int)$diff->format('%a'));
                                        echo $dias . ' día(s)';
                                        ?> × S/ <?php echo number_format($ingreso['tarifa_precio'], 2); ?> = S/ <?php echo number_format($total, 2); ?>
                                    <?php elseif ($ingreso['modalidad'] === 'mes'): ?>
                                        <i class="bi bi-info-circle"></i> Por mes: Se cobra por cada mes o fracción (30 días).<br>
                                        Tiempo: <?php 
                                        $dias = (int)$diff->format('%a');
                                        $meses = max(1, ceil($dias / 30));
                                        echo $meses . ' mes(es)';
                                        ?> × S/ <?php echo number_format($ingreso['tarifa_precio'], 2); ?> = S/ <?php echo number_format($total, 2); ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="index.php?controller=Parking&action=salidas" class="btn btn-secondary btn-lg w-100">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                        </div>
                        <div class="col-md-6">
                            <form method="post" action="index.php?controller=Parking&action=registrarSalida" id="formConfirmarSalida">
                                <input type="hidden" name="id" value="<?php echo $ingreso['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-lg w-100" id="btnConfirmar">
                                    <i class="bi bi-check-circle"></i> Confirmar Salida y Cobrar
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-lightbulb"></i>
                        <strong>Nota:</strong> Al confirmar, se registrará la salida del vehículo y se marcará como cobrado en el sistema.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Confirmación adicional al enviar
document.getElementById('formConfirmarSalida').addEventListener('submit', function(e) {
    const confirmacion = confirm('¿Confirmas que has cobrado S/ <?php echo number_format($total, 2); ?> al cliente?');
    if (confirmacion) {
        document.getElementById('btnConfirmar').innerHTML = '<i class="bi bi-hourglass-split"></i> Procesando...';
        document.getElementById('btnConfirmar').disabled = true;
    } else {
        e.preventDefault();
    }
});
</script>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
