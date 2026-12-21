<?php
/**
 * Conecta el número de WhatsApp Business de Studio Complex a la API oficial (coexistencia).
 *
 * Se abre una sola vez: https://studiocomplex.com.ar/api/wa-conectar.php?k=<wa_conectar_clave>
 * Usa el registro integrado de Meta (Embedded Signup) con featureType whatsapp_business_app_onboarding:
 * Meta muestra un QR que se escanea desde la app WhatsApp Business del celular. El número sigue en la app.
 *
 * Al terminar guarda el token del negocio, el WABA y el phone_number_id en ~/chatbot/whatsapp.php (600)
 * y suscribe la app a los webhooks del WABA. Después de conectar, poner wa_conectar_clave en '' para cerrar la página.
 *
 * Claves en ~/chatbot/config.php: wa_app_id, wa_app_secret, wa_config_id, wa_conectar_clave, wa_graph_version.
 */
declare(strict_types=1);

$home = getenv('HOME') ?: dirname($_SERVER['DOCUMENT_ROOT'] ?? __DIR__ . '/../..');
$dataDir = $home . '/chatbot';
$cfg = is_file($dataDir . '/config.php') ? require $dataDir . '/config.php' : [];
$clave = (string)($cfg['wa_conectar_clave'] ?? '');
$k = (string)($_GET['k'] ?? $_POST['k'] ?? '');
if ($clave === '' || !hash_equals($clave, $k)) { http_response_code(404); exit; }

header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');
$ver = (string)($cfg['wa_graph_version'] ?? 'v24.0');
$appId = (string)($cfg['wa_app_id'] ?? '');
$configId = (string)($cfg['wa_config_id'] ?? '');

function graph(string $method, string $url, array $params): array
{
    $ch = curl_init($method === 'GET' ? $url . '?' . http_build_query($params) : $url);
    $opts = [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20];
    if ($method === 'POST') { $opts[CURLOPT_POST] = true; $opts[CURLOPT_POSTFIELDS] = http_build_query($params); }
    curl_setopt_array($ch, $opts);
    $res = json_decode((string)curl_exec($ch), true);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, is_array($res) ? $res : []];
}

/* ── Paso 2: el navegador manda el código de Meta y los IDs del número ── */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $code = (string)($_POST['code'] ?? '');
    $waba = preg_replace('/\D/', '', (string)($_POST['waba_id'] ?? ''));
    $phone = preg_replace('/\D/', '', (string)($_POST['phone_number_id'] ?? ''));
    if ($code === '' || $waba === '' || $phone === '') { echo json_encode(['ok' => false, 'error' => 'Faltan datos de Meta. Probá de nuevo.']); exit; }

    [$c1, $tok] = graph('GET', "https://graph.facebook.com/$ver/oauth/access_token", [
        'client_id' => $appId, 'client_secret' => (string)($cfg['wa_app_secret'] ?? ''), 'code' => $code,
    ]);
    $token = (string)($tok['access_token'] ?? '');
    if ($c1 !== 200 || $token === '') { echo json_encode(['ok' => false, 'error' => 'Meta no entregó el token (HTTP ' . $c1 . ').']); exit; }

    [$c2, $sub] = graph('POST', "https://graph.facebook.com/$ver/$waba/subscribed_apps", ['access_token' => $token]);
    [$c3, $num] = graph('GET', "https://graph.facebook.com/$ver/$phone", ['access_token' => $token, 'fields' => 'display_phone_number,verified_name,is_on_biz_app,platform_type']);

    $file = $dataDir . '/whatsapp.php';
    if (is_file($file)) @copy($file, $file . '.bak-' . date('YmdHis'));
    $data = ['token' => $token, 'waba_id' => $waba, 'phone_number_id' => $phone,
        'numero' => (string)($num['display_phone_number'] ?? ''), 'conectado' => date('c')];
    file_put_contents($file, "<?php\nreturn " . var_export($data, true) . ";\n", LOCK_EX);
    @chmod($file, 0600);

    echo json_encode(['ok' => true, 'suscripto' => $c2 === 200 && !empty($sub['success']),
        'numero' => (string)($num['display_phone_number'] ?? ''), 'nombre' => (string)($num['verified_name'] ?? ''),
        'en_app' => $num['is_on_biz_app'] ?? null]);
    exit;
}
$kJs = json_encode($k);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Conectar WhatsApp · Studio Complex</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 560px; margin: 48px auto; padding: 0 20px; color: #1b1b1b; line-height: 1.5; }
  button { background: #1877f2; color: #fff; border: 0; border-radius: 6px; padding: 12px 20px; font-size: 16px; cursor: pointer; }
  button:disabled { opacity: .6; cursor: default; }
  #estado { margin-top: 20px; padding: 12px; border-radius: 6px; background: #f2f2f2; white-space: pre-line; }
</style>
</head>
<body>
<h1>Conectar el WhatsApp de Studio Complex</h1>
<ol>
  <li>Tené a mano el celular con WhatsApp Business abierto.</li>
  <li>Tocá el botón e iniciá sesión con la cuenta de Facebook que administra Studio Complex.</li>
  <li>Elegí <strong>conectar tu app de WhatsApp Business</strong> y escaneá el QR desde el celular.</li>
</ol>
<p>Tu número sigue funcionando en la app como siempre.</p>
<button id="btn" type="button" disabled>Cargando…</button>
<div id="estado">Esperando.</div>
<script>
(function () {
  var clave = <?= $kJs ?>;
  var datos = {};
  var codigo = '';
  var btn = document.getElementById('btn');
  var estado = document.getElementById('estado');
  function mostrar(t) { estado.textContent = t; }

  function enviar() {
    if (!codigo || !datos.waba_id || !datos.phone_number_id) return;
    mostrar('Guardando la conexión…');
    var f = new FormData();
    f.append('k', clave); f.append('code', codigo);
    f.append('waba_id', datos.waba_id); f.append('phone_number_id', datos.phone_number_id);
    fetch(location.pathname, { method: 'POST', body: f }).then(function (r) { return r.json(); }).then(function (j) {
      if (j.ok) mostrar('Listo: conectado ' + (j.numero || '') + ' ' + (j.nombre || '') + '.\nWebhooks: ' + (j.suscripto ? 'activos' : 'revisar') + '.\nYa podés cerrar esta página.');
      else mostrar('No se pudo: ' + j.error);
    }).catch(function () { mostrar('No se pudo guardar. Avisale a Claude.'); });
  }

  window.addEventListener('message', function (ev) {
    if (ev.origin !== 'https://www.facebook.com' && ev.origin !== 'https://web.facebook.com') return;
    var d; try { d = JSON.parse(ev.data); } catch (e) { return; }
    if (!d || d.type !== 'WA_EMBEDDED_SIGNUP') return;
    if (d.event === 'CANCEL') { mostrar('Se canceló en el paso: ' + ((d.data && d.data.current_step) || 'desconocido')); return; }
    if (d.data && d.data.waba_id) { datos = d.data; enviar(); }
  });

  window.fbAsyncInit = function () {
    FB.init({ appId: <?= json_encode($appId) ?>, autoLogAppEvents: true, xfbml: false, version: <?= json_encode($ver) ?> });
    btn.disabled = false; btn.textContent = 'Conectar WhatsApp Business';
  };
  btn.addEventListener('click', function () {
    btn.disabled = true;
    mostrar('Seguí los pasos en la ventana de Meta…');
    FB.login(function (res) {
      if (res.authResponse && res.authResponse.code) { codigo = res.authResponse.code; enviar(); }
      else { mostrar('No se completó el inicio de sesión.'); btn.disabled = false; }
    }, {
      config_id: <?= json_encode($configId) ?>,
      response_type: 'code',
      override_default_response_type: true,
      extras: { setup: {}, featureType: 'whatsapp_business_app_onboarding', sessionInfoVersion: '3' }
    });
  });
})();
</script>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js"></script>
</body>
</html>
