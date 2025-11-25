<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <div class="mb-3">
        <h3 class="mb-3"><i class="bi bi-graph-up"></i> Reportes Diarios</h3>
        <form method="get" action="index.php" class="row g-2">
            <input type="hidden" name="controller" value="Parking">
            <input type="hidden" name="action" value="reportes">
            <div class="col-sm-8 col-12">
                <input type="date" name="fecha" class="form-control" value="<?php echo htmlspecialchars($fecha); ?>" max="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-sm-4 col-12">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> <span class="d-none d-sm-inline">Buscar</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Estadísticas del día -->
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-sm-6 col-6">
            <div class="card text-center shadow-sm border-primary h-100">
                <div class="card-body py-3">
                    <i class="bi bi-car-front-fill text-primary" style="font-size: 1.5rem;"></i>
                    <h2 class="mt-2 mb-0 fs-3"><?php echo $stats['total_parqueos'] ?? 0; ?></h2>
                    <p class="text-muted mb-0 small">Total Parqueos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-6">
            <div class="card text-center shadow-sm border-success h-100">
                <div class="card-body py-3">
                    <i class="bi bi-cash-coin text-success" style="font-size: 1.5rem;"></i>
                    <h2 class="mt-2 mb-0 fs-3">S/ <?php echo number_format($stats['ganancias_dia'] ?? 0, 2); ?></h2>
                    <p class="text-muted mb-0 small">Ganancias del Día</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-6">
            <div class="card text-center shadow-sm border-warning h-100">
                <div class="card-body py-3">
                    <i class="bi bi-pause-circle text-warning" style="font-size: 1.5rem;"></i>
                    <h2 class="mt-2 mb-0 fs-3"><?php echo $stats['vehiculos_activos'] ?? 0; ?></h2>
                    <p class="text-muted mb-0 small">En Cochera</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-6">
            <div class="card text-center shadow-sm border-info h-100">
                <div class="card-body py-3">
                    <i class="bi bi-check-circle text-info" style="font-size: 1.5rem;"></i>
                    <h2 class="mt-2 mb-0 fs-3"><?php echo $stats['vehiculos_salieron'] ?? 0; ?></h2>
                    <p class="text-muted mb-0 small">Salidas Registradas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Fecha del reporte -->
    <div class="alert alert-info">
        <i class="bi bi-calendar3"></i> 
        <strong>Reporte del:</strong> <?php echo date('d/m/Y', strtotime($fecha)); ?>
        <?php if ($fecha === date('Y-m-d')): ?>
            <span class="badge bg-primary">HOY</span>
        <?php endif; ?>
    </div>

    <!-- Lista detallada -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                <i class="bi bi-list-ul"></i> 
                Detalle de Registros (<?php echo count($registros); ?>)
            </h5>
        </div>
        <div class="card-body">
            <?php if (count($registros) === 0): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> No hay registros para esta fecha.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Placa</th>
                                <th>Tipo</th>
                                <th>Modalidad</th>
                                <th>Ingreso</th>
                                <th>Salida</th>
                                <th>Total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $r): ?>
                                <tr>
                                    <td>#<?php echo $r['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($r['placa']); ?></strong></td>
                                    <td>
                                        <?php 
                                        $iconos = ['auto' => '🚗', 'moto' => '🏍️', 'camion' => '🚛'];
                                        echo $iconos[$r['tipo']] ?? '';
                                        echo ' ' . ucfirst($r['tipo']); 
                                        ?>
                                    </td>
                                    <td><?php echo ucfirst($r['modalidad']); ?></td>
                                    <td><?php echo date('H:i', strtotime($r['ingreso_at'])); ?></td>
                                    <td>
                                        <?php 
                                        if ($r['salida_at']) {
                                            echo date('H:i', strtotime($r['salida_at']));
                                        } else {
                                            echo '<span class="text-muted">-</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($r['total'] !== null) {
                                            echo '<span class="text-success fw-bold">S/ ' . number_format($r['total'], 2) . '</span>';
                                        } else {
                                            echo '<span class="text-muted">Pendiente</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($r['salida_at']): ?>
                                            <span class="badge bg-success">Completado</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">En cochera</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="6" class="text-end"><strong>TOTAL GANANCIAS:</strong></td>
                                <td colspan="2">
                                    <strong class="text-success fs-5">
                                        S/ <?php echo number_format($stats['ganancias_dia'] ?? 0, 2); ?>
                                    </strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Botón para exportar (futuro) -->
                <div class="mt-3 text-end">
                    <button class="btn btn-outline-success" onclick="window.print()">
                        <i class="bi bi-printer"></i> Imprimir Reporte
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Resumen por tipo de vehículo -->
    <?php if (count($registros) > 0): ?>
        <div class="card mt-4 shadow-sm">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="bi bi-pie-chart"></i> Resumen por Tipo de Vehículo</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $resumen = ['auto' => 0, 'moto' => 0, 'camion' => 0];
                    foreach ($registros as $r) {
                        $resumen[$r['tipo']]++;
                    }
                    $labels = ['auto' => '🚗 Autos', 'moto' => '🏍️ Motos', 'camion' => '🚛 Camiones'];
                    foreach ($resumen as $tipo => $cantidad):
                    ?>
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded">
                                <h3 class="mb-0"><?php echo $cantidad; ?></h3>
                                <p class="text-muted mb-0"><?php echo $labels[$tipo]; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
@media print {
    .navbar, .btn, form, .alert-info { display: none !important; }
    .card { border: 1px solid #000 !important; box-shadow: none !important; }
}
</style>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
