<?php
// Files a contact-form query in the client panel (Solicitudes web, plan "contacto") through
// POST /ndg/v1/solicitudes, signed from the server: X-Ndg-Firma = HMAC-SHA256 of the body with the web's
// own secret (the same 'secreto_web' the panel uses for /interacciones). The panel then creates the lead
// in the sales CRM on its own (ndg_sol_a_ventas), with the UTM of the visit.
//
// Config: assets/mail/panel-config.php, only on the server (.gitignore blocks *config*.php), the same file
// lead-intake.php uses. 'solicitudes_url' is optional: by default it is the 'url' of /interacciones with
// the route changed to /solicitudes.
//
//   <?php return ['url' => 'https://studiocomplex.com.ar/panel/index.php?rest_route=/ndg/v1/interacciones',
//                 'secret' => '<secreto_web>'];
//
// Returns true only when the panel saved it (HTTP 2xx with ok). Without config, or if the panel is down,
// it returns false and contact-form.php sends the contact straight to the CRM instead.

function sc_panel_solicitudes_url(array $cfg): string
{
    $url = trim((string) ($cfg['solicitudes_url'] ?? ''));
    if ($url !== '') {
        return $url;
    }
    $base = trim((string) ($cfg['url'] ?? ''));
    return $base === '' ? '' : (string) preg_replace('#/ndg/v1/interacciones\b#', '/ndg/v1/solicitudes', $base);
}

function sc_send_contact_to_panel(array $data, array $attribution): bool
{
    $cfgFile = __DIR__ . '/panel-config.php';
    $cfg     = is_file($cfgFile) ? include $cfgFile : [];
    if (!is_array($cfg) || !function_exists('curl_init')) {
        return false;
    }
    $url    = sc_panel_solicitudes_url($cfg);
    $secret = trim((string) ($cfg['secret'] ?? ''));
    if ($url === '' || $secret === '' || strpos($url, '/ndg/v1/solicitudes') === false) {
        return false;
    }

    $origen = [];
    foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'] as $key) {
        if (($attribution[$key] ?? '') !== '') {
            $origen[$key] = $attribution[$key];
        }
    }

    $body = json_encode([
        'nombre'      => $data['nombre'],
        'email'       => $data['email'],
        'telefono'    => $data['telefono'],
        'plan'        => 'contacto',
        'plan_nombre' => 'Formulario de contacto',
        'motivo'      => mb_substr((string) $data['motivo'], 0, 200),
        'pagina'      => $data['pagina'],
        'origen'      => $origen,
    ], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT        => 6,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'X-Ndg-Firma: ' . hash_hmac('sha256', $body, $secret),
        ],
    ]);
    $response = curl_exec($ch);
    $status   = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $json     = is_string($response) ? json_decode($response, true) : null;
    $ok       = $status >= 200 && $status < 300 && is_array($json) && !empty($json['ok']);
    if (!$ok) {
        error_log('panel-solicitud.php: the panel did not save the query (HTTP ' . $status . ')');
    }
    return $ok;
}
