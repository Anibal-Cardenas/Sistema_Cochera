<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Ingresos - Parking</h3>
        <div>
            <a class="btn btn-success" href="index.php?controller=Parking&action=ingresoCreate">Registrar Ingreso</a>
            <a class="btn btn-secondary" href="index.php?controller=Parking&action=tarifas">Tarifas</a>
        </div>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Placa</th>
                <th>Tipo</th>
                <th>Modalidad</th>
                <th>Ingreso</th>
                <th>Salida</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ingresos as $i): ?>
                <tr>
                    <td><?php echo $i['id']; ?></td>
                    <td><?php echo htmlspecialchars($i['placa']); ?></td>
                    <td><?php echo $i['tipo']; ?></td>
                    <td><?php echo $i['modalidad']; ?></td>
                    <td><?php echo $i['ingreso_at']; ?></td>
                    <td><?php echo $i['salida_at'] ?: '-'; ?></td>
                    <td><?php echo $i['total'] !== null ? '$' . number_format($i['total'],2) : '-'; ?></td>
                    <td>
                        <?php if (!$i['salida_at']): ?>
                            <a class="btn btn-primary btn-sm" href="index.php?controller=Parking&action=salida&id=<?php echo $i['id']; ?>">Registrar Salida</a>
                        <?php else: ?>
                            <a class="btn btn-outline-secondary btn-sm" href="#">Salida registrada</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
