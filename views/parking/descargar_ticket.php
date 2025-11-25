<?php require_once __DIR__ . '/../../views/header.php'; ?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12 px-3">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0 fs-5">
                        <i class="bi bi-check-circle-fill"></i> ¡Registro Exitoso!
                    </h4>
                </div>
                <div class="card-body text-center py-4 py-md-5">
                    <div class="mb-3 mb-md-4">
                        <i class="bi bi-car-front-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    
                    <h2 class="mb-3 fs-4 fs-md-3">Vehículo Registrado</h2>
                    <p class="lead mb-3 mb-md-4">
                        <strong>Placa:</strong> 
                        <span class="badge bg-primary fs-4 fs-md-3"><?php echo htmlspecialchars($registro['placa']); ?></span>
                    </p>

                    <div class="alert alert-success mb-3 mb-md-4">
                        <i class="bi bi-check-circle-fill"></i>
                        <strong>El ticket PDF se está descargando automáticamente.</strong><br>
                        Si no inicia la descarga, haz clic en el botón de abajo.
                    </div>

                    <!-- Descarga automática del PDF -->
                    <iframe 
                        id="pdfFrame" 
                        src="index.php?controller=Parking&action=printTicket&id=<?php echo $registro['id']; ?>" 
                        style="display:none;"
                        onload="pdfLoaded()">
                    </iframe>

                    <div class="d-grid gap-3 mt-4">
                        <a 
                            href="index.php?controller=Parking&action=printTicket&id=<?php echo $registro['id']; ?>" 
                            class="btn btn-primary btn-lg"
                            target="_blank"
                            id="btnDescargar"
                        >
                            <i class="bi bi-download"></i> Descargar Ticket PDF
                        </a>

                        <button 
                            class="btn btn-success btn-lg" 
                            id="btnNuevo"
                            disabled
                        >
                            <i class="bi bi-plus-circle"></i> Registrar Nuevo Vehículo
                            <span class="spinner-border spinner-border-sm ms-2" role="status" id="spinner">
                                <span class="visually-hidden">Esperando...</span>
                            </span>
                        </button>
                    </div>

                    <p class="text-muted mt-3 small">
                        <i class="bi bi-clock"></i> El botón de nuevo registro se habilitará automáticamente en <span id="countdown">3</span> segundos
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let countdown = 3;
const btnNuevo = document.getElementById('btnNuevo');
const countdownSpan = document.getElementById('countdown');
const spinner = document.getElementById('spinner');

// Contador regresivo
const interval = setInterval(() => {
    countdown--;
    countdownSpan.textContent = countdown;
    
    if (countdown <= 0) {
        clearInterval(interval);
        btnNuevo.disabled = false;
        btnNuevo.classList.add('pulse-animation');
        spinner.style.display = 'none';
        btnNuevo.innerHTML = '<i class="bi bi-plus-circle"></i> Registrar Nuevo Vehículo';
    }
}, 1000);

// Al hacer clic en el botón de nuevo
btnNuevo.addEventListener('click', function() {
    window.location.href = 'index.php?controller=Parking&action=nuevoIngreso';
});

// Detectar si el usuario hizo clic en descargar
document.getElementById('btnDescargar').addEventListener('click', function() {
    // Reducir el tiempo de espera si ya descargó
    if (countdown > 1) {
        countdown = 1;
        countdownSpan.textContent = countdown;
    }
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
</style>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>
