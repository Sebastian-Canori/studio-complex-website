<?php
// Newsletter signups (footer form): filed in the client panel (which sends the
// welcome mail), in the sales CRM, and noticed to hola@studiocomplex.com.ar.
require __DIR__ . '/mail-send.php';
require __DIR__ . '/recaptcha-verify.php';
require __DIR__ . '/crm-lead.php';

header('Content-Type: application/json; charset=utf-8');

function respond($status, $message) {
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond('error', 'Método no permitido.');
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond('error', 'Ingresá un email válido.');
}

if (!sc_verify_recaptcha($_POST['recaptcha_token'] ?? '', 'newsletter')) {
    respond('error', 'No pudimos validar la suscripción. Recargá la página e intentá de nuevo.');
}

/**
 * Files the signup in the client panel (Newsletter list), which sends the
 * welcome mail with the confirmation button (double opt-in) and later the
 * newsletter itself. Signed with the same shared secret lead-intake.php uses
 * (assets/mail/panel-config.php, server only). reCAPTCHA was already checked here.
 */
function sc_send_to_panel_newsletter($email, $page) {
    $cfgFile = __DIR__ . '/panel-config.php';
    $cfg     = is_file($cfgFile) ? include $cfgFile : [];
    $base    = is_array($cfg) ? (string) ($cfg['url'] ?? '') : '';
    $secret  = is_array($cfg) ? (string) ($cfg['secret'] ?? '') : '';
    if ($base === '' || $secret === '' || !function_exists('curl_init')) {
        return false;
    }

    // panel-config.php points to .../ndg/v1/interacciones; the newsletter route lives next to it.
    $url  = str_replace('/ndg/v1/interacciones', '/ndg/v1/newsletter/web', $base);
    $body = json_encode(['email' => $email, 'pagina' => $page, 'ts' => time()], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'X-Ndg-Firma: ' . hash_hmac('sha256', $body, $secret),
        ],
    ]);
    $response = curl_exec($ch);
    $status   = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($response === false || $status < 200 || $status >= 300) {
        error_log('newsletter-form.php panel: HTTP ' . $status . ' ' . curl_error($ch));
        return false;
    }
    return true;
}

$page      = substr(trim((string) ($_POST['pagina'] ?? '')), 0, 300);
$panelSent = sc_send_to_panel_newsletter($email, $page);

$mailSent = false;
try {
    sc_send_mail(
        'hola@studiocomplex.com.ar',
        'Nueva suscripción al newsletter',
        "Nuevo suscriptor: {$email}\n"
        . ($page !== '' ? "Página: {$page}\n" : '')
        . 'Panel: ' . ($panelSent ? 'cargado, con mail de bienvenida' : 'NO se pudo cargar (revisar error_log)')
    );
    $mailSent = true;
} catch (Exception $e) {
    error_log('newsletter-form.php mail error: ' . $e->getMessage());
}

// The sales CRM is independent of the panel and the mail: if any of them got the signup, it is not lost.
$crmSent = sc_send_to_crm('newsletter', [
    'email'   => $email,
    'consent' => true,
    'source'  => 'Web - newsletter (pie)',
]);

if (!$panelSent && !$mailSent && !$crmSent) {
    respond('error', 'No se pudo procesar la suscripción. Intentá nuevamente.');
}

if ($panelSent) {
    respond('success', '¡Gracias por suscribirte a nuestro newsletter! Te mandamos un mail para confirmar tu suscripción.');
}

// The panel did not answer: plain thank-you mail so the person still hears from us.
// A failure here never changes the answer.
try {
    sc_send_mail(
        $email,
        'Gracias por suscribirte a Studio Complex',
        "¡Hola!\n\nGracias por suscribirte al newsletter de Studio Complex. "
        . "Vas a recibir novedades sobre desarrollo web, tiendas online, SEO y publicidad.\n\n"
        . "Si no pediste esta suscripción o querés darte de baja, respondé este mail "
        . "y te sacamos de la lista.\n\nStudio Complex\nhttps://studiocomplex.com.ar",
        'hola@studiocomplex.com.ar',
        'Studio Complex'
    );
} catch (Exception $e) {
    error_log('newsletter-form.php thank-you mail error: ' . $e->getMessage());
}

respond('success', '¡Gracias por suscribirte a nuestro newsletter!');
