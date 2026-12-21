<?php
/**
 * Asistente "Complex" por WhatsApp (API oficial de Meta, Cloud API en modo coexistencia).
 *
 * Meta llama a este archivo (webhook) cada vez que entra un mensaje al número de Studio Complex.
 * El número sigue en la app de WhatsApp Business del celular: lo que contesta una persona desde la
 * app llega acá como "eco" (smb_message_echoes) y el bot se calla con ese contacto.
 *
 * Seguridad:
 *  - Se verifica la firma X-Hub-Signature-256 con el secreto de la app de Meta.
 *  - Solo responde a quien escribió primero (ventana de 24 h de Meta): nunca inicia conversaciones.
 *  - Modo en ~/chatbot/config.php: 'off' (no responde), 'prueba' (solo números de wa_numeros_prueba)
 *    o 'activo'. Arranca en 'off'.
 *  - Si una persona del equipo contestó desde la app, el bot no responde a ese contacto por
 *    wa_pausa_horas (por defecto 72 h).
 *  - Nada de grupos (la API no los recibe) ni mensajes promocionales.
 *
 * Claves en ~/chatbot/config.php (nunca en el repo): wa_app_secret, wa_verify_token, wa_modo,
 * wa_numeros_prueba, wa_pausa_horas, wa_graph_version. El token del negocio y el phone_number_id
 * los guarda wa-conectar.php en ~/chatbot/whatsapp.php al conectar el número.
 */
declare(strict_types=1);

const WA_MAX_HISTORY = 24;
const WA_MAX_CHARS = 1500;
const WA_MAX_TURNS_DAY = 40;

$home = getenv('HOME') ?: dirname($_SERVER['DOCUMENT_ROOT'] ?? __DIR__ . '/../..');
$dataDir = $home . '/chatbot';
$cfg = is_file($dataDir . '/config.php') ? require $dataDir . '/config.php' : [];
$wa = is_file($dataDir . '/whatsapp.php') ? require $dataDir . '/whatsapp.php' : [];

/* ── Verificación del webhook (Meta hace un GET al configurarlo) ── */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    $token = (string)($cfg['wa_verify_token'] ?? '');
    if ($token !== '' && ($_GET['hub_mode'] ?? '') === 'subscribe' && hash_equals($token, (string)($_GET['hub_verify_token'] ?? ''))) {
        header('Content-Type: text/plain');
        echo preg_replace('/[^0-9A-Za-z_-]/', '', (string)($_GET['hub_challenge'] ?? ''));
        exit;
    }
    http_response_code(403);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); exit; }

/* ── Firma de Meta ── */
$raw = (string)file_get_contents('php://input', false, null, 0, 500000);
$secret = (string)($cfg['wa_app_secret'] ?? '');
$sig = (string)($_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '');
if ($secret === '' || !hash_equals('sha256=' . hash_hmac('sha256', $raw, $secret), $sig)) {
    http_response_code(401);
    exit;
}

// Meta quiere un 200 rápido; el resto se procesa después de cortar la conexión.
ignore_user_abort(true);
http_response_code(200);
header('Content-Length: 2');
echo 'ok';
if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
else { @ob_flush(); flush(); }

$body = json_decode($raw, true);
if (!is_array($body) || ($body['object'] ?? '') !== 'whatsapp_business_account') exit;

/* ── Base de datos ── */
if (!is_dir($dataDir)) @mkdir($dataDir, 0700, true);
$db = new PDO('sqlite:' . $dataDir . '/chat.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec('PRAGMA busy_timeout = 5000');
$db->exec('CREATE TABLE IF NOT EXISTS wa_msgs (id INTEGER PRIMARY KEY AUTOINCREMENT, wa_id TEXT, rol TEXT, texto TEXT, ts INTEGER)');
$db->exec('CREATE INDEX IF NOT EXISTS wa_msgs_wa ON wa_msgs (wa_id, ts)');
$db->exec('CREATE TABLE IF NOT EXISTS wa_seen (msg_id TEXT PRIMARY KEY, ts INTEGER)');
$db->exec('CREATE TABLE IF NOT EXISTS wa_contactos (wa_id TEXT PRIMARY KEY, nombre TEXT, pausa_hasta INTEGER DEFAULT 0,
  avisado INTEGER DEFAULT 0, estado TEXT, actualizado TEXT)');
$db->prepare('DELETE FROM wa_seen WHERE ts < ?')->execute([time() - 7 * 86400]);

$modo = (string)($cfg['wa_modo'] ?? 'off');
$pausaHoras = (int)($cfg['wa_pausa_horas'] ?? 72);
$prueba = array_map(fn($n) => preg_replace('/\D/', '', (string)$n), (array)($cfg['wa_numeros_prueba'] ?? []));
$miNumeroId = (string)($wa['phone_number_id'] ?? '');

$guardar = function (string $waId, string $rol, string $texto) use ($db): void {
    $db->prepare('INSERT INTO wa_msgs (wa_id, rol, texto, ts) VALUES (?, ?, ?, ?)')->execute([$waId, $rol, mb_substr($texto, 0, WA_MAX_CHARS), time()]);
};
$contacto = function (string $waId) use ($db): array {
    $st = $db->prepare('SELECT * FROM wa_contactos WHERE wa_id = ?');
    $st->execute([$waId]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: ['wa_id' => $waId, 'nombre' => '', 'pausa_hasta' => 0, 'avisado' => 0, 'estado' => ''];
};
$guardarContacto = function (array $c) use ($db): void {
    $db->prepare('INSERT INTO wa_contactos (wa_id, nombre, pausa_hasta, avisado, estado, actualizado) VALUES (?, ?, ?, ?, ?, ?)
      ON CONFLICT(wa_id) DO UPDATE SET nombre = excluded.nombre, pausa_hasta = excluded.pausa_hasta, avisado = excluded.avisado,
      estado = excluded.estado, actualizado = excluded.actualizado')
        ->execute([$c['wa_id'], $c['nombre'], (int)$c['pausa_hasta'], (int)$c['avisado'], $c['estado'], date('c')]);
};

$pendientes = []; // wa_id => ['nombre' => ..., 'msg_id' => ...] a responder en este pedido

foreach ((array)($body['entry'] ?? []) as $entry) {
    foreach ((array)($entry['changes'] ?? []) as $change) {
        $field = (string)($change['field'] ?? '');
        $v = (array)($change['value'] ?? []);
        if ($miNumeroId !== '' && ($v['metadata']['phone_number_id'] ?? $miNumeroId) !== $miNumeroId) continue;

        // Lo que contesta una persona desde la app del celular: el bot se calla con ese contacto.
        if ($field === 'smb_message_echoes') {
            foreach ((array)($v['message_echoes'] ?? []) as $e) {
                $to = preg_replace('/\D/', '', (string)($e['to'] ?? ''));
                if ($to === '') continue;
                $c = $contacto($to);
                $c['pausa_hasta'] = time() + $pausaHoras * 3600;
                $c['estado'] = 'atiende una persona';
                $guardarContacto($c);
                $txt = (string)($e['text']['body'] ?? '');
                if ($txt !== '') $guardar($to, 'equipo', $txt);
                unset($pendientes[$to]);
            }
            continue;
        }
        if ($field !== 'messages') continue;

        $nombres = [];
        foreach ((array)($v['contacts'] ?? []) as $ct) $nombres[(string)($ct['wa_id'] ?? '')] = (string)($ct['profile']['name'] ?? '');

        foreach ((array)($v['messages'] ?? []) as $m) {
            $id = (string)($m['id'] ?? '');
            $from = preg_replace('/\D/', '', (string)($m['from'] ?? ''));
            if ($id === '' || $from === '') continue;
            $ins = $db->prepare('INSERT OR IGNORE INTO wa_seen (msg_id, ts) VALUES (?, ?)');
            $ins->execute([$id, time()]);
            if ($ins->rowCount() === 0) continue; // reintento de Meta: ya procesado
            if ((int)($m['timestamp'] ?? time()) < time() - 600) continue; // mensajes viejos (historial): no se responden

            $tipo = (string)($m['type'] ?? '');
            if ($tipo === 'text') $texto = (string)($m['text']['body'] ?? '');
            elseif ($tipo === 'button') $texto = (string)($m['button']['text'] ?? '');
            elseif ($tipo === 'interactive') $texto = (string)($m['interactive']['button_reply']['title'] ?? $m['interactive']['list_reply']['title'] ?? '');
            else $texto = '[El cliente mandó un ' . $tipo . ' que el asistente no puede ver]';
            if (trim($texto) === '') continue;

            $guardar($from, 'cliente', $texto);
            $pendientes[$from] = ['nombre' => $nombres[$from] ?? '', 'msg_id' => $id, 'tipo' => $tipo];
        }
    }
}

if (!$pendientes || $modo === 'off' || empty($wa['token']) || $miNumeroId === '') exit;

/* ── Claude: misma base de conocimiento y prompt que el chat de la web ── */
$scKbRoot = dirname(__DIR__);
$scKbBase = rtrim($cfg['site_url'] ?? 'https://studiocomplex.com.ar', '/');
$scKbCache = $dataDir . '/conocimiento.txt';
try { $knowledge = require __DIR__ . '/chat-knowledge.php'; } catch (Throwable $e) { $knowledge = ''; }
if ($knowledge === '') exit; // sin base de conocimiento no respondemos: que conteste una persona
$system = require __DIR__ . '/chat-prompt.php';
$canal = <<<'TXT'
## Canal: WhatsApp
Esta charla NO es en la web: es por WhatsApp, en el número de Studio Complex. Ajustes:
- Mensajes cortos, como en WhatsApp (1 a 3 oraciones). Sin markdown: nada de **negrita** ni [texto](url); si pasás un enlace, va la URL completa sola.
- No ofrezcas "seguir por WhatsApp": ya están en WhatsApp. Cuando haga falta una persona, decí que alguien del equipo le contesta por este mismo chat a la brevedad, y marcá handoff en true.
- El número de WhatsApp del contacto ya lo tenemos: no se lo pidas. Completá lead.whatsapp con "este chat".
- Si el mensaje es personal, de un proveedor, de un cliente actual con un tema en curso, o no tiene que ver con los servicios, no lo atiendas vos: respondé que le pasás el mensaje al equipo y marcá handoff en true.
- Si te mandan audio, foto, video o archivo, decí que no lo podés ver y que una persona del equipo lo revisa; marcá handoff en true.
- quick_replies se ignoran en este canal: dejalas vacías.
TXT;

$str = ['type' => 'string'];
$leadFields = ['nombre', 'email', 'whatsapp', 'empresa', 'rubro', 'necesidad', 'situacion_actual', 'plazo', 'resumen'];
$schema = [
    'type' => 'object', 'additionalProperties' => false,
    'required' => ['reply', 'quick_replies', 'intent', 'lead', 'handoff', 'handoff_reason'],
    'properties' => [
        'reply' => $str,
        'quick_replies' => ['type' => 'array', 'items' => $str],
        'intent' => ['type' => 'string', 'enum' => ['informacion', 'web', 'tienda', 'seo', 'ads', 'automatizacion', 'precio', 'soporte', 'otro']],
        'lead' => ['type' => 'object', 'additionalProperties' => false, 'required' => $leadFields, 'properties' => array_fill_keys($leadFields, $str)],
        'handoff' => ['type' => 'boolean'],
        'handoff_reason' => $str,
    ],
];
$graph = rtrim((string)($cfg['wa_graph_url'] ?? 'https://graph.facebook.com'), '/') . '/' . ($cfg['wa_graph_version'] ?? 'v24.0') . '/' . $miNumeroId . '/messages';

$enviar = function (array $payload) use ($graph, $wa): bool {
    $ch = curl_init($graph);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $wa['token']],
        CURLOPT_POSTFIELDS => json_encode(['messaging_product' => 'whatsapp'] + $payload, JSON_UNESCAPED_UNICODE)]);
    $res = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200) error_log('api/whatsapp.php: Meta no aceptó el envío (HTTP ' . $code . ') ' . mb_substr((string)$res, 0, 300));
    return $code === 200;
};

foreach ($pendientes as $waId => $p) {
    if ($modo === 'prueba' && !in_array((string)$waId, $prueba, true)) continue;
    $c = $contacto((string)$waId);
    if ($p['nombre'] !== '') $c['nombre'] = $p['nombre'];
    if ((int)$c['pausa_hasta'] > time()) { $guardarContacto($c); continue; } // atiende una persona

    $st = $db->prepare('SELECT COUNT(*) FROM wa_msgs WHERE wa_id = ? AND rol = ? AND ts > ?');
    $st->execute([$waId, 'asistente', time() - 86400]);
    if ((int)$st->fetchColumn() >= WA_MAX_TURNS_DAY) continue;

    // Historial de las últimas 24 h (el eco del equipo cuenta como respuesta del asistente para darle contexto).
    $st = $db->prepare('SELECT rol, texto FROM wa_msgs WHERE wa_id = ? AND ts > ? ORDER BY id DESC LIMIT ' . WA_MAX_HISTORY);
    $st->execute([$waId, time() - 86400]);
    $messages = [];
    foreach (array_reverse($st->fetchAll(PDO::FETCH_ASSOC)) as $r) {
        $role = $r['rol'] === 'cliente' ? 'user' : 'assistant';
        $txt = ($r['rol'] === 'equipo' ? '[Respondió una persona del equipo] ' : '') . $r['texto'];
        if ($messages && end($messages)['role'] === $role) $messages[count($messages) - 1]['content'] .= "\n" . $txt;
        else $messages[] = ['role' => $role, 'content' => $txt];
    }
    while ($messages && $messages[0]['role'] !== 'user') array_shift($messages);
    if (!$messages || end($messages)['role'] !== 'user') continue;

    $request = [
        'model' => $cfg['model'] ?? 'claude-haiku-5-5',
        'max_tokens' => 4000,
        'output_config' => ['effort' => 'low', 'format' => ['type' => 'json_schema', 'schema' => $schema]],
        'system' => [
            ['type' => 'text', 'text' => $system],
            ['type' => 'text', 'text' => "<base_de_conocimiento>\n" . $knowledge . "\n</base_de_conocimiento>", 'cache_control' => ['type' => 'ephemeral']],
            ['type' => 'text', 'text' => $canal . "\nNombre del perfil de WhatsApp (puede no ser el real): " . ($c['nombre'] ?: 'sin nombre') . '.'],
        ],
        'messages' => $messages,
        'metadata' => ['user_id' => 'wa-' . substr(hash('sha256', (string)$waId), 0, 24)],
    ];
    $out = null;
    for ($try = 0; $try < 2 && $out === null; $try++) {
        $ch = curl_init($cfg['api_url'] ?? 'https://api.anthropic.com/v1/messages');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 40,
            CURLOPT_HTTPHEADER => ['content-type: application/json', 'x-api-key: ' . ($cfg['anthropic_api_key'] ?? ''), 'anthropic-version: 2026-10-21'],
            CURLOPT_POSTFIELDS => json_encode($request, JSON_UNESCAPED_UNICODE)]);
        $res = json_decode((string)curl_exec($ch), true);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code === 200 && is_array($res) && !in_array($res['stop_reason'] ?? '', ['refusal', 'max_tokens'], true)) {
            $text = '';
            foreach ($res['content'] ?? [] as $b) if (($b['type'] ?? '') === 'text') $text .= $b['text'];
            $j = json_decode($text, true);
            if (is_array($j)) $out = $j;
            break;
        }
        if (!in_array($code, [0, 429, 500, 502, 503, 529], true)) break;
        usleep(1200000);
    }
    if ($out === null) { // si Claude falla, no se contesta nada: que responda una persona
        $c['estado'] = 'error del asistente';
        $guardarContacto($c);
        continue;
    }

    // Si mientras pensaba contestó una persona desde la app, no mandamos nada.
    $c2 = $contacto((string)$waId);
    if ((int)$c2['pausa_hasta'] > time()) continue;

    $reply = trim(strip_tags((string)($out['reply'] ?? '')));
    $reply = preg_replace('/\[([^\]]+)\]\((https?:[^)]+)\)/', '$1: $2', $reply);
    $reply = str_replace('**', '*', $reply);
    $reply = mb_substr($reply, 0, 1500);
    if ($reply === '') continue;

    $enviar(['status' => 'read', 'message_id' => $p['msg_id']]);
    if (!$enviar(['recipient_type' => 'individual', 'to' => (string)$waId, 'type' => 'text', 'text' => ['preview_url' => false, 'body' => $reply]])) continue;
    $guardar((string)$waId, 'asistente', $reply);

    /* Aviso al equipo cuando pide una persona o el lead está completo (una vez por contacto). */
    $L = array_map(fn($x) => trim((string)$x), array_merge(array_fill_keys($leadFields, ''), (array)($out['lead'] ?? [])));
    $completo = $L['nombre'] !== '' && $L['necesidad'] !== '';
    $c['estado'] = !empty($out['handoff']) ? 'pide una persona' : ($completo ? 'lead completo' : 'charlando');
    if (!empty($out['handoff'])) $c['pausa_hasta'] = time() + $pausaHoras * 3600; // le deja la charla al equipo
    if ((!empty($out['handoff']) || $completo) && !(int)$c['avisado']) {
        $c['avisado'] = 1;
        $msg = implode("\n", [
            '🤖 ' . (!empty($out['handoff']) ? 'Pide hablar con el equipo' : 'Lead completo') . ' (WhatsApp de Studio Complex)',
            ($L['nombre'] ?: ($c['nombre'] ?: 'Sin nombre')) . ($L['empresa'] ? ' · ' . $L['empresa'] : '') . ($L['rubro'] ? ' · ' . $L['rubro'] : ''),
            '📱 +' . $waId . ($L['email'] ? ' · 📧 ' . $L['email'] : ''),
            'Necesita: ' . ($L['necesidad'] ?: '-'),
            'Resumen: ' . ($L['resumen'] ?: '-'),
            !empty($out['handoff']) ? 'Motivo: ' . trim((string)($out['handoff_reason'] ?? '')) . ' · el bot se pausa ' . $pausaHoras . ' h con este contacto.' : '',
        ]);
        if (!empty($cfg['telegram_bot_token']) && !empty($cfg['telegram_chat_id'])) {
            $ch = curl_init('https://api.telegram.org/bot' . $cfg['telegram_bot_token'] . '/sendMessage');
            curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
                CURLOPT_POSTFIELDS => ['chat_id' => $cfg['telegram_chat_id'], 'text' => trim($msg)]]);
            curl_exec($ch);
            curl_close($ch);
        }
        if (!empty($cfg['notify_email'])) {
            $subject = '=?UTF-8?B?' . base64_encode('WhatsApp: ' . ($L['nombre'] ?: $c['nombre'] ?: '+' . $waId)) . '?=';
            $from = $cfg['mail_from'] ?? 'no-reply@studiocomplex.com.ar';
            @mail($cfg['notify_email'], $subject, trim($msg), "From: Asistente WhatsApp <{$from}>\r\nContent-Type: text/plain; charset=UTF-8");
        }
    }
    $guardarContacto($c);
}
