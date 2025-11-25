<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <h3>Registrar Ingreso</h3>

    <form method="post" action="index.php?controller=Parking&action=ingresoCreate">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Placa</label>
                <input name="placa" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="auto">Auto</option>
                    <option value="moto">Moto</option>
                    <option value="camion">Camión</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Modalidad</label>
                <select name="modalidad" class="form-select">
                    <option value="hora">Por hora</option>
                    <option value="dia">Por día</option>
                    <option value="mes">Por mes</option>
                </select>
            </div>
        </div>
        <button class="btn btn-primary">Registrar y Descargar Ticket</button>
        <a class="btn btn-link" href="index.php?controller=Parking&action=index">Volver</a>
    </form>
</div>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
