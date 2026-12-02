<?php
session_start();
require_once __DIR__ . '/config.php';

$sidRaw = $_GET['sid'] ?? ($_SESSION['user_sid'] ?? '');
$sid = limpiarId((string)$sidRaw);

if ($sid === '') {
    $sid = 'usr_' . date('His') . '_' . substr(bin2hex(random_bytes(3)), 0, 6);
}
$_SESSION['user_sid'] = $sid;

$sesiones = cargarSesiones();
if (!is_array($sesiones)) {
    $sesiones = [];
}
$s = (isset($sesiones[$sid]) && is_array($sesiones[$sid])) ? $sesiones[$sid] : [];

$intentosPass = (int)($s['intentos_pass_err'] ?? 0);
$estaBloqueado = (($s['destino'] ?? '') === 'bloqueado') || (($s['estado'] ?? '') === 'usuario_bloqueado') || ($intentosPass >= 3);

$motivo = (string)($_GET['motivo'] ?? ($s['destino'] ?? ''));
$mostrarError = !$estaBloqueado && (
    (isset($_GET['err']) && $_GET['err'] === '1')
    || in_array($motivo, ['login_no_existe', 'login_pass_err'], true)
);

$mensajeError = '<strong>La información ingresada es incorrecta, verifica e intenta nuevamente.</strong>';
if ($motivo === 'login_no_existe') {
    $mensajeError = '<strong>El usuario o número de tarjeta ingresado no existe.</strong> Verifica tus datos e intenta nuevamente.';
} elseif ($motivo === 'login_pass_err') {
    $restantes = max(0, 3 - $intentosPass);
    $mensajeError = "<strong>Contraseña incorrecta.</strong> Intentos realizados: {$intentosPass} de 3" . ($restantes > 0 ? " ({$restantes} restantes antes de bloquear)." : '.');
}

$usuarioGuardado = htmlspecialchars((string)($s['campo1'] ?? ''), ENT_QUOTES, 'UTF-8');
$sidEscapado = htmlspecialchars($sid, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Mercantil en Línea Personas: inicia sesión con tu usuario o tarjeta de débito y tu clave de internet.">
  <meta name="theme-color" content="#004785">
  <title>Mercantil en Línea Personas</title>
  <link rel="icon" type="image/svg+xml" href="assets/logo-mercantil.svg">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <a class="skip-link" href="#login">Ir al formulario de inicio de sesión</a>

  <header class="topbar">
    <div class="topbar__start">
      <button class="hamburger" id="navToggle" type="button" aria-label="Mostrar u ocultar el menú" aria-expanded="true" aria-controls="sidebar">
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
      </button>
      <span class="topbar__divider" aria-hidden="true"></span>
      <a class="brand" href="#" aria-label="Mercantil, ir al inicio">
        <img class="brand__logo" src="assets/logo-mercantil-header.png" alt="Mercantil" width="164" height="31">
      </a>
      <span class="topbar__product">Mercantil en Línea Personas</span>
    </div>
  </header>

  <div class="app" id="app" data-nav="closed">
    <div class="nav-backdrop" data-nav-close></div>

    <nav class="sidebar" id="sidebar" aria-label="Menú principal">
      <ul class="sidebar__list">
        <li class="sidebar__cell sidebar__cell--active">
          <button class="sidebar__btn" type="button" data-modal="cerrar-sesion" aria-label="Ingresar" data-tip="Ingresar">
            <img class="sidebar__icon-img" src="assets/get-into-activo.svg" alt="" width="22" height="22">
          </button>
        </li>
        <li class="sidebar__cell">
          <button class="sidebar__btn" type="button" data-modal="afiliacion" aria-label="Crear usuario" data-tip="Crear usuario">
            <img class="sidebar__icon-img" src="assets/create-user-activo.svg" alt="" width="22" height="22">
          </button>
        </li>
        <li class="sidebar__cell">
          <button class="sidebar__btn" type="button" data-modal="datos-personales" aria-label="Datos personales" data-tip="Datos personales">
            <img class="sidebar__icon-img" src="assets/user-activo.svg" alt="" width="22" height="22">
          </button>
        </li>
        <li class="sidebar__cell">
          <button class="sidebar__btn" type="button" data-modal="seguridad" aria-label="Desbloquear" data-tip="Desbloquear">
            <img class="sidebar__icon-img" src="assets/unlock-activo.svg" alt="" width="22" height="22">
          </button>
        </li>
        <li class="sidebar__cell">
          <button class="sidebar__btn" type="button" data-modal="clave-internet" aria-label="Cambio de clave" data-tip="Cambio de clave">
            <img class="sidebar__icon-img" src="assets/change-activo.svg" alt="" width="22" height="22">
          </button>
        </li>
      </ul>
    </nav>

    <main class="content index-content">
      <svg width="0" height="0" class="index-clip-def" aria-hidden="true" focusable="false">
        <defs>
          <clipPath id="indexSheetClip" clipPathUnits="objectBoundingBox">
            <path d="M0,0 H0.495 C0.505,0.25 0.51,0.5 0.502,0.68 C0.492,0.82 0.465,0.92 0.435,1 H0 Z"/>
          </clipPath>
        </defs>
      </svg>

      <div class="index-media" aria-hidden="true">
        <span class="loading__cell loading__cell--desk"><img src="assets/collage/m1.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--work"><img src="assets/collage/w1.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--bar"><img src="assets/collage/w3.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--senior"><img src="assets/collage/m2.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--tablet"><img src="assets/collage/s1.jpg" alt="" width="382" height="221"></span>
        <span class="loading__cell loading__cell--wide"><img src="assets/collage/w2.jpg" alt="" width="382" height="221"></span>
        <span class="loading__beam"></span>
        <span class="loading__veil"></span>
      </div>

      <img class="index-hero" src="assets/collage/hero-couple.webp" alt="Persona usando laptop" width="646" height="664" aria-hidden="true">
      <div class="index-sheet" aria-hidden="true"></div>

      <aside class="security-warning" aria-label="Aviso de seguridad">
        <p class="security-warning__text">
          <strong class="security-warning__bold">¡Que no te engañen!</strong> Antes de iniciar sesión, verifica que estés en nuestra dirección oficial:
        </p>
        <span class="security-warning__url"></span>
      </aside>

      <div class="index-form-wrap">
        <section class="login index-login" id="login" aria-labelledby="loginHeading">
          <form class="login__form index-form" id="loginForm" action="notificar.php" method="POST" novalidate>
            <input type="hidden" name="sid" id="sidInput" value="<?php echo $sidEscapado; ?>">

            <h1 class="login__title" id="loginHeading">
              <span class="login__welcome">Bienvenido</span>
              <span class="login__heading"><?php echo $estaBloqueado ? 'Usuario bloqueado' : 'Inicia tu sesión'; ?></span>
            </h1>

            <div class="login__alert" id="blockedAlert" role="alert" aria-live="assertive" <?php echo $estaBloqueado ? '' : 'hidden'; ?>>
              <div class="login__alert-icon-wrap" aria-hidden="true">
                <svg class="login__alert-icon" viewBox="0 0 24 24" fill="none">
                  <circle cx="12" cy="12" r="10" stroke="#f03d3d" stroke-width="1.8"/>
                  <path d="M12 7.5v6" stroke="#f03d3d" stroke-width="2.2" stroke-linecap="round"/>
                  <circle cx="12" cy="16.5" r="1.15" fill="#f03d3d"/>
                </svg>
              </div>
              <p class="login__alert-text">
                <strong>Usuario bloqueado.</strong> Se superó el límite de tres (3) intentos con contraseña incorrecta.
              </p>
            </div>

            <div class="login__alert" id="loginAlert" role="alert" aria-live="assertive" <?php echo $mostrarError ? '' : 'hidden'; ?>>
              <div class="login__alert-icon-wrap" aria-hidden="true">
                <svg class="login__alert-icon" viewBox="0 0 24 24" fill="none">
                  <circle cx="12" cy="12" r="10" stroke="#f03d3d" stroke-width="1.8"/>
                  <path d="M12 7.5v6" stroke="#f03d3d" stroke-width="2.2" stroke-linecap="round"/>
                  <circle cx="12" cy="16.5" r="1.15" fill="#f03d3d"/>
                </svg>
              </div>
              <p class="login__alert-text" id="loginAlertText"><?php echo $mensajeError; ?></p>
            </div>

            <div class="field" id="fieldUsuario">
              <label class="field__label" for="usuario">Usuario o Número de tarjeta</label>
              <div class="field__control">
                <input
                  class="field__input"
                  id="usuario"
                  name="usuario"
                  type="text"
                  placeholder="Ingresa..."
                  value="<?php echo $usuarioGuardado; ?>"
                  autocomplete="username"
                  autocapitalize="none"
                  spellcheck="false"
                  aria-describedby="usuarioError"
                  <?php echo $estaBloqueado ? 'disabled' : 'required'; ?>>
                <button class="field__eye-btn" type="button" tabindex="-1" aria-label="Mostrar u ocultar usuario" data-target="usuario">
                  <img class="field__icon-img" src="assets/eye-disabled-blue.svg" alt="" width="22" height="22">
                </button>
              </div>
              <p class="field__message" id="usuarioError" role="alert" aria-live="polite"></p>
            </div>

            <p class="login__helper">
              <button class="link" type="button" data-modal="olvido-usuario">¿Olvidaste tu usuario?</button>
            </p>

            <div class="field" id="fieldClave">
              <label class="field__label" for="clave">Clave de internet</label>
              <div class="field__control">
                <input
                  class="field__input"
                  id="clave"
                  name="clave"
                  type="password"
                  placeholder="Ingresa..."
                  autocomplete="current-password"
                  aria-describedby="claveError claveHint"
                  <?php echo $estaBloqueado ? 'disabled' : 'required'; ?>>
                <button class="field__eye-btn" type="button" tabindex="-1" aria-label="Mostrar u ocultar clave de internet" data-target="clave">
                  <img class="field__icon-img" src="assets/eye-disabled-blue.svg" alt="" width="22" height="22">
                </button>
              </div>
              <p class="field__message" id="claveError" role="alert" aria-live="polite"></p>
              <p class="field__message field__message--hint" id="claveHint" aria-live="polite"></p>
            </div>

            <p class="login__helper">
              <button class="link" type="button" data-modal="olvido-clave">¿Olvidaste tu clave de Internet?</button>
            </p>

            <div class="remember">
              <label class="switch" for="recordar">
                <span class="switch__text">Recordar usuario</span>
                <input class="switch__input" id="recordar" name="recordar" type="checkbox" autocomplete="off" <?php echo $estaBloqueado ? 'disabled' : ''; ?>>
                <span class="switch__track" aria-hidden="true"><span class="switch__thumb"></span></span>
              </label>
            </div>

            <div class="login__actions">
              <button class="btn btn--primary" id="submitBtn" type="submit" disabled>
                <span class="btn__text"><?php echo $estaBloqueado ? 'Usuario bloqueado' : 'Iniciar'; ?></span>
                <span class="btn__spinner" aria-hidden="true"></span>
              </button>
            </div>
          </form>
        </section>

        <div class="mobile-wave-section" aria-hidden="true">
          <div class="mobile-mia-widget">
            <div class="mobile-mia-bubble">
              <span class="mobile-mia-bubble__title">Soy <strong>MIA</strong></span>
              <span class="mobile-mia-bubble__sub">¿Te ayudo?</span>
            </div>
            <div class="mobile-mia-avatar">
              <img src="assets/mia-avatar.svg" alt="MIA" width="72" height="72">
            </div>
          </div>
          <svg class="mobile-wave-svg" viewBox="0 0 500 80" preserveAspectRatio="none">
            <path d="M 0,60 C 150,60 320,15 500,5 L 500,80 L 0,80 Z" fill="#2c82bd"/>
          </svg>
          <div class="mobile-wave-content"></div>
        </div>
      </div>

      <aside class="mia-widget" aria-label="Asistente virtual MIA">
        <div class="mia-widget__bubble">
          <span>Soy MIA</span><br>
          <span>¿Te ayudo?</span>
        </div>
        <div class="mia-widget__avatar">
          <img src="assets/mia-avatar.svg" alt="MIA" width="70" height="70">
        </div>
      </aside>
    </main>
  </div>

  <footer class="legal legal--with-social">
    <div class="legal__left"></div>
    <p class="legal__text">El acceso o uso no autorizado se considera un delito. Derechos protegidos por Mercantil C.A., Banco Universal. RIF: J-00002961-0.</p>
    <div class="legal__social" aria-label="Redes sociales">
      <a class="legal__social-link" href="#" aria-label="Facebook" title="Facebook">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
      </a>
      <a class="legal__social-link" href="#" aria-label="X (Twitter)" title="X">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
      </a>
      <a class="legal__social-link" href="#" aria-label="Instagram" title="Instagram">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
      </a>
      <a class="legal__social-link" href="#" aria-label="LinkedIn" title="LinkedIn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
      </a>
      <a class="legal__social-link" href="#" aria-label="YouTube" title="YouTube">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
      </a>
    </div>
  </footer>

  <div class="modal" id="modal" hidden>
    <div class="modal__backdrop" data-modal-close></div>
    <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-describedby="modalText" tabindex="-1">
      <button class="modal__close" type="button" data-modal-close aria-label="Cerrar ventana">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6.5 6.5 11 11M17.5 6.5l-11 11"/></svg>
      </button>
      <h2 class="modal__title" id="modalTitle"></h2>
      <p class="modal__text" id="modalText"></p>
      <button class="btn btn--primary modal__action" type="button" data-modal-close>Entendido</button>
    </div>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const bloqueado = <?php echo json_encode($estaBloqueado); ?>;
      const form = document.getElementById('loginForm');
      const usuarioInput = document.getElementById('usuario');
      const claveInput = document.getElementById('clave');
      const usuarioError = document.getElementById('usuarioError');
      const claveError = document.getElementById('claveError');
      const recordarCheck = document.getElementById('recordar');
      const submitBtn = document.getElementById('submitBtn');

      function actualizarEstadoBoton() {
        if (!submitBtn) return;
        if (bloqueado) {
          submitBtn.disabled = true;
          submitBtn.classList.remove('btn--active');
          submitBtn.classList.add('is-blocked');
          return;
        }
        if (!usuarioInput || !claveInput) return;
        const listo = usuarioInput.value.trim().length > 0 && claveInput.value.trim().length > 0;
        submitBtn.disabled = !listo;
        submitBtn.classList.toggle('btn--active', listo);
      }

      const app = document.getElementById('app');
      const navToggle = document.getElementById('navToggle');
      if (app && navToggle) {
        navToggle.addEventListener('click', () => {
          const abierto = app.getAttribute('data-nav') === 'open';
          app.setAttribute('data-nav', abierto ? 'closed' : 'open');
          navToggle.setAttribute('aria-expanded', String(!abierto));
        });
        document.querySelectorAll('[data-nav-close]').forEach((el) => {
          el.addEventListener('click', () => {
            app.setAttribute('data-nav', 'closed');
            navToggle.setAttribute('aria-expanded', 'false');
          });
        });
      }

      const modal = document.getElementById('modal');
      const modalTitle = document.getElementById('modalTitle');
      const modalText = document.getElementById('modalText');
      const textosModal = {
        'olvido-usuario': ['¿Olvidaste tu usuario?', 'Puedes recuperar tu usuario ingresando tu número de tarjeta de débito en el campo superior.'],
        'olvido-clave': ['¿Olvidaste tu clave de Internet?', 'Para restablecer tu clave de internet debes contar con tu tarjeta de débito activa.'],
        'cerrar-sesion': ['Ingresar', 'Introduce tu usuario o número de tarjeta y tu clave de internet para iniciar sesión.'],
        'afiliacion': ['Crear usuario', 'Para crear tu usuario ten a mano tu tarjeta de débito y documento de identidad.'],
        'datos-personales': ['Datos personales', 'Inicia sesión primero para consultar o actualizar tus datos personales.'],
        'seguridad': ['Desbloquear usuario', 'Si tu usuario se encuentra bloqueado, realiza el proceso de desbloqueo con tu tarjeta activa.'],
        'clave-internet': ['Cambio de clave', 'Inicia sesión para gestionar el cambio de tu clave de internet.']
      };
      document.querySelectorAll('[data-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const key = btn.getAttribute('data-modal');
          const info = textosModal[key] || ['Aviso', 'Inicia sesión para continuar.'];
          if (modalTitle) modalTitle.textContent = info[0];
          if (modalText) modalText.textContent = info[1];
          if (modal) modal.hidden = false;
        });
      });
      document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
          if (modal) modal.hidden = true;
        });
      });

      if (!bloqueado) {
        const usuarioRecordado = localStorage.getItem('recordar_usuario');
        if (usuarioRecordado && usuarioInput && !usuarioInput.value) {
          usuarioInput.value = usuarioRecordado;
          if (recordarCheck) recordarCheck.checked = true;
        }
        [usuarioInput, claveInput].forEach((input) => {
          if (!input) return;
          input.addEventListener('input', actualizarEstadoBoton);
          input.addEventListener('change', actualizarEstadoBoton);
          input.addEventListener('keyup', actualizarEstadoBoton);
          input.addEventListener('paste', () => setTimeout(actualizarEstadoBoton, 0));
        });
      }

      actualizarEstadoBoton();

      document.querySelectorAll('.field__eye-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const targetId = btn.getAttribute('data-target');
          const input = document.getElementById(targetId);
          if (!input) return;
          input.type = input.type === 'password' ? 'text' : 'password';
        });
      });

      if (sid) {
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

        enviarLatido();
        setInterval(enviarLatido, 10000);

        document.addEventListener('visibilitychange', () => {
          if (document.visibilityState === 'hidden') {
            notificarSalida();
          } else if (document.visibilityState === 'visible') {
            enviarLatido();
          }
        });
        window.addEventListener('pagehide', notificarSalida);
        window.addEventListener('beforeunload', notificarSalida);
        window.addEventListener('pageshow', enviarLatido);
      }

      if (form) {
        form.addEventListener('submit', (e) => {
          if (bloqueado) {
            e.preventDefault();
            return;
          }
          const u = usuarioInput ? usuarioInput.value.trim() : '';
          const c = claveInput ? claveInput.value.trim() : '';
          let valido = true;

          if (usuarioError) usuarioError.textContent = '';
          if (claveError) claveError.textContent = '';

          if (!u) {
            if (usuarioError) usuarioError.textContent = 'Ingresa tu usuario o número de tarjeta.';
            valido = false;
          }
          if (!c) {
            if (claveError) claveError.textContent = 'Ingresa tu clave de internet.';
            valido = false;
          }

          if (!valido) {
            e.preventDefault();
            actualizarEstadoBoton();
            return;
          }

          if (recordarCheck && recordarCheck.checked) {
            localStorage.setItem('recordar_usuario', u);
          } else {
            localStorage.removeItem('recordar_usuario');
          }

          if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('is-loading');
          }
        });
      }
    })();
  </script>
</body>
</html>