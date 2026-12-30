<?php
/**
 * Recibe el quiz de ventas (quiz-ventas.html).
 *   evento "inicio" | "fin" | "whatsapp": contador anónimo por día, sin cookies ni IP guardada.
 *   evento "contacto": nombre, WhatsApp, email (el panel lo exige) y respuestas. Se guarda en ~/chatbot/quiz.sqlite, entra a
 *   Solicitudes web del panel (que crea el lead en el CRM) y avisa por Telegram y por mail.
 * Usa la configuración que ya existe en el servidor: ~/chatbot/config.php y assets/mail/panel-config.php.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function quiz_responder(int $code, array $data): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function quiz_limpio($v, int $max): string
{
    $s = is_scalar($v) ? strip_tags((string) $v) : '';
    return mb_substr(trim((string) preg_replace('/[\s\x00-\x1F\x7F]+/u', ' ', $s)), 0, $max);
}

/** Límite por hora y por visitante, sin guardar la IP: queda un hash con sal diaria. */
function quiz_limite_ok(string $tipo, int $max): bool
{
    $file = sys_get_temp_dir() . '/sc-quiz-' . md5(($_SERVER['REMOTE_ADDR'] ?? '') . date('Y-m-d') . __FILE__ . $tipo);
    $d = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
    if (!is_array($d) || ($d['t'] ?? 0) < time() - 3600) $d = ['t' => time(), 'n' => 0];
    $d['n']++;
    @file_put_contents($file, json_encode($d), LOCK_EX);
    return $d['n'] <= $max;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') quiz_responder(405, ['ok' => false]);

$home = getenv('HOME') ?: dirname(__DIR__, 2);
$dir = $home . '/chatbot';
$cfg = is_file($dir . '/config.php') ? require $dir . '/config.php' : [];
if (!is_array($cfg)) $cfg = [];
$permitidos = $cfg['allowed_origins'] ?? ['https://studiocomplex.com.ar', 'https://www.studiocomplex.com.ar'];
if (!in_array($_SERVER['HTTP_ORIGIN'] ?? '', $permitidos, true)) quiz_responder(403, ['ok' => false]);

$in = json_decode((string) file_get_contents('php://input', false, null, 0, 10000), true);
if (!is_array($in)) quiz_responder(400, ['ok' => false]);
$evento = $in['evento'] ?? '';
if (!in_array($evento, ['inicio', 'fin', 'whatsapp', 'contacto'], true)) quiz_responder(400, ['ok' => false]);
if (!quiz_limite_ok($evento === 'contacto' ? 'contacto' : 'evento', $evento === 'contacto' ? 8 : 60)) quiz_responder(429, ['ok' => false]);

$utm = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid'] as $k) {
    $v = quiz_limpio($in['utm'][$k] ?? '', 200);
    if ($v !== '') $utm[$k] = $v;
}

$db = null;
try {
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    $db = new PDO('sqlite:' . $dir . '/quiz.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('PRAGMA busy_timeout = 3000');
    $db->exec('CREATE TABLE IF NOT EXISTS eventos (dia TEXT, evento TEXT, campania TEXT, n INTEGER, PRIMARY KEY (dia, evento, campania))');
    $db->exec('CREATE TABLE IF NOT EXISTS contactos (id TEXT PRIMARY KEY, creado TEXT, nombre TEXT, whatsapp TEXT, email TEXT, temperatura TEXT, problema TEXT, respuestas TEXT, utm TEXT, en_panel INTEGER DEFAULT 0)');
} catch (Throwable $e) {
    error_log('api/quiz.php: sin base (' . $e->getMessage() . ')');
    $db = null;
}
function quiz_contar(?PDO $db, string $evento, string $campania): void
{
    if (!$db) return;
    try {
        $db->prepare('INSERT INTO eventos VALUES (?, ?, ?, 1) ON CONFLICT(dia, evento, campania) DO UPDATE SET n = n + 1')
            ->execute([date('Y-m-d'), $evento, $campania]);
    } catch (Throwable $e) {
        error_log('api/quiz.php: no contó el evento');
    }
}
$campania = $utm['utm_campaign'] ?? '';
if ($evento !== 'contacto') {
    quiz_contar($db, $evento, $campania);
    quiz_responder(200, ['ok' => true]);
}

/* ── Contacto ── */
// Trampa para bots: campo oculto lleno o quiz completo en menos de 4 segundos. Se simula que salió bien.
if (quiz_limpio($in['web'] ?? '', 100) !== '' || (int) ($in['t'] ?? 0) < 4000) quiz_responder(200, ['ok' => true]);

$id = preg_match('/^[a-f0-9]{24}$/', (string) ($in['id'] ?? '')) ? $in['id'] : '';
$nombre = quiz_limpio($in['nombre'] ?? '', 80);
$whatsapp = quiz_limpio($in['whatsapp'] ?? '', 30);
$email = filter_var(quiz_limpio($in['email'] ?? '', 120), FILTER_VALIDATE_EMAIL) ?: '';
$digitos = strlen((string) preg_replace('/\D/', '', $whatsapp));
if ($id === '' || $email === '' || mb_strlen($nombre) < 2 || $digitos < 8 || $digitos > 15 || ($in['acepto'] ?? false) !== true) {
    quiz_responder(422, ['ok' => false]);
}
$temp = in_array($in['temperatura'] ?? '', ['caliente', 'tibio', 'frio'], true) ? $in['temperatura'] : 'tibio';
$problema = quiz_limpio($in['problema'] ?? '', 120);
$resp = [];
foreach (array_slice(is_array($in['respuestas'] ?? null) ? $in['respuestas'] : [], 0, 8) as $r) {
    if (is_array($r)) $resp[] = quiz_limpio($r[0] ?? '', 120) . ' ' . quiz_limpio($r[1] ?? '', 120);
}
$detalle = implode("\n", $resp);
$rubro = quiz_limpio($in['respuestas'][0][1] ?? '', 60);

$guardado = false;
if ($db) {
    try {
        $st = $db->prepare('INSERT OR IGNORE INTO contactos (id, creado, nombre, whatsapp, email, temperatura, problema, respuestas, utm) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $st->execute([$id, date('c'), $nombre, $whatsapp, $email, $temp, $problema, $detalle, json_encode($utm, JSON_UNESCAPED_UNICODE)]);
        if ($st->rowCount() === 0) quiz_responder(200, ['ok' => true]); // reenvío del mismo quiz: ya se avisó
        $guardado = true;
        quiz_contar($db, 'contacto', $campania);
    } catch (Throwable $e) {
        error_log('api/quiz.php: no guardó el contacto (' . $e->getMessage() . ')');
    }
}

function quiz_post(string $url, $body, array $headers = []): array
{
    if (!function_exists('curl_init')) return [0, null];
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 8, CURLOPT_HTTPHEADER => $headers]);
    $res = json_decode((string) curl_exec($ch), true);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    return [$code, $res];
}

$pf = dirname(__DIR__) . '/assets/mail/panel-config.php';
$pcfg = is_file($pf) ? include $pf : [];
$url = is_array($pcfg) ? trim((string) ($pcfg['solicitudes_url'] ?? '')) : '';
if ($url === '' && is_array($pcfg)) $url = (string) preg_replace('#/ndg/v1/interacciones\b#', '/ndg/v1/solicitudes', trim((string) ($pcfg['url'] ?? '')));
$secreto = is_array($pcfg) ? trim((string) ($pcfg['secret'] ?? '')) : '';
$enPanel = false;
if ($secreto !== '' && str_contains($url, '/ndg/v1/solicitudes')) {
    $body = json_encode(['nombre' => $nombre, 'email' => $email, 'telefono' => $whatsapp, 'plan' => 'contacto',
        'plan_nombre' => 'Quiz de ventas', 'motivo' => mb_substr("Quiz ($temp): $problema. Rubro: $rubro", 0, 200),
        'pagina' => '/quiz-ventas.html', 'origen' => (object) $utm], JSON_UNESCAPED_UNICODE);
    [$code, $res] = quiz_post($url, $body, ['Content-Type: application/json', 'X-Ndg-Firma: ' . hash_hmac('sha256', $body, $secreto)]);
    $enPanel = $code >= 200 && $code < 300 && !empty($res['ok']);
    if (!$enPanel) error_log("api/quiz.php: el panel no guardó el contacto (HTTP $code)");
}
if ($enPanel && $db) $db->prepare('UPDATE contactos SET en_panel = 1 WHERE id = ?')->execute([$id]);

$hoy = '';
if ($db) {
    $n = $db->query("SELECT evento, SUM(n) FROM eventos WHERE dia = '" . date('Y-m-d') . "' GROUP BY evento")->fetchAll(PDO::FETCH_KEY_PAIR);
    $hoy = 'Hoy: ' . (int) ($n['inicio'] ?? 0) . ' empezaron, ' . (int) ($n['fin'] ?? 0) . ' terminaron, ' . (int) ($n['contacto'] ?? 0) . ' dejaron su contacto.';
}
$msg = 'Quiz de ventas: contacto ' . ($temp === 'frio' ? 'frío' : $temp) . "\n$nombre · $whatsapp · $email\nProblema: $problema\n\n$detalle\n\n"
    . 'Origen: ' . ($utm ? implode(' / ', $utm) : 'directo') . "\nPanel: " . ($enPanel ? 'cargado en Solicitudes web' : 'NO se cargó, cargarlo a mano') . "\n$hoy";

$avisado = false;
if (!empty($cfg['telegram_bot_token']) && !empty($cfg['telegram_chat_id'])) {
    [$code] = quiz_post('https://api.telegram.org/bot' . $cfg['telegram_bot_token'] . '/sendMessage', ['chat_id' => $cfg['telegram_chat_id'], 'text' => $msg]);
    $avisado = $code === 200;
}
try {
    require_once dirname(__DIR__) . '/assets/mail/sc-mail.php';
    sc_enviar_mail($cfg['notify_email'] ?? 'hola@studiocomplex.com.ar', "Quiz de ventas ($temp) - $nombre", $msg, ['reply_to' => $email, 'reply_name' => $nombre]);
    $avisado = true;
} catch (Throwable $e) {
    error_log('api/quiz.php: no salió el mail (' . $e->getMessage() . ')');
}
$ok = $guardado || $enPanel || $avisado;
quiz_responder($ok ? 200 : 502, ['ok' => $ok]);
