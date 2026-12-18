<?php
/**
 * Backend del asistente con IA de studiocomplex.com.ar ("Complex").
 *
 * Recibe la conversación del widget (assets/js/sc-chat.js), consulta a Claude con la base de
 * conocimiento armada desde las páginas del sitio (chat-knowledge.php) y devuelve la respuesta.
 * Guarda cada conversación con datos en SQLite y, cuando el lead está completo o pide una
 * persona, lo carga en el panel (Solicitudes web) y avisa por email (y Telegram si se configura).
 *
 * Configuración y datos FUERA de public_html (ver docs/asistente-ia.md):
 *   ~/chatbot/config.php       claves y avisos
 *   ~/chatbot/chat.sqlite      conversaciones (se crea solo)
 *   ~/chatbot/conocimiento.txt base de conocimiento en caché (se crea sola)
 */
declare(strict_types=1);

const MAX_TURNS_PER_SESSION = 40;
const MAX_REQ_PER_IP_PER_MIN = 12;
const MAX_MSG_CHARS = 1500;
const MAX_HISTORY = 24;
const FALLBACK_REPLY = 'Ahora mismo no puedo responderte bien. Si querés, seguí directo con el equipo por WhatsApp y te contesta una persona.';
const LEAD_FIELDS = ['nombre', 'email', 'whatsapp', 'empresa', 'rubro', 'necesidad', 'situacion_actual', 'plazo', 'resumen'];

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function respond(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function clean($v, int $n = 200): string
{
    $s = preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/u', '', (string)($v ?? '')) ?? '';
    return mb_substr($s, 0, $n);
}

function handoff(string $text = 'Hola, vengo del asistente de la web de Studio Complex.', string $title = 'Te responde una persona del equipo. Ya va con el resumen de la charla.'): array
{
    return ['title' => $title, 'text' => $text];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['error' => 'method'], 405);

$home = getenv('HOME') ?: dirname($_SERVER['DOCUMENT_ROOT'] ?? __DIR__ . '/../..');
$dataDir = $home . '/chatbot';
$cfgFile = $dataDir . '/config.php';
if (!is_file($cfgFile)) respond(['reply' => FALLBACK_REPLY, 'quick_replies' => [], 'lead_status' => 'none', 'handoff' => handoff(), 'error' => true]);
$cfg = require $cfgFile;

// Solo pedidos desde el propio sitio.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowed = $cfg['allowed_origins'] ?? ['https://studiocomplex.com.ar', 'https://www.studiocomplex.com.ar'];
if ($origin !== '' && !in_array($origin, $allowed, true)) respond(['error' => 'origin'], 403);

$body = json_decode((string)file_get_contents('php://input', false, null, 0, 200000), true);
if (!is_array($body)) respond(['reply' => 'No pude leer tu mensaje. ¿Me lo escribís de nuevo?', 'quick_replies' => [], 'lead_status' => 'none', 'handoff' => null]);

$sessionId = preg_replace('/[^a-zA-Z0-9_-]/', '', clean($body['session_id'] ?? '', 64));
$messages = [];
foreach (array_slice(is_array($body['messages'] ?? null) ? $body['messages'] : [], -MAX_HISTORY) as $m) {
    if (!is_array($m) || !in_array($m['role'] ?? '', ['user', 'assistant'], true)) continue;
    $c = trim(clean($m['content'] ?? '', MAX_MSG_CHARS));
    if ($c !== '') $messages[] = ['role' => $m['role'], 'content' => $c];
}
while ($messages && $messages[0]['role'] !== 'user') array_shift($messages);
if (!$sessionId || !$messages || end($messages)['role'] !== 'user') {
    respond(['reply' => 'No pude leer tu mensaje. ¿Me lo escribís de nuevo?', 'quick_replies' => [], 'lead_status' => 'none', 'handoff' => null]);
}
$utm = is_array($body['utm'] ?? null) ? $body['utm'] : [];
$ctx = [
    'page' => clean($body['page'] ?? '', 300),
    'page_title' => clean($body['page_title'] ?? '', 200),
    'referrer' => clean($body['referrer'] ?? '', 500),
    'landing' => clean($body['landing'] ?? '', 300),
];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid'] as $k) {
    $ctx[$k] = clean($utm[$k] ?? '', 200);
}

/* ── Base de datos y límites ─────────────────────────── */
if (!is_dir($dataDir)) @mkdir($dataDir, 0700, true);
$db = new PDO('sqlite:' . $dataDir . '/chat.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec('PRAGMA busy_timeout = 3000');
$db->exec('CREATE TABLE IF NOT EXISTS rate (ip TEXT PRIMARY KEY, start INTEGER, n INTEGER)');
$db->exec('CREATE TABLE IF NOT EXISTS leads (
  session_id TEXT PRIMARY KEY, creado TEXT, actualizado TEXT, estado TEXT, nombre TEXT, email TEXT, whatsapp TEXT,
  empresa TEXT, rubro TEXT, necesidad TEXT, situacion_actual TEXT, plazo TEXT, resumen TEXT, intencion TEXT,
  utm_source TEXT, utm_medium TEXT, utm_campaign TEXT, utm_content TEXT, referrer TEXT, landing TEXT, pagina TEXT,
  turnos INTEGER, derivado_whatsapp TEXT, avisado_completo INTEGER DEFAULT 0, avisado_derivacion INTEGER DEFAULT 0,
  en_panel INTEGER DEFAULT 0, modelo TEXT, error TEXT, transcripcion TEXT)');

$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'sin-ip';
$now = time();
$db->prepare('DELETE FROM rate WHERE start < ?')->execute([$now - 60]);
$db->prepare('INSERT INTO rate (ip, start, n) VALUES (?, ?, 1) ON CONFLICT(ip) DO UPDATE SET n = n + 1')->execute([$ip, $now]);
$st = $db->prepare('SELECT n FROM rate WHERE ip = ?');
$st->execute([$ip]);
$turns = count(array_filter($messages, fn($m) => $m['role'] === 'user'));
if ((int)$st->fetchColumn() > MAX_REQ_PER_IP_PER_MIN || $turns > MAX_TURNS_PER_SESSION) {
    respond(['reply' => 'Ya charlamos bastante por acá. Para seguir, lo mejor es hablar directo con el equipo por WhatsApp.', 'quick_replies' => [], 'lead_status' => 'none', 'handoff' => handoff()]);
}

/* ── Pedido a Claude ─────────────────────────────────── */
$scKbRoot = dirname(__DIR__);
$scKbBase = rtrim($cfg['site_url'] ?? 'https://studiocomplex.com.ar', '/');
$scKbCache = $dataDir . '/conocimiento.txt';
try {
    $knowledge = require __DIR__ . '/chat-knowledge.php';
} catch (Throwable $e) {
    $knowledge = '';
}
if ($knowledge === '') $knowledge = 'No se pudo cargar la base de conocimiento. Respondé solo con lo que figura en estas instrucciones y ofrecé hablar con el equipo.';
$system = require __DIR__ . '/chat-prompt.php';

$str = ['type' => 'string'];
$schema = [
    'type' => 'object', 'additionalProperties' => false,
    'required' => ['reply', 'quick_replies', 'intent', 'lead', 'handoff', 'handoff_reason'],
    'properties' => [
        'reply' => $str,
        'quick_replies' => ['type' => 'array', 'items' => $str],
        'intent' => ['type' => 'string', 'enum' => ['informacion', 'web', 'tienda', 'seo', 'ads', 'automatizacion', 'precio', 'soporte', 'otro']],
        'lead' => [
            'type' => 'object', 'additionalProperties' => false,
            'required' => LEAD_FIELDS,
            'properties' => array_fill_keys(LEAD_FIELDS, $str),
        ],
        'handoff' => ['type' => 'boolean'],
        'handoff_reason' => $str,
    ],
];
$origen = $ctx['utm_source'] ?: ($ctx['referrer'] ?: 'directo');
$request = [
    'model' => $cfg['model'] ?? 'claude-haiku-5-5',
    'max_tokens' => 4000,
    'output_config' => ['effort' => 'low', 'format' => ['type' => 'json_schema', 'schema' => $schema]],
    'system' => [
        ['type' => 'text', 'text' => $system],
        ['type' => 'text', 'text' => "<base_de_conocimiento>\n" . $knowledge . "\n</base_de_conocimiento>", 'cache_control' => ['type' => 'ephemeral']],
        ['type' => 'text', 'text' => "Contexto de la visita (dato técnico, no lo menciones salvo que sirva): página actual {$ctx['page']}; título \"{$ctx['page_title']}\"; origen {$origen}."],
    ],
    'messages' => $messages,
    'metadata' => ['user_id' => $sessionId],
];
// Claude Haiku no tiene fallback del lado del servidor; Opus y Sonnet sí.
$useFallback = !str_contains($request['model'], 'haiku');
if ($useFallback) $request['fallbacks'] = 'default';

$res = null;
$error = '';
for ($try = 0; $try < 2 && $res === null; $try++) {
    $ch = curl_init($cfg['api_url'] ?? 'https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 40,
        CURLOPT_HTTPHEADER => array_merge([
            'content-type: application/json',
            'x-api-key: ' . ($cfg['anthropic_api_key'] ?? ''),
            'anthropic-version: 2026-10-21',
        ], $useFallback ? ['anthropic-beta: server-side-fallback-2026-07-01'] : []),
        CURLOPT_POSTFIELDS => json_encode($request, JSON_UNESCAPED_UNICODE),
    ]);
    $raw = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);
    $json = is_string($raw) ? json_decode($raw, true) : null;
    if ($code === 200 && is_array($json)) { $res = $json; break; }
    $error = $curlErr ?: ('HTTP ' . $code . ' ' . mb_substr((string)($json['error']['message'] ?? ''), 0, 200));
    if (!in_array($code, [0, 429, 500, 502, 503, 529], true)) break;
    usleep(1200000);
}

$out = null;
if ($res) {
    if (($res['stop_reason'] ?? '') === 'refusal') $error = 'refusal';
    elseif (($res['stop_reason'] ?? '') === 'max_tokens') $error = 'max_tokens';
    else {
        $text = '';
        foreach ($res['content'] ?? [] as $b) if (($b['type'] ?? '') === 'text') $text .= $b['text'];
        $out = json_decode($text, true);
        if (!is_array($out)) { $out = null; $error = 'json_parse'; }
        else $error = '';
    }
}

/* ── Respuesta al widget ─────────────────────────────── */
$s = fn($v) => trim((string)($v ?? ''));
$lead = is_array($out['lead'] ?? null) ? $out['lead'] : [];
$L = array_map($s, array_merge(array_fill_keys(LEAD_FIELDS, ''), array_intersect_key($lead, array_flip(LEAD_FIELDS))));
$hasContact = $L['email'] !== '' || $L['whatsapp'] !== '';
$leadStatus = ($hasContact && $L['nombre'] !== '' && $L['necesidad'] !== '') ? 'complete'
    : (($hasContact || $L['necesidad'] !== '' || $L['nombre'] !== '') ? 'partial' : 'none');
$wantsHandoff = !empty($out['handoff']) || $error !== '';
$waText = mb_substr(implode(' ', array_filter([
    'Hola, vengo del asistente de la web de Studio Complex.',
    $L['nombre'] !== '' ? 'Soy ' . $L['nombre'] . ($L['empresa'] !== '' ? ' de ' . $L['empresa'] : '') . '.' : '',
    $L['resumen'],
])), 0, 700);
$reply = $out ? (mb_substr($s($out['reply'] ?? ''), 0, 2000) ?: FALLBACK_REPLY) : FALLBACK_REPLY;
$quick = $out && is_array($out['quick_replies'] ?? null) ? array_slice(array_values(array_filter(array_map($s, $out['quick_replies']))), 0, 3) : [];

$response = [
    'reply' => $reply,
    'quick_replies' => $quick,
    'lead_status' => $leadStatus,
    'handoff' => $wantsHandoff ? handoff($waText) : null,
];
if ($error !== '') $response['error'] = true;

// Responder ya; guardar y avisar después.
ignore_user_abort(true);
$payload = json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
header('Content-Length: ' . strlen($payload));
echo $payload;
if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
else { @ob_flush(); flush(); }

/* ── Guardar conversación ────────────────────────────── */
if ($leadStatus === 'none' && $error === '') exit;

$transcript = '';
foreach (array_merge($messages, [['role' => 'assistant', 'content' => $reply]]) as $m) {
    $transcript .= ($m['role'] === 'user' ? 'Visitante: ' : 'Asistente: ') . $m['content'] . "\n";
}
$prev = $db->prepare('SELECT avisado_completo, avisado_derivacion, en_panel FROM leads WHERE session_id = ?');
$prev->execute([$sessionId]);
$flags = $prev->fetch(PDO::FETCH_ASSOC) ?: ['avisado_completo' => 0, 'avisado_derivacion' => 0, 'en_panel' => 0];

$notify = '';
if ($leadStatus === 'complete' && !$flags['avisado_completo']) { $notify = 'Lead completo'; $flags['avisado_completo'] = 1; }
elseif (!empty($out['handoff']) && !$flags['avisado_derivacion'] && !$flags['avisado_completo'] && $leadStatus !== 'none') { $notify = 'Pide hablar con el equipo'; $flags['avisado_derivacion'] = 1; }

/* Solicitud en el panel (Solicitudes web → CRM de ventas), una sola vez por conversación y solo con contacto. */
if ($notify !== '' && $hasContact && !$flags['en_panel']) {
    $panelCfgFile = dirname(__DIR__) . '/assets/mail/panel-config.php';
    $pcfg = is_file($panelCfgFile) ? include $panelCfgFile : [];
    $purl = is_array($pcfg) ? trim((string)($pcfg['solicitudes_url'] ?? '')) : '';
    if ($purl === '' && is_array($pcfg)) $purl = (string)preg_replace('#/ndg/v1/interacciones\b#', '/ndg/v1/solicitudes', trim((string)($pcfg['url'] ?? '')));
    $psecret = is_array($pcfg) ? trim((string)($pcfg['secret'] ?? '')) : '';
    if ($purl !== '' && $psecret !== '' && str_contains($purl, '/ndg/v1/solicitudes')) {
        $origenPanel = array_filter(array_intersect_key($ctx, array_flip(['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'])));
        $pbody = json_encode([
            'nombre' => $L['nombre'] ?: 'Sin nombre (chat web)',
            'email' => filter_var($L['email'], FILTER_VALIDATE_EMAIL) ? $L['email'] : '',
            'telefono' => $L['whatsapp'],
            'plan' => 'contacto',
            'plan_nombre' => 'Asistente con IA de la web',
            'motivo' => mb_substr(trim('Chat web: ' . ($L['necesidad'] ?: $L['resumen'])), 0, 200),
            'pagina' => $ctx['page'],
            'origen' => $origenPanel,
        ], JSON_UNESCAPED_UNICODE);
        $ch = curl_init($purl);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $pbody, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-Ndg-Firma: ' . hash_hmac('sha256', $pbody, $psecret)]]);
        $pres = json_decode((string)curl_exec($ch), true);
        $pcode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($pcode >= 200 && $pcode < 300 && !empty($pres['ok'])) $flags['en_panel'] = 1;
        else error_log('api/chat.php: el panel no guardó la solicitud del chat (HTTP ' . $pcode . ')');
    }
}

$row = array_merge(['session_id' => $sessionId, 'creado' => date('c'), 'actualizado' => date('c'), 'estado' => $leadStatus], $L, [
    'intencion' => $out ? $s($out['intent'] ?? '') : '',
    'utm_source' => $ctx['utm_source'], 'utm_medium' => $ctx['utm_medium'], 'utm_campaign' => $ctx['utm_campaign'], 'utm_content' => $ctx['utm_content'],
    'referrer' => $ctx['referrer'], 'landing' => $ctx['landing'], 'pagina' => $ctx['page'],
    'turnos' => $turns, 'derivado_whatsapp' => $wantsHandoff ? 'si' : 'no',
    'avisado_completo' => $flags['avisado_completo'], 'avisado_derivacion' => $flags['avisado_derivacion'], 'en_panel' => $flags['en_panel'],
    'modelo' => (string)($res['model'] ?? ''), 'error' => $error, 'transcripcion' => mb_substr($transcript, 0, 45000),
]);
$cols = array_keys($row);
$updates = implode(', ', array_map(fn($c) => "$c = excluded.$c", array_diff($cols, ['session_id', 'creado'])));
$db->prepare('INSERT INTO leads (' . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ")
  ON CONFLICT(session_id) DO UPDATE SET $updates")->execute(array_values($row));

/* ── Avisos ──────────────────────────────────────────── */
if ($notify === '') exit;

$lines = [
    "🤖 $notify (asistente de studiocomplex.com.ar)",
    ($L['nombre'] ?: 'Sin nombre') . ($L['empresa'] ? ' · ' . $L['empresa'] : '') . ($L['rubro'] ? ' · ' . $L['rubro'] : ''),
    '📧 ' . ($L['email'] ?: '-') . ' · 📱 ' . ($L['whatsapp'] ?: '-'),
    'Necesita: ' . ($L['necesidad'] ?: '-'),
    'Hoy tiene: ' . ($L['situacion_actual'] ?: '-') . ' · Plazo: ' . ($L['plazo'] ?: '-'),
    'Resumen: ' . $L['resumen'],
    'Origen: ' . trim($origen . ' ' . $ctx['utm_campaign']) . ' · Página: ' . $ctx['page'],
    'Panel: ' . ($flags['en_panel'] ? 'cargado en Solicitudes web' : 'no se cargó (revisar)'),
];
$msg = implode("\n", $lines);

// WhatsApp al celular de Chiqui con CallMeBot (gratis, solo a su propio número). Clave en config.php, nunca en el repo.
if (!empty($cfg['callmebot_phone']) && !empty($cfg['callmebot_apikey'])) {
    $waMsg = $msg . "\n\n" . mb_substr($transcript, -1500);
    $ch = curl_init('https://api.callmebot.com/whatsapp.php?' . http_build_query([
        'phone' => $cfg['callmebot_phone'], 'text' => mb_substr($waMsg, 0, 3500), 'apikey' => $cfg['callmebot_apikey'],
    ]));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15]);
    curl_exec($ch);
    $waCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($waCode !== 200) error_log('api/chat.php: CallMeBot no mandó el aviso (HTTP ' . $waCode . ')');
}
if (!empty($cfg['telegram_bot_token']) && !empty($cfg['telegram_chat_id'])) {
    $ch = curl_init('https://api.telegram.org/bot' . $cfg['telegram_bot_token'] . '/sendMessage');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
        CURLOPT_POSTFIELDS => ['chat_id' => $cfg['telegram_chat_id'], 'text' => $msg]]);
    curl_exec($ch);
    curl_close($ch);
}
if (!empty($cfg['notify_email'])) {
    $subject = '=?UTF-8?B?' . base64_encode("Chat web: $notify" . ($L['nombre'] ? ' - ' . $L['nombre'] : '')) . '?=';
    $from = $cfg['mail_from'] ?? 'no-reply@studiocomplex.com.ar';
    $headers = "From: Asistente web <{$from}>\r\nContent-Type: text/plain; charset=UTF-8";
    if ($L['email'] !== '' && filter_var($L['email'], FILTER_VALIDATE_EMAIL)) $headers .= "\r\nReply-To: {$L['email']}";
    @mail($cfg['notify_email'], $subject, $msg . "\n\n--- Conversación ---\n" . $transcript, $headers);
}
