<?php
/**
 * Base de conocimiento del asistente de studiocomplex.com.ar.
 *
 * Se arma sola con el texto de las páginas publicadas (servicios, planes, preguntas
 * frecuentes, casos, notas del blog...), así que cada página o nota nueva entra al
 * asistente sin tocar nada. Se guarda en ~/chatbot/conocimiento.txt y se rearma cuando
 * alguna página es más nueva que ese archivo (o pasaron 24 horas).
 *
 * Devuelve el texto (string). Uso: $kb = require __DIR__ . '/chat-knowledge.php';
 */
declare(strict_types=1);

if (!function_exists('sc_kb_build')) {
    /** Páginas que no aportan (formularios, avisos, utilitarias). */
    function sc_kb_skip(string $name): bool
    {
        return (bool)preg_match('/^(gracias|error|formulario-|cookies|404|test|prueba|borrador)/i', $name);
    }

    /** Orden: primero lo comercial, después casos y notas. */
    function sc_kb_rank(string $rel): int
    {
        $n = basename($rel);
        if ($n === 'index.html' && dirname($rel) === '.') return 0;
        if (str_starts_with($n, 'servicio-')) return 1;
        if (preg_match('/^(planes|preguntas-frecuentes|sobre-nosotros|equipo|contacto|agenda|trabajos|partners)/', $n)) return 2;
        if (str_starts_with($n, 'diseno-web-')) return 3;
        if (str_starts_with($n, 'caso-')) return 4;
        return 5; // notas del blog y el resto
    }

    function sc_kb_files(string $root): array
    {
        $files = [];
        foreach (array_merge(glob($root . '/*.html') ?: [], glob($root . '/blog/*.html') ?: [], glob($root . '/blog/*/index.html') ?: []) as $f) {
            $rel = ltrim(substr($f, strlen($root)), '/');
            if (sc_kb_skip(basename($rel))) continue;
            $files[$rel] = $f;
        }
        uksort($files, fn($a, $b) => [sc_kb_rank($a), $a] <=> [sc_kb_rank($b), $b]);
        return $files;
    }

    /** Texto legible de una página: título, descripción y el contenido principal, sin menú ni pie. */
    function sc_kb_page(string $file, string $url): string
    {
        $html = (string)@file_get_contents($file);
        if ($html === '') return '';
        $doc = new DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NOWARNING | LIBXML_NOERROR);
        libxml_clear_errors();
        $xp = new DOMXPath($doc);

        $robots = $xp->query('//meta[@name="robots"]/@content')->item(0);
        if ($robots && stripos($robots->nodeValue, 'noindex') !== false) return '';

        $title = trim((string)($xp->query('//title')->item(0)->textContent ?? ''));
        $desc = trim((string)($xp->query('//meta[@name="description"]/@content')->item(0)->nodeValue ?? ''));

        foreach (['//script', '//style', '//noscript', '//svg', '//form', '//header', '//footer', '//nav', '//iframe',
                  '//*[contains(concat(" ", normalize-space(@class), " "), " sc-chat ")]',
                  '//*[@aria-hidden="true"]', '//*[contains(@class, "offcanvas")]', '//*[contains(@class, "megamenu")]',
                  '//*[contains(@class, "breadcrumb")]', '//*[contains(@class, "newsletter")]'] as $q) {
            $nodes = $xp->query($q);
            for ($i = $nodes->length - 1; $i >= 0; $i--) {
                $n = $nodes->item($i);
                if ($n->parentNode) $n->parentNode->removeChild($n);
            }
        }
        $main = $xp->query('//main')->item(0) ?: $xp->query('//body')->item(0);
        if (!$main) return '';

        // Saltos de línea en los bloques, para que el texto no quede pegado.
        $lines = [];
        $walk = function (DOMNode $n) use (&$walk, &$lines) {
            foreach ($n->childNodes as $c) {
                if ($c instanceof DOMText) {
                    $t = preg_replace('/\s+/u', ' ', $c->nodeValue);
                    if (trim($t) !== '') $lines[count($lines) ? count($lines) - 1 : 0] = ($lines[count($lines) ? count($lines) - 1 : 0] ?? '') . $t;
                } elseif ($c instanceof DOMElement) {
                    $block = preg_match('/^(p|div|section|article|li|h[1-6]|tr|br|ul|ol|dd|dt|blockquote|figcaption|summary|details|table)$/', $c->tagName);
                    $prefix = preg_match('/^h[1-6]$/', $c->tagName) ? str_repeat('#', (int)$c->tagName[1]) . ' ' : ($c->tagName === 'li' ? '- ' : '');
                    if ($block) $lines[] = $prefix;
                    $walk($c);
                    if ($block) $lines[] = '';
                }
            }
        };
        $walk($main);
        $out = [];
        foreach ($lines as $l) {
            $l = trim(preg_replace('/\s+/u', ' ', $l));
            if ($l === '' || $l === '-' || preg_match('/^#+$/', $l)) continue;
            if (end($out) === $l) continue; // repetidos de sliders y marquesinas
            $out[] = $l;
        }
        // Las marquesinas repiten bloques enteros: sacar líneas ya vistas en la misma página.
        $seen = [];
        $out = array_values(array_filter($out, function ($l) use (&$seen) {
            if (mb_strlen($l) < 4) return false;
            $k = mb_strtolower($l);
            if (isset($seen[$k])) return false;
            $seen[$k] = 1;
            return true;
        }));
        $body = mb_substr(implode("\n", $out), 0, 9000);
        return "=== Página: {$title}\nURL: {$url}\n" . ($desc !== '' ? "Resumen: {$desc}\n" : '') . "\n{$body}\n";
    }

    function sc_kb_build(string $root, string $base): string
    {
        $parts = [];
        // Información confirmada por el equipo que no está (o todavía no está) en la web.
        $extra = (string)@file_get_contents(__DIR__ . '/chat-extra.md');
        if (trim($extra) !== '') $parts[] = "=== Información confirmada por el equipo (vale como la web; si choca con una página, manda esto)\n\n" . trim($extra) . "\n";
        $llms = (string)@file_get_contents($root . '/llms.txt');
        if ($llms !== '') $parts[] = "=== Resumen oficial de Studio Complex (llms.txt)\n\n" . trim($llms) . "\n";
        foreach (sc_kb_files($root) as $rel => $f) {
            $url = $base . '/' . ($rel === 'index.html' ? '' : preg_replace('#/index\.html$#', '/', $rel));
            $p = sc_kb_page($f, $url);
            if ($p !== '') $parts[] = $p;
        }
        return mb_substr(implode("\n", $parts), 0, 240000);
    }
}

$scKbRoot = $scKbRoot ?? dirname(__DIR__);
$scKbBase = $scKbBase ?? 'https://studiocomplex.com.ar';
$scKbCache = $scKbCache ?? null;

if ($scKbCache) {
    $newest = 0;
    foreach (array_merge([$scKbRoot . '/llms.txt', __FILE__, __DIR__ . '/chat-extra.md'], array_values(sc_kb_files($scKbRoot))) as $f) $newest = max($newest, (int)@filemtime($f));
    $cachedAt = (int)@filemtime($scKbCache);
    if ($cachedAt >= $newest && $cachedAt > time() - 86400) {
        $cached = (string)@file_get_contents($scKbCache);
        if ($cached !== '') return $cached;
    }
    $kb = sc_kb_build($scKbRoot, $scKbBase);
    if ($kb !== '') @file_put_contents($scKbCache, $kb, LOCK_EX);
    return $kb;
}
return sc_kb_build($scKbRoot, $scKbBase);
