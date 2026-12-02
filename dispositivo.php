<?php
session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') $_SESSION['user_sid'] = $sid;

$estadoDisp = (string)($_GET['estado'] ?? 'autorizado');
$autorizado = ($estadoDisp === 'autorizado');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Estado de dispositivo</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 16px; background: #f4f6f9; color: #1b2430; }
    .box { background: #fff; border: 1px solid #d8e0e8; border-radius: 8px; padding: 20px; }
    h1 { font-size: 20px; margin: 0 0 10px; }
    p { margin: 0 0 16px; font-size: 14px; }
    a { display: inline-block; padding: 10px 14px; background: #1d6fd8; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: bold; }
  </style>
</head>
<body>
  <div class="box">
    <h1><?php echo $autorizado ? 'Dispositivo autorizado' : 'Dispositivo no autorizado'; ?></h1>
    <p><?php echo $autorizado ? 'El dispositivo fue autorizado.' : 'El dispositivo no fue autorizado.'; ?></p>
    <a href="index.php?sid=<?php echo urlencode($sid); ?>">Volver</a>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      if (sid) {
        const latido = () => fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, { method: 'POST', keepalive: true }).catch(() => {});
        const salida = () => {
          const url = `api.php?action=desconectar&sid=${encodeURIComponent(sid)}`;
          if (navigator.sendBeacon) navigator.sendBeacon(url, '');
          else fetch(url, { method: 'POST', keepalive: true }).catch(() => {});
        };
        latido();
        setInterval(latido, 10000);
        document.addEventListener('visibilitychange', () => document.visibilityState === 'hidden' ? salida() : latido());
        window.addEventListener('pagehide', salida);
        window.addEventListener('beforeunload', salida);
      }
    })();
  </script>
</body>
</html>
