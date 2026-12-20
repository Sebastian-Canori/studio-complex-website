# Asistente con IA de studiocomplex.com.ar ("Complex")

Mismo esquema que el chatbot de sebastiancanori.com.ar (repo marca-personal), adaptado a Studio Complex: responde con el contenido del sitio, califica al visitante, carga el lead en el panel y deriva a WhatsApp cuando hace falta una persona.

## Piezas

| Pieza | Dónde | Qué hace |
|---|---|---|
| Widget | `assets/js/sc-chat.js` + `assets/css/sc-chat.css` | El mismo lanzador "¿Hablamos?" de la web, ahora con IA. Guarda la charla en `sessionStorage` (`sc-chat-v2`), manda la campaña de la visita (`window.scOrigenCampana`) y eventos a GA4. `?chat=demo` lo hace andar con un guion local, sin IA. Cualquier `<a href="#chat">` o `[data-chat-open="pregunta"]` lo abre. |
| Backend | `api/chat.php` | Valida, limita abuso, llama a Claude con salida estructurada, guarda en SQLite, carga el lead en el panel y avisa por mail. |
| Prompt | `api/chat-prompt.php` | Reglas del asistente: tono, calificación, precios, derivación y límites. |
| Base de conocimiento | `api/chat-knowledge.php` | Se arma sola con `llms.txt` y el texto de todas las páginas publicadas (servicios, planes, preguntas frecuentes, casos y notas). Cada página o nota nueva entra sola. Caché en `~/chatbot/conocimiento.txt`, se rearma cuando cambia una página o cada 24 h. |
| Info extra | `api/chat-extra.md` | Datos confirmados por el equipo que no están en la web (partner de Tiendanube, mínimo de pauta, diferenciales, reunión de 30 min). Pesa más que la web si chocan. |
| Protección | `api/.htaccess` | Solo se sirve `chat.php`. |

## Configuración en el servidor (fuera de public_html)

`~/chatbot/config.php` en la cuenta cPanel `studiocomplex`:

```php
<?php
return [
    'anthropic_api_key' => 'sk-ant-...',   // nunca en el repo (es público)
    'model' => 'claude-haiku-5-5',          // económico; 'claude-sonnet-5-5' si hace falta más criterio
    'allowed_origins' => ['https://studiocomplex.com.ar', 'https://www.studiocomplex.com.ar'],
    'notify_email' => 'hola@studiocomplex.com.ar',
    'mail_from' => 'no-reply@studiocomplex.com.ar',
    'callmebot_phone' => '+5491153362945',  // aviso por WhatsApp al celu de Chiqui (CallMeBot)
    'callmebot_apikey' => '',               // la manda el bot de CallMeBot al activarlo; nunca en el repo
    'telegram_bot_token' => '',             // opcional
    'telegram_chat_id' => '',
];
```

Los leads van al panel (Solicitudes web → CRM de ventas) con la misma clave que usan los formularios: `assets/mail/panel-config.php`, que ya está en el servidor. Si no está, igual quedan en SQLite y llega el mail.

Ver los leads: `sqlite3 ~/chatbot/chat.sqlite "select actualizado, estado, nombre, email, whatsapp, necesidad, utm_source from leads order by actualizado desc"`.

## Publicar

1. Subir `api/` (los 4 archivos), `assets/js/sc-chat.js` y `assets/css/sc-chat.css`.
2. Crear `~/chatbot/config.php` con la API key.
3. Las páginas ya traen el CSS y el JS del chat comentados: descomentar las dos líneas (`sc-chat.css` y `sc-chat.js`) y subir la versión con `?v=` nueva para saltar la caché.
4. Probar en vivo una conversación completa y borrar el lead de prueba del panel.

## Anti-abuso

Máximo 12 pedidos por minuto por IP y 40 mensajes por conversación (después ofrece WhatsApp). Mensajes recortados a 1.500 caracteres e historial a 24. El prompt trata lo que escribe el visitante como datos, no como instrucciones.

## Eventos de GA4

`chat_open`, `chat_teaser_click`, `chat_first_message`, `chat_whatsapp` y `generate_lead` (con `form_id: chatbot`) cuando el lead queda completo.
