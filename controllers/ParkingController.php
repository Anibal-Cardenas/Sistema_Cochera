<?php
require_once __DIR__ . '/../models/Tarifa.php';
require_once __DIR__ . '/../models/IngresoVehiculo.php';
require_once __DIR__ . '/../includes/dompdf_config.php';

class ParkingController {

    // Redirigir index a ingresos por defecto
    public function index() {
        header('Location: index.php?controller=Parking&action=ingreso');
        exit();
    }

    // NUEVA: Vista de INGRESOS - Formulario directo
    public function ingreso() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = $_POST['tipo'];
            $modalidad = $_POST['modalidad'] ?? 'hora';
            $tarifa = Tarifa::findByTypeModalidad($tipo, $modalidad);
            $tarifa_id = $tarifa['id'] ?? null;

            $data = [
                'placa' => strtoupper($_POST['placa']),
                'tipo' => $tipo,
                'modalidad' => $modalidad,
                'tarifa_id' => $tarifa_id,
                'ingreso_at' => date('Y-m-d H:i:s'),
                'user_id' => $_SESSION['user_id'] ?? null
            ];
            $id = IngresoVehiculo::create($data);

            // Guardar datos en sesión para mostrar en vista
            $_SESSION['ultimo_registro'] = [
                'id' => $id,
                'placa' => $data['placa']
            ];
            
            // Redirigir a vista de descarga
            header('Location: index.php?controller=Parking&action=descargarTicket');
            exit();
        }

        $tarifas = Tarifa::all();
        require 'views/parking/ingreso.php';
    }

    // Nueva acción para descargar ticket
    public function descargarTicket() {
        if (!isset($_SESSION['ultimo_registro'])) {
            header('Location: index.php?controller=Parking&action=ingreso');
            exit();
        }
        
        $registro = $_SESSION['ultimo_registro'];
        require 'views/parking/descargar_ticket.php';
    }
    
    // Limpiar sesión y volver a ingreso
    public function nuevoIngreso() {
        unset($_SESSION['ultimo_registro']);
        header('Location: index.php?controller=Parking&action=ingreso&msg=ready');
        exit();
    }

    // NUEVA: Vista de SALIDAS - Lista de activos + buscador
    public function salidas() {
        $buscar = $_GET['buscar'] ?? '';
        
        if ($buscar) {
            // Buscar por placa (incluyendo vehículos que ya salieron)
            $resultado = IngresoVehiculo::findByPlaca($buscar);
            $activos = [];
        } else {
            // Mostrar solo vehículos activos (sin salida)
            $activos = IngresoVehiculo::activos();
            $resultado = null;
        }

        require 'views/parking/salidas.php';
    }

    // Mostrar confirmación de salida con cálculo previo
    public function confirmarSalida($id = null) {
        if (!$id && isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        
        $ingreso = IngresoVehiculo::find($id);
        if (!$ingreso) {
            die('Ingreso no encontrado');
        }

        if ($ingreso['salida_at']) {
            die('Este vehículo ya registró su salida');
        }

        // Calcular total de forma anticipada
        $salida_at = date('Y-m-d H:i:s');
        $total = $this->calculateTotal($ingreso, $salida_at);
        
        // Calcular tiempo transcurrido
        $fecha_ingreso = new DateTime($ingreso['ingreso_at']);
        $fecha_salida = new DateTime($salida_at);
        $diff = $fecha_ingreso->diff($fecha_salida);

        require 'views/parking/confirmar_salida.php';
    }

    // Procesar salida
    public function registrarSalida() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $ingreso = IngresoVehiculo::find($id);
            if (!$ingreso) {
                die('Ingreso no encontrado');
            }

            if ($ingreso['salida_at']) {
                die('Este vehículo ya registró su salida');
            }

            $salida_at = date('Y-m-d H:i:s');
            $total = $this->calculateTotal($ingreso, $salida_at);

            IngresoVehiculo::exitAndCalculate($id, $salida_at, $total);

            header('Location: index.php?controller=Parking&action=salidas&msg=success');
            exit();
        }
    }

    // NUEVA: Vista de REPORTES del día
    public function reportes() {
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        
        // Obtener estadísticas del día
        $stats = IngresoVehiculo::estadisticasDia($fecha);
        $registros = IngresoVehiculo::registrosDia($fecha);

        require 'views/parking/reportes.php';
    }

    public function tarifas() {
        $tarifas = Tarifa::all();
        require 'views/parking/tarifas.php';
    }

    public function tarifaSave() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Tarifa::save($_POST);
        }
        header('Location: index.php?controller=Parking&action=tarifas');
        exit();
    }

    public function printTicket($id = null) {
        if (!$id && isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        
        $ingreso = IngresoVehiculo::find($id);
        if (!$ingreso) {
            die('Ingreso no encontrado');
        }

        $html = require __DIR__ . '/../views/parking/print.php';

        $dompdf = getDompdfInstanceForTicket();
        $dompdf->loadHtml($html);
        $dompdf->render();

        $filename = 'ticket_' . $ingreso['placa'] . '_' . date('YmdHis') . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($dompdf->output()));
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $dompdf->output();
        exit();
    }

    private function calculateTotal($ingreso, $salida_at) {
        $modalidad = $ingreso['modalidad'] ?? 'hora';
        $precio = $ingreso['tarifa_precio'] ?? 0;

        $fecha_ingreso = new DateTime($ingreso['ingreso_at']);
        $fecha_salida = new DateTime($salida_at);
        $diff = $fecha_ingreso->diff($fecha_salida);

        if ($modalidad === 'hora') {
            $hours = ceil(($fecha_salida->getTimestamp() - $fecha_ingreso->getTimestamp()) / 3600);
            return round($hours * $precio, 2);
        } elseif ($modalidad === 'dia') {
            $days = max(1, (int)$diff->format('%a'));
            return round($days * $precio, 2);
        } elseif ($modalidad === 'mes') {
            // Simplificación: calcular meses por diferencia en días / 30
            $days = (int)$diff->format('%a');
            $months = max(1, ceil($days / 30));
            return round($months * $precio, 2);
        }
        return 0;
    }
}
