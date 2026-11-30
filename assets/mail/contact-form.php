<?php
// Sends the site contact forms (#contact-form and #contact-form-2) by mail to hola@ and files the
// contact in the client panel as a query (Solicitudes web, see panel-solicitud.php). The panel passes it
// on to the sales CRM by itself; only if the panel does not answer does it go straight to the CRM
// (crm-lead.php), so the contact is never lost and never filed twice.
require __DIR__ . '/sc-mail.php';
require __DIR__ . '/recaptcha-verify.php';
require __DIR__ . '/crm-lead.php';
require __DIR__ . '/panel-solicitud.php';

header('Content-Type: application/json; charset=utf-8');

function respond($status, $message) {
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond('error', 'Método no permitido.');
}

$SUBJECT_LABELS = [
    '1' => 'Desarrollo Web',
    '2' => 'Tiendas Online',
    '3' => 'SEO Técnico',
    '4' => 'Campañas de Ads',
    '5' => 'Automatización de Leads',
    '6' => 'Cierre de Ventas Automatizado',
];

$name    = trim($_POST['cfName'] ?? $_POST['cfName2'] ?? '');
$email   = trim($_POST['cfEmail'] ?? $_POST['cfEmail2'] ?? '');
$phone   = trim($_POST['cfPhone'] ?? $_POST['cfPhone2'] ?? '');
$subject = trim($_POST['cfSubject'] ?? $_POST['cfSubject2'] ?? '');
$message = trim($_POST['cfMessage'] ?? $_POST['cfMessage2'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $subject === '' || $subject === '0') {
    respond('error', 'Completá todos los campos obligatorios.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond('error', 'El email ingresado no es válido.');
}

if (!sc_verify_recaptcha($_POST['recaptcha_token'] ?? '', 'contact')) {
    respond('error', 'No pudimos validar el formulario. Recargá la página e intentá de nuevo.');
}

$subjectLabel = $SUBJECT_LABELS[$subject] ?? 'Consulta general';

// Campaign the visit came from (utm_*, gclid, fbclid, landing page): sent by
// contact-form.js, empty when the person arrived directly.
$attribution = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'landing_page'] as $key) {
    $attribution[$key] = substr(trim((string) ($_POST[$key] ?? '')), 0, 300);
}

$mailSent = false;
try {
    $body = "Nombre: {$name}\n"
          . "Email: {$email}\n"
          . "Teléfono: {$phone}\n"
          . "Motivo: {$subjectLabel}\n\n"
          . "Mensaje:\n{$message}";

    sc_enviar_mail(
        'hola@studiocomplex.com.ar',
        'Nueva consulta web - ' . $subjectLabel,
        $body,
        ['reply_to' => $email, 'reply_name' => $name]
    );
    $mailSent = true;
} catch (Exception $e) {
    error_log('contact-form.php mail error: ' . $e->getMessage());
}

// Panel and CRM are independent of the mail: if any of them got the contact, it is not lost.
$panelSent = sc_send_contact_to_panel([
    'nombre'   => $name,
    'email'    => $email,
    'telefono' => $phone,
    'motivo'   => $subjectLabel . ($message !== '' ? ': ' . $message : ''),
    'pagina'   => $attribution['landing_page'],
], $attribution);

$crmSent = false;
if (!$panelSent) {
    $crmSent = sc_send_lead_to_crm(array_merge($attribution, [
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'subject' => $subjectLabel,
        'message' => $message,
        'website' => '',
    ]));
}

if ($mailSent || $panelSent || $crmSent) {
    respond('success', '¡Gracias! Te vamos a contactar a la brevedad.');
}
respond('error', 'No se pudo enviar el mensaje. Intentá nuevamente en unos minutos.');
