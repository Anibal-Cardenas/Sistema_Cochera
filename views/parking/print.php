<?php
// This file returns the HTML string to render for the ticket
ob_start();
?>
<html>
  <head>
    <meta charset="utf-8">
    <style>
      body { font-family: Arial, sans-serif; font-size:12px; }
      .ticket { width: 170px; }
      .center { text-align:center; }
      .small { font-size:10px; }
      .bold { font-weight:700; }
    </style>
  </head>
  <body>
    <div class="ticket">
      <div class="center bold">COCHERA - TICKET DE INGRESO</div>
      <hr>
      <div><strong>ID:</strong> <?php echo $ingreso['id']; ?></div>
      <div><strong>Placa:</strong> <?php echo htmlspecialchars($ingreso['placa']); ?></div>
      <div><strong>Tipo:</strong> <?php echo $ingreso['tipo']; ?></div>
      <div><strong>Modalidad:</strong> <?php echo $ingreso['modalidad']; ?></div>
      <div><strong>Ingreso:</strong> <?php echo $ingreso['ingreso_at']; ?></div>
      <hr>
      <div class="center small">Guarde este ticket para el retiro del vehículo</div>
    </div>
  </body>
</html>
<?php
$html = ob_get_clean();
return $html;
