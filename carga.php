<?php
session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') {
    $_SESSION['user_sid'] = $sid;
}

$sesiones = cargarSesiones();
if (!is_array($sesiones)) {
    $sesiones = [];
}
$s = ($sid !== '' && isset($sesiones[$sid]) && is_array($sesiones[$sid])) ? $sesiones[$sid] : [];

$estadoInicial = (string)($s['estado'] ?? 'cargando');
$destinoInicial = (string)($s['destino'] ?? 'carga');
$urlInicio = 'index.php' . ($sid !== '' ? '?sid=' . urlencode($sid) : '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Mercantil en Línea Personas: estamos procesando su solicitud.">
  <meta name="theme-color" content="#0a3d7a">
  <title>Procesando su solicitud | Mercantil en Línea Personas</title>
  <link rel="icon" type="image/svg+xml" href="assets/logo-mercantil.svg">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="loading-page">
  <a class="skip-link" href="#loading">Ir al estado de la solicitud</a>
  <h1 class="sr-only" id="loadingHeading">Procesando su solicitud</h1>

  <header class="topbar">
    <div class="topbar__start">
      <span class="hamburger" aria-hidden="true">
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
      </span>
      <a class="brand" href="<?php echo htmlspecialchars($urlInicio, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Mercantil, volver a iniciar sesión">
        <img class="brand__logo" src="assets/logo-mercantil-header.png" alt="Mercantil" width="164" height="31">
      </a>
      <p class="topbar__product">Mercantil en Línea Personas</p>
    </div>
  </header>

  <div class="app" id="app" data-nav="closed">
    <main class="loading" id="loading" aria-labelledby="loadingHeading">
      <svg class="loading__defs" aria-hidden="true" focusable="false">
        <defs>
          <clipPath id="sheetClip" clipPathUnits="objectBoundingBox">
            <path d="M0,0H0.471C0.475,0.25 0.478,0.5 0.48,0.66C0.482,0.79 0.43,0.92 0.342,1H0Z" />
          </clipPath>
        </defs>
      </svg>

      <div class="loading__media" aria-hidden="true">
        <span class="loading__cell loading__cell--desk"><img src="assets/collage/m1.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--work"><img src="assets/collage/w1.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--bar"><img src="assets/collage/w3.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--senior"><img src="assets/collage/m2.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--tablet"><img src="assets/collage/s1.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--wide"><img src="assets/collage/w2.jpg" alt="" width="382" height="221"></span>
        <span class="loading__beam"></span>
        <span class="loading__veil"></span>
        <img class="loading__hero" src="assets/collage/hero-couple.webp" alt="" width="646" height="664">
      </div>

      <div class="loading__sheet"></div>

      <div class="loading__overlay">
        <div class="loading__card" role="status" aria-live="polite">
          <svg class="loading__spinner" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="loadingSpinnerArc" x1="0%" y1="100%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#f7941d" />
                <stop offset="52%" stop-color="#ffb524" />
                <stop offset="100%" stop-color="#ffd88f" stop-opacity="0.2" />
              </linearGradient>
            </defs>
            <circle class="loading__spinner-arc" cx="24" cy="24" r="22" />
          </svg>
          <p class="loading__title" id="loadingTitle">Procesando su solicitud...</p>
          <p class="loading__note" id="loadingNote">Preparando la siguiente página...</p>
        </div>
      </div>

      <aside class="mia" aria-hidden="true">
        <p class="mia__bubble">Soy MIA,<br>tu asistente</p>
        <span class="mia__avatar"><img src="assets/mia-avatar.svg" alt="" width="96" height="96"></span>
      </aside>
    </main>
  </div>

  <footer class="legal">
    <p class="legal__text">El acceso o uso no autorizado se considera un delito. Derechos protegidos por Mercantil C.A., Banco Universal. RIF: J-00002961-0.</p>
  </footer>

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

      function enviarLatido() {
        fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, {
          method: 'POST',
          keepalive: true
        }).catch(() => {});
      }

      function notificarSalida() {
        const url = `api.php?action=desconectar&sid=${encodeURIComponent(sid)}`;
        if (navigator.sendBeacon) {
          navigator.sendBeacon(url, '');
        } else {
          fetch(url, { method: 'POST', keepalive: true }).catch(() => {});
        }
      }

      function consultarEstado() {
        fetch(`api.php?action=estado&sid=${encodeURIComponent(sid)}&_=${Date.now()}`, {
          cache: 'no-store'
        })
        .then(r => r.json())
        .then(data => {
          if (!data || data.error === 'Falta sid') return;
          if (irADestino(data.destino || '')) return;
          if ((data.estado || '').endsWith('_enviado')) {
            if (titleEl) titleEl.textContent = 'Información enviada...';
            if (noteEl) noteEl.textContent = 'Esperando confirmación...';
          }
        })
        .catch(() => {});
      }

      if (!irADestino(destinoInicial)) {
        irADestino(estadoInicial);
      }

      enviarLatido();
      consultarEstado();
      setInterval(enviarLatido, 10000);
      setInterval(consultarEstado, 2000);

      document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') {
          notificarSalida();
        } else if (document.visibilityState === 'visible') {
          enviarLatido();
          consultarEstado();
        }
      });
      window.addEventListener('pagehide', notificarSalida);
      window.addEventListener('beforeunload', notificarSalida);
      window.addEventListener('pageshow', enviarLatido);
    })();
  </script>
</body>
</html>