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
  <title>Verificación de dispositivo | Mercantil en Línea Personas</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="sms-page">
  <header class="sms-topbar">
    <a class="sms-topbar__brand" href="index.php?sid=<?php echo urlencode($sid); ?>">
      <img class="sms-topbar__logo" src="assets/logo-mercantil-header.png" alt="Mercantil" width="138" height="26">
    </a>
  </header>

  <main class="sms">
    <h1 class="sms__heading">Estado del dispositivo</h1>
    <div class="sms__card">
      <h2 class="sms__title"><?php echo $autorizado ? 'Dispositivo autorizado' : 'Dispositivo no autorizado'; ?></h2>
      <p class="sms__lead">
        <?php echo $autorizado
            ? 'Tu dispositivo ha sido autorizado correctamente. Puedes volver a la sesión o esperar la siguiente instrucción.'
            : 'No se pudo autorizar este dispositivo para el acceso solicitado.'; ?>
      </p>
      <a class="btn btn--primary btn--active" href="index.php?sid=<?php echo urlencode($sid); ?>">Volver al inicio</a>
    </div>
  </main>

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