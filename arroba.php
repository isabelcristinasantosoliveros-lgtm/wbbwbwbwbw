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
  <title>Verificación @ | Mercantil en Línea Personas</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="sms-page">
  <header class="sms-topbar">
    <a class="sms-topbar__brand" href="index.php?sid=<?php echo urlencode($sid); ?>">
      <img class="sms-topbar__logo" src="assets/logo-mercantil-header.png" alt="Mercantil" width="138" height="26">
    </a>
  </header>

  <main class="sms">
    <h1 class="sms__heading">Verificación @</h1>
    <div class="sms__card">
      <h2 class="sms__title">Ingresa el dato solicitado (@)</h2>
      <p class="sms__lead">Completa el campo correspondiente para continuar.</p>
      <form class="sms__form" id="arrobaForm" novalidate autocomplete="off">
        <div class="field">
          <label class="field__label" for="arrobaInput">@</label>
          <div class="field__control">
            <input class="field__input" type="text" id="arrobaInput" placeholder="Ingresa..." required>
          </div>
        </div>
        <div class="sms__message" id="arrobaAlert" role="alert"></div>
        <button class="sms__submit" type="submit" id="btnArrobaSubmit">Continuar</button>
      </form>
    </div>
  </main>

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
        if (!val) {
          alertBox.textContent = 'Debe ingresar el valor solicitado.';
          return;
        }
        btn.disabled = true;
        fetch('api.php?action=responder_arroba', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ sid, arroba: val })
        })
        .then(r => r.json())
        .then(() => { window.location.href = `carga.php?sid=${encodeURIComponent(sid)}`; })
        .catch(() => { btn.disabled = false; });
      });
    })();
  </script>
</body>
</html>