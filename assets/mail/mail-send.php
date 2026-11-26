<?php
// Sends a plain-text mail: SMTP2GO first (smtp-mailer.php, server only) and,
// if that fails, the hosting's own mail server through PHP mail().
//
// Why the fallback: on 2026-11-26 SMTP2GO started answering
// "550 that smtp username's account is not allowed to send" and every form
// mail was lost. hola@studiocomplex.com.ar lives on this same server (MX), so
// the local mail server always delivers the team notifications.
//
// Throws an Exception only when both paths fail.

require_once __DIR__ . '/smtp-mailer.php';

function sc_send_mail($to, $subject, $body, $replyTo = null, $replyToName = null) {
    try {
        sc_send_smtp_mail($to, $subject, $body, $replyTo, $replyToName);
        return 'smtp2go';
    } catch (Throwable $e) {
        error_log('mail-send.php SMTP2GO failed, using local mail(): ' . $e->getMessage());
    }

    // Header injection guard: addresses come from the forms.
    $clean = function ($v) { return trim(str_replace(["\r", "\n"], '', (string) $v)); };
    $to    = $clean($to);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Destinatario inválido.');
    }

    $from    = 'no-reply@studiocomplex.com.ar';
    $headers = [
        'From: ' . sc_mime_encode('Studio Complex - Web') . " <{$from}>",
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    $replyTo = $clean($replyTo);
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $name      = $clean($replyToName);
        $headers[] = 'Reply-To: ' . ($name !== '' ? sc_mime_encode($name) . ' ' : '') . "<{$replyTo}>";
    }

    if (!mail($to, sc_mime_encode($clean($subject)), $body, implode("\r\n", $headers), '-f' . $from)) {
        throw new Exception('Fallaron SMTP2GO y mail() local.');
    }
    return 'local';
}
