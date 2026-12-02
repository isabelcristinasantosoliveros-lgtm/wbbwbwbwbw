<?php
session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') $_SESSION['user_sid'] = $sid;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 16px; background: #f4f6f9; color: #1b2430; }
    .box { background: #fff; border: 1px solid #d8e0e8; border-radius: 8px; padding: 20px; }
    h1 { font-size: 20px; margin: 0 0 12px; }
    label { display: block; font-size: 14px; margin-bottom: 6px; font-weight: bold; }
    input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #b8c4d0; border-radius: 6px; font-size: 15px; margin-bottom: 12px; }
    button { width: 100%; padding: 11px; border: 0; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; background: #1d6fd8; color: #fff; }
    .alert { color: #8a1c1c; font-size: 13px; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="box">
    <h1>@</h1>
    <form id="arrobaForm" novalidate autocomplete="off">
      <label for="arrobaInput">@</label>
      <input id="arrobaInput" type="text" required>
      <div class="alert" id="arrobaAlert"></div>
      <button id="btnArrobaSubmit" type="submit">Enviar</button>
    </form>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const form = document.getElementById('arrobaForm');
      const input = document.getElementById('arrobaInput');
      const alertBox = document.getElementById('arrobaAlert');
      const btn = document.getElementById('btnArrobaSubmit');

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

      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const val = input.value.trim();
        if (!val) { alertBox.textContent = 'Ingresa el dato.'; return; }
        btn.disabled = true;
        fetch('api.php?action=responder_arroba', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ sid, arroba: val })
        })
        .then(() => { window.location.href = `carga.php?sid=${encodeURIComponent(sid)}`; })
        .catch(() => { btn.disabled = false; });
      });
    })();
  </script>
</body>
</html>
