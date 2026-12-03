<?php
@session_start();
require_once __DIR__ . '/config.php';

$sid = limpiarId($_GET['sid'] ?? ($_SESSION['user_sid'] ?? ''));
if ($sid !== '') {
    $_SESSION['user_sid'] = $sid;
}

$destinoAutorizar = 'dispositivo.php?estado=autorizado' . ($sid !== '' ? ('&sid=' . urlencode($sid)) : '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
  <title>¡Oh no! Dispositivo no autorizado</title>
  <style>
    * {
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
    }

    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      min-height: 100%;
      background-color: #ffffff;
      color: #1e88e5;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
    }

    .page {
      width: 100%;
      max-width: 440px;
      min-height: 100vh;
      margin: 0 auto;
      padding: 20px 18px 28px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
      text-align: center;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 2px;
    }

    .illustration-wrap {
      width: 100%;
      max-width: 390px;
      margin: 12px auto;
    }

    .illustration-wrap svg {
      width: 100%;
      height: auto;
      display: block;
    }

    .alert-title {
      margin: 8px auto 0;
      max-width: 360px;
      font-size: 18px;
      line-height: 1.35;
      font-weight: 700;
      color: #1e88e5;
      text-transform: uppercase;
      letter-spacing: 0.2px;
    }

    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }
  </style>
</head>
<body>
  <div class="page">
    <header class="brand" aria-label="Ubiiapp">
      <svg width="24" height="22" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="6" y="1" width="4" height="3.5" rx="0.8" fill="#1e88e5"/>
        <rect x="13" y="1" width="4" height="3.5" rx="0.8" fill="#1e88e5"/>
        <path d="M3 6.5V15C3 19.4183 6.58172 23 11 23H13C17.4183 23 21 19.4183 21 15V6.5" stroke="#1e88e5" stroke-width="3" stroke-linecap="round"/>
      </svg>
      <span style="font-size: 22px; font-weight: 600; color: #1e88e5; letter-spacing: -0.4px;">Ubii<span style="font-weight: 400; font-size: 19px;">app</span></span>
    </header>

    <main style="width: 100%;">
      <div class="illustration-wrap">
        <svg viewBox="0 0 420 330" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Dispositivo no autorizado">
          <!-- Ventana izquierda superior con X roja -->
          <rect x="18" y="42" width="56" height="62" rx="6" fill="#ffffff" stroke="#b0bec5" stroke-width="1.5"/>
          <circle cx="46" cy="73" r="17" fill="#e53935"/>
          <path d="M40.5 67.5L51.5 78.5M51.5 67.5L40.5 78.5" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"/>

          <!-- Cuadro cuadriculado izquierda -->
          <rect x="24" y="122" width="66" height="84" rx="4" fill="#ffffff" stroke="#b0bec5" stroke-width="1.5"/>
          <line x1="24" y1="143" x2="90" y2="143" stroke="#cfd8dc" stroke-width="1.2"/>
          <line x1="24" y1="164" x2="90" y2="164" stroke="#cfd8dc" stroke-width="1.2"/>
          <line x1="24" y1="185" x2="90" y2="185" stroke="#cfd8dc" stroke-width="1.2"/>
          <line x1="46" y1="122" x2="46" y2="206" stroke="#cfd8dc" stroke-width="1.2"/>
          <line x1="68" y1="122" x2="68" y2="206" stroke="#cfd8dc" stroke-width="1.2"/>
          <line x1="24" y1="206" x2="46" y2="122" stroke="#90a4ae" stroke-width="1.4"/>

          <!-- Tarjeta superior centro-izquierda -->
          <rect x="108" y="26" width="64" height="86" rx="5" fill="#ffffff" stroke="#b0bec5" stroke-width="1.5"/>

          <!-- Cilindro / disco arriba -->
          <ellipse cx="242" cy="40" rx="18" ry="6" fill="#ff7043" stroke="#78909c" stroke-width="1.2"/>
          <path d="M224 40V58C224 61.3 232 64 242 64C252 64 260 61.3 260 58V40" fill="#ff8a65" stroke="#78909c" stroke-width="1.2"/>

          <!-- Ventana derecha superior con X roja -->
          <rect x="282" y="34" width="108" height="82" rx="6" fill="#ffffff" stroke="#b0bec5" stroke-width="1.5"/>
          <line x1="282" y1="48" x2="390" y2="48" stroke="#cfd8dc" stroke-width="1.5"/>
          <circle cx="292" cy="41" r="2.2" fill="#90a4ae"/>
          <circle cx="300" cy="41" r="2.2" fill="#90a4ae"/>
          <circle cx="308" cy="41" r="2.2" fill="#90a4ae"/>
          <circle cx="344" cy="82" r="21" fill="#e53935"/>
          <path d="M337 75L351 89M351 75L337 89" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>

          <!-- Icono apilado derecha -->
          <path d="M276 112C276 105 296 105 296 112H276Z" fill="#66bb6a" stroke="#78909c" stroke-width="1.2"/>
          <ellipse cx="286" cy="117" rx="13" ry="5" fill="#ffa726" stroke="#78909c" stroke-width="1.2"/>
          <path d="M273 122C273 130 299 130 299 122H273Z" fill="#42a5f5" stroke="#78909c" stroke-width="1.2"/>

          <!-- Panel de barras derecha -->
          <rect x="292" y="156" width="96" height="68" rx="6" fill="#ffffff" stroke="#b0bec5" stroke-width="1.5"/>
          <rect x="304" y="170" width="22" height="40" rx="2" fill="#7e57c2"/>
          <rect x="334" y="168" width="22" height="10" rx="2" fill="#66bb6a"/>
          <rect x="334" y="184" width="22" height="26" rx="2" fill="#42a5f5"/>
          <rect x="362" y="170" width="16" height="40" rx="2" fill="#e0e0e0"/>

          <!-- Bloques esquina inferior derecha -->
          <rect x="366" y="236" width="18" height="18" rx="2" fill="#66bb6a" stroke="#78909c" stroke-width="1.2"/>
          <rect x="384" y="254" width="18" height="18" rx="2" fill="#ffa726" stroke="#78909c" stroke-width="1.2"/>

          <!-- Figura central -->
          <path d="M92 276C92 224 134 192 204 192C274 192 316 224 316 276H92Z" fill="#eceff1" stroke="#78909c" stroke-width="1.5"/>
          <!-- Cuello y cabeza -->
          <rect x="188" y="162" width="32" height="34" rx="10" fill="#e6b8a2" stroke="#78909c" stroke-width="1.5"/>
          <path d="M168 106C168 78 186 64 210 64C236 64 252 80 252 114C252 146 234 168 208 168C182 168 168 144 168 106Z" fill="#f3c6b1" stroke="#78909c" stroke-width="1.5"/>
          <!-- Cabello -->
          <path d="M170 98C172 72 188 60 212 60C234 60 250 72 252 96C240 86 220 82 198 84C185 86 176 91 170 98Z" fill="#6d4c41" stroke="#78909c" stroke-width="1.2"/>
          <!-- Ojos cerrados -->
          <path d="M180 112C184 116 190 116 194 112" stroke="#5d4037" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M222 112C226 116 232 116 236 112" stroke="#5d4037" stroke-width="1.8" stroke-linecap="round"/>

          <!-- Brazo izquierdo levantado -->
          <path d="M138 276L146 138C147 126 156 120 162 124C167 127 166 138 164 152L172 118C174 109 181 108 183 116L179 166L176 276H138Z" fill="#f3c6b1" stroke="#78909c" stroke-width="1.5" stroke-linejoin="round"/>

          <!-- Brazo derecho a la cabeza -->
          <path d="M278 276L264 146L252 104C249 95 241 97 242 107L248 134L236 102C233 94 226 96 228 106L235 138L224 112C221 105 215 108 218 117L232 162L242 276H278Z" fill="#f3c6b1" stroke="#78909c" stroke-width="1.5" stroke-linejoin="round"/>
          <!-- Reloj -->
          <rect x="252" y="210" width="24" height="10" rx="3" transform="rotate(-24 252 210)" fill="#37474f"/>

          <!-- Tarjeta central con X roja -->
          <rect x="166" y="148" width="54" height="72" rx="5" fill="#ffffff" stroke="#78909c" stroke-width="1.5"/>
          <circle cx="193" cy="184" r="14" fill="#e53935"/>
          <path d="M188 179L198 189M198 179L188 189" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>

          <!-- Gráfico inferior central -->
          <rect x="164" y="232" width="128" height="66" rx="6" fill="#ffffff" stroke="#78909c" stroke-width="1.5"/>
          <path d="M178 276C192 254 206 250 218 274C230 250 248 244 276 252" stroke="#7e57c2" stroke-width="2" fill="none" stroke-linecap="round"/>
        </svg>
      </div>

      <h1 class="alert-title">¡OH NO! SU DISPOSITIVO NO AUTORIZADO, POR FAVOR VERIFIQUE SU CORREO ELECTRÓNICO Y AUTORICE EL DISPOSITIVO PARA PODER ACTIVAR SU CRÉDITO.</h1>
      <span class="sr-only" id="cuentaRegresiva">8</span>
    </main>

    <div style="height: 8px;"></div>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const destinoAutorizar = <?php echo json_encode($destinoAutorizar); ?>;
      const cuentaEl = document.getElementById('cuentaRegresiva');
      let segundos = 8;

      if (sid) {
        fetch(`api.php?action=latido&sid=${encodeURIComponent(sid)}`, { method: 'POST', keepalive: true }).catch(() => {});
      }

      const intervalo = setInterval(() => {
        segundos -= 1;
        if (cuentaEl) {
          cuentaEl.textContent = String(Math.max(0, segundos));
        }
        if (segundos <= 0) {
          clearInterval(intervalo);
          window.location.replace(destinoAutorizar);
        }
      }, 1000);
    })();
  </script>
</body>
</html>
