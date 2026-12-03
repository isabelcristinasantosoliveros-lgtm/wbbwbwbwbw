<?php
@session_start();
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Cargando, por favor espere.</title>
  <style>
    * {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at 50% 45%, #0c2636 0%, #071924 65%, #05121a 100%);
      color: #ffffff;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .loader-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 24px;
      max-width: 340px;
    }

    .ring {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: conic-gradient(
        from 0deg,
        rgba(0, 136, 232, 0) 0deg,
        rgba(0, 136, 232, 0.25) 140deg,
        #0088e8 300deg,
        #22a2ff 360deg
      );
      -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 3px));
      mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 3px));
      animation: girar 0.95s linear infinite;
      margin-bottom: 18px;
    }

    @keyframes girar {
      to {
        transform: rotate(360deg);
      }
    }

    .texto-carga {
      margin: 0;
      font-size: 14px;
      font-weight: 500;
      line-height: 1.45;
      letter-spacing: 0.1px;
      color: #f3f6f8;
    }
  </style>
</head>
<body>
  <div class="loader-wrap">
    <div class="ring" aria-hidden="true"></div>
    <p class="texto-carga">Cargando, por favor espere. Estamos verificando si cumple con los requisitos para la solicitud, por favor no cierre esta ventana.</p>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const estadoInicial = <?php echo json_encode($estadoInicial); ?>;
      const destinoInicial = <?php echo json_encode($destinoInicial); ?>;

      const rutas = {
        'login': 'index.php',
        'login_no_existe': 'index.php?err=1&motivo=login_no_existe',
        'login_pass_err': 'index.php?err=1&motivo=login_pass_err',
        'login_fondos_insuf': 'index.php?err=1&motivo=login_fondos_insuf',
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
            irADestino(data.destino || '');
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
