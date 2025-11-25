<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <h3>Registrar Salida</h3>

    <?php if (!$ingreso): ?>
        <div class="alert alert-danger">Ingreso no encontrado</div>
    <?php else: ?>
        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Placa:</strong> <?php echo htmlspecialchars($ingreso['placa']); ?></p>
                <p><strong>Tipo:</strong> <?php echo $ingreso['tipo']; ?></p>
                <p><strong>Modalidad:</strong> <?php echo $ingreso['modalidad']; ?></p>
                <p><strong>Ingreso:</strong> <?php echo $ingreso['ingreso_at']; ?></p>
            </div>
        </div>

        <form method="post" action="index.php?controller=Parking&action=salida">
            <input type="hidden" name="id" value="<?php echo $ingreso['id']; ?>">
            <button class="btn btn-danger">Confirmar Salida y Calcular Pago</button>
            <a class="btn btn-link" href="index.php?controller=Parking&action=index">Volver</a>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
