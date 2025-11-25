<?php
// includes/dompdf_config.php

require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

error_log("dompdf_config.php loaded and getDompdfInstanceForTicket() called.");

function getDompdfInstanceForTicket() {
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    
    $dompdf = new Dompdf($options);

    // --- ESTA ES LA CORRECCIÓN ---
    
    // Ancho en puntos (80mm)
    $width_in_pt = 170.212;
    
    // Alto en puntos (simula un rollo, pon un número grande)
    // 2000 puntos son aprox. 70cm de alto.
    $height_in_pt = 2000; 

    // Define el papel personalizado [x, y, ancho, alto]
    $customPaper = [0, 0, $width_in_pt, $height_in_pt];
    
    // Ya no necesitas 'portrait', solo el array
    $dompdf->setPaper($customPaper); 
    
    // -----------------------------

    return $dompdf;
}