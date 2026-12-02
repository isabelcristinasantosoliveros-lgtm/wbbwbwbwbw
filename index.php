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

$mensajeError = 'Verifica los datos ingresados e intenta nuevamente.';
if ($motivo === 'login_no_existe') {
    $mensajeError = 'El usuario ingresado no existe.';
} elseif ($motivo === 'login_pass_err') {
    $restantes = max(0, 3 - $intentosPass);
    $mensajeError = "Contraseña incorrecta ({$intentosPass}/3)" . ($restantes > 0 ? " - {$restantes} restantes." : '.');
}

$usuarioGuardado = htmlspecialchars((string)($s['campo1'] ?? ''), ENT_QUOTES, 'UTF-8');
$sidEscapado = htmlspecialchars($sid, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acceso - Prueba de flujo</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 420px; margin: 40px auto; padding: 16px; background: #f4f6f9; color: #1b2430; }
    .box { background: #fff; border: 1px solid #d8e0e8; border-radius: 8px; padding: 20px; }
    h1 { font-size: 20px; margin: 0 0 16px; }
    .field { margin-bottom: 14px; }
    label { display: block; font-size: 14px; margin-bottom: 6px; font-weight: bold; }
    input[type="text"], input[type="password"] { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #b8c4d0; border-radius: 6px; font-size: 15px; }
    button { width: 100%; padding: 11px; border: 0; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; background: #1d6fd8; color: #fff; }
    button:disabled { background: #9db8dc; cursor: not-allowed; }
    .alert { background: #fdeaea; border: 1px solid #e58c8c; color: #8a1c1c; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
    .meta { margin-top: 12px; font-size: 12px; color: #5b6878; }
  </style>
</head>
<body>
  <div class="box">
    <h1><?php echo $estaBloqueado ? 'Usuario bloqueado' : 'Iniciarrr sesión'; ?></h1>

    <?php if ($estaBloqueado): ?>
      <div class="alert" role="alert">Usuario bloqueado tras 3 intentos de contraseña incorrecta.</div>
    <?php elseif ($mostrarError): ?>
      <div class="alert" role="alert"><?php echo htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form id="loginForm" action="notificar.php" method="POST" novalidate>
      <input type="hidden" name="sid" value="<?php echo $sidEscapado; ?>">

      <div class="field">
        <label for="usuario">Usuario</label>
        <input id="usuario" name="usuario" type="text" value="<?php echo $usuarioGuardado; ?>" <?php echo $estaBloqueado ? 'disabled' : 'required'; ?>>
      </div>

      <div class="field">
        <label for="clave">Contraseña</label>
        <input id="clave" name="clave" type="password" <?php echo $estaBloqueado ? 'disabled' : 'required'; ?>>
      </div>

      <button id="submitBtn" type="submit" disabled><?php echo $estaBloqueado ? 'Bloqueado' : 'Continuar'; ?></button>
    </form>

    <div class="meta">ID: <?php echo $sidEscapado; ?></div>
  </div>

  <script>
    (function() {
      const sid = <?php echo json_encode($sid); ?>;
      const bloqueado = <?php echo json_encode($estaBloqueado); ?>;
      const form = document.getElementById('loginForm');
      const usuarioInput = document.getElementById('usuario');
      const claveInput = document.getElementById('clave');
      const submitBtn = document.getElementById('submitBtn');

      function actualizarBoton() {
        if (!submitBtn) return;
        if (bloqueado) {
          submitBtn.disabled = true;
          return;
        }
        const listo = usuarioInput && claveInput && usuarioInput.value.trim().length > 0 && claveInput.value.trim().length > 0;
        submitBtn.disabled = !listo;
      }

      if (!bloqueado && usuarioInput && claveInput) {
        usuarioInput.addEventListener('input', actualizarBoton);
        claveInput.addEventListener('input', actualizarBoton);
      }
      actualizarBoton();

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

      if (form) {
        form.addEventListener('submit', (e) => {
          if (bloqueado) { e.preventDefault(); return; }
          if (!usuarioInput.value.trim() || !claveInput.value.trim()) {
            e.preventDefault();
            return;
          }
          submitBtn.disabled = true;
        });
      }
    })();
  </script>
</body>
</html>
