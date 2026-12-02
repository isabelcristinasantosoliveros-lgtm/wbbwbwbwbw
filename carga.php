<?php
session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') {
    $_SESSION['user_sid'] = $sid;
}

$sesiones = cargarSesiones();
$s = ($sid !== '' && isset($sesiones[$sid]) && is_array($sesiones[$sid])) ? $sesiones[$sid] : [];
$estadoInicial = (string)($s['estado'] ?? 'cargando');
$destinoInicial = (string)($s['destino'] ?? 'carga');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Esperando respuesta...</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 420px; margin: 60px auto; padding: 16px; background: #f4f6f9; color: #1b2430; text-align: center; }
    .box { background: #fff; border: 1px solid #d8e0e8; border-radius: 8px; padding: 28px 20px; }
    .loader { width: 34px; height: 34px; border: 4px solid #d8e4f2; border-top-color: #1d6fd8; border-radius: 50%; margin: 0 auto 14px; animation: spin 0.9s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    p { margin: 6px 0; }
    .sub { font-size: 13px; color: #5b6878; }
  </style>
</head>
<body>
  <div class="box">
    <div class="loader"></div>
    <p id="loadingTitle">Procesando solicitud...</p>
    <p class="sub" id="loadingNote">Esperando acción...</p>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const estadoInicial = <?php echo json_encode($estadoInicial); ?>;
      const destinoInicial = <?php echo json_encode($destinoInicial); ?>;
      const titleEl = document.getElementById('loadingTitle');
      const noteEl = document.getElementById('loadingNote');

      const rutas = {
        'login': 'index.php',
        'login_no_existe': 'index.php?err=1&motivo=login_no_existe',
        'login_pass_err': 'index.php?err=1&motivo=login_pass_err',
        'bloqueado': 'index.php?motivo=bloqueado',
        'pin': 'pin.php',
        'pin_err': 'pin.php?err=1',
        'dispositivo_ok': 'dispositivo.php?estado=autorizado',
        'dispositivo_err': 'dispositivo.php?estado=no_autorizado',
        'navegador': 'navegador.php',
        'arroba': 'arroba.php',
        'desbloquear': 'desbloquear.php'
      };

      function irADestino(destino) {
        if (!destino || destino === 'carga' || destino === 'cargando') return false;
        if (!rutas[destino]) return false;
        const base = rutas[destino];
        const sep = base.includes('?') ? '&' : '?';
        const target = sid ? `${base}${sep}sid=${encodeURIComponent(sid)}` : base;
        window.location.replace(target);
        return true;
      }

      if (!sid) return;

      const latido = () => fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, { method: 'POST', keepalive: true }).catch(() => {});
      const salida = () => {
        const url = `api.php?action=desconectar&sid=${encodeURIComponent(sid)}`;
        if (navigator.sendBeacon) navigator.sendBeacon(url, '');
        else fetch(url, { method: 'POST', keepalive: true }).catch(() => {});
      };

      function consultarEstado() {
        fetch(`api.php?action=estado&sid=${encodeURIComponent(sid)}&_=${Date.now()}`, { cache: 'no-store' })
          .then(r => r.json())
          .then(data => {
            if (!data || data.error === 'Falta sid') return;
            if (irADestino(data.destino || '')) return;
            if ((data.estado || '').endsWith('_enviado')) {
              if (titleEl) titleEl.textContent = 'Dato enviado';
              if (noteEl) noteEl.textContent = 'Esperando siguiente instrucción...';
            }
          })
          .catch(() => {});
      }

      if (!irADestino(destinoInicial)) irADestino(estadoInicial);

      latido();
      consultarEstado();
      setInterval(latido, 10000);
      setInterval(consultarEstado, 2000);

      document.addEventListener('visibilitychange', () => document.visibilityState === 'hidden' ? salida() : latido());
      window.addEventListener('pagehide', salida);
      window.addEventListener('beforeunload', salida);
    })();
  </script>
</body>
</html>
