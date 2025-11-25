<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-box-arrow-up"></i> Registrar Salida de Vehículos</h3>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> Salida registrada exitosamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Buscador por placa -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-search"></i> Buscar Vehículo por Placa</h5>
        </div>
        <div class="card-body">
            <form method="get" action="index.php" class="row g-3">
                <input type="hidden" name="controller" value="Parking">
                <input type="hidden" name="action" value="salidas">
                <div class="col-md-8 col-12">
                    <input 
                        type="text" 
                        name="buscar" 
                        class="form-control form-control-lg text-uppercase" 
                        placeholder="Ej: ABC-123" 
                        value="<?php echo htmlspecialchars($buscar); ?>"
                        autofocus
                    >
                </div>
                <div class="col-md-4 col-12">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($buscar && $resultado): ?>
        <!-- Resultado de búsqueda -->
        <div class="card mb-4 shadow">
            <div class="card-header <?php echo $resultado['salida_at'] ? 'bg-secondary' : 'bg-warning'; ?> text-white">
                <h5 class="mb-0">
                    <i class="bi bi-car-front"></i> 
                    Vehículo: <?php echo htmlspecialchars($resultado['placa']); ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 col-12">
                        <p class="mb-2"><strong>ID:</strong> #<?php echo $resultado['id']; ?></p>
                        <p class="mb-2"><strong>Placa:</strong> <?php echo htmlspecialchars($resultado['placa']); ?></p>
                        <p class="mb-2"><strong>Tipo:</strong> 
                            <?php 
                            $iconos = ['auto' => '🚗', 'moto' => '🏍️', 'camion' => '🚛'];
                            echo $iconos[$resultado['tipo']] ?? '';
                            echo ' ' . ucfirst($resultado['tipo']); 
                            ?>
                        </p>
                        <p class="mb-2"><strong>Modalidad:</strong> <?php echo ucfirst($resultado['modalidad']); ?></p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p><strong>Ingreso:</strong> <?php echo $resultado['ingreso_at']; ?></p>
                        <?php if ($resultado['salida_at']): ?>
                            <p><strong>Salida:</strong> <?php echo $resultado['salida_at']; ?></p>
                            <p><strong>Total Pagado:</strong> <span class="badge bg-success fs-5">S/ <?php echo number_format($resultado['total'], 2); ?></span></p>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Este vehículo ya registró su salida.
                            </div>
                        <?php else: ?>
                            <p><strong>Estado:</strong> <span class="badge bg-success">En cochera</span></p>
                            <?php
                            $fecha_ingreso = new DateTime($resultado['ingreso_at']);
                            $fecha_actual = new DateTime();
                            $diff = $fecha_ingreso->diff($fecha_actual);
                            ?>
                            <p><strong>Tiempo transcurrido:</strong> 
                                <?php 
                                if ($diff->days > 0) echo $diff->days . ' días, ';
                                echo $diff->h . ' horas, ' . $diff->i . ' minutos';
                                ?>
                            </p>
                            
                            <form method="post" action="index.php?controller=Parking&action=registrarSalida" onsubmit="return confirm('¿Confirmar salida del vehículo <?php echo htmlspecialchars($resultado['placa']); ?>?');">
                                <input type="hidden" name="id" value="<?php echo $resultado['id']; ?>">
                                <a href="index.php?controller=Parking&action=confirmarSalida&id=<?php echo $resultado['id']; ?>" class="btn btn-danger btn-lg w-100">
                                    <i class="bi bi-box-arrow-up"></i> Registrar Salida y Ver Monto
                                </a>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif ($buscar && !$resultado): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> No se encontró ningún vehículo con la placa <strong><?php echo htmlspecialchars($buscar); ?></strong>
        </div>
    <?php endif; ?>

    <!-- Lista de vehículos activos -->
    <?php if (!$buscar): ?>
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-car-front-fill"></i> 
                    Vehículos en Cochera (<?php echo count($activos); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (count($activos) === 0): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No hay vehículos en la cochera actualmente.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Placa</th>
                                    <th>Tipo</th>
                                    <th>Modalidad</th>
                                    <th>Ingreso</th>
                                    <th>Tiempo</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activos as $v): ?>
                                    <tr>
                                        <td>#<?php echo $v['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($v['placa']); ?></strong></td>
                                        <td>
                                            <?php 
                                            $iconos = ['auto' => '🚗', 'moto' => '🏍️', 'camion' => '🚛'];
                                            echo $iconos[$v['tipo']] ?? '';
                                            echo ' ' . ucfirst($v['tipo']); 
                                            ?>
                                        </td>
                                        <td><?php echo ucfirst($v['modalidad']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($v['ingreso_at'])); ?></td>
                                        <td>
                                            <?php
                                            $minutos = $v['minutos_transcurridos'];
                                            $horas = floor($minutos / 60);
                                            $mins = $minutos % 60;
                                            if ($horas > 24) {
                                                $dias = floor($horas / 24);
                                                $horas = $horas % 24;
                                                echo "{$dias}d {$horas}h {$mins}m";
                                            } else {
                                                echo "{$horas}h {$mins}m";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="index.php?controller=Parking&action=confirmarSalida&id=<?php echo $v['id']; ?>" class="btn btn-danger btn-sm">
                                                <i class="bi bi-box-arrow-up"></i> Salida
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Convertir búsqueda a mayúsculas
document.querySelector('input[name="buscar"]').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
});
</script>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
