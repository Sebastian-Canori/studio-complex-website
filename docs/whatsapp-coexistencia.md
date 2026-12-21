# Asistente "Complex" por WhatsApp (coexistencia, API oficial de Meta)

El mismo asistente de la web contesta en el WhatsApp de Studio Complex, sin VPS: corre en PHP en el
hosting de la web (`api/whatsapp.php`). El número sigue en la app WhatsApp Business del celular
(coexistencia). Sin proveedor pago: Studio Complex se registra como **Tech Provider** de Meta (gratis).

## Cómo se comporta

- Solo contesta a quien escribe primero (nunca inicia charlas ni manda promociones).
- Si una persona contesta desde la app, el bot se calla con ese contacto por 72 h (`wa_pausa_horas`).
- Si el cliente pide una persona, manda audio/foto o el tema es personal, de un proveedor o de un
  cliente actual, deriva al equipo, avisa por Telegram y mail, y se pausa con ese contacto.
- Si Claude falla, no contesta nada (que responda una persona).
- No responde mensajes viejos del historial sincronizado.
- Modos (`wa_modo` en `~/chatbot/config.php`): `off` (no contesta), `prueba` (solo a `wa_numeros_prueba`),
  `activo`. Se arranca en `off`, después `prueba` con el celular de un socio, y recién después `activo`.

## Pasos en Meta (una sola vez)

1. **Verificar el negocio** en Meta Business (Configuración del negocio → Centro de seguridad → Verificación).
   Pide razón social, dirección, teléfono, web y, si no lo encuentra, constancia de AFIP o factura de servicio.
2. **Crear la app** en developers.facebook.com → Mis apps → Crear app → caso de uso "Conectarse con clientes
   a través de WhatsApp" → tipo Business, vinculada al portfolio de Studio Complex.
   - Configuración básica: ícono, categoría y política de privacidad. **La web hoy no tiene una** (solo cookies.html): hay que publicar privacidad.html antes de la revisión.
3. **Webhook**: WhatsApp → Configuración → URL `https://studiocomplex.com.ar/api/whatsapp.php`, token de
   verificación = `wa_verify_token`. Suscribir los campos `messages` y `smb_message_echoes`.
4. **Facebook Login for Business** → Configuraciones → crear una con la variante "WhatsApp Embedded Signup".
   Ese ID es `wa_config_id`. Dominio permitido: `studiocomplex.com.ar`.
5. **Revisión de la app (App Review)**: pedir acceso avanzado a `whatsapp_business_messaging` y
   `whatsapp_business_management`, con 2 videos cortos: uno mandando un mensaje de prueba que llega a
   WhatsApp, y otro creando una plantilla en WhatsApp Manager. Pasar la app a modo Live.
6. **Conectar el número**: abrir `https://studiocomplex.com.ar/api/wa-conectar.php?k=<wa_conectar_clave>`,
   iniciar sesión, elegir "conectar tu app de WhatsApp Business" y escanear el QR desde el celular.
   Después, dejar `wa_conectar_clave` vacía para cerrar la página.
7. Agregar un medio de pago en WhatsApp Manager (Meta lo pide; las respuestas dentro de las 24 h son gratis).

## Claves en `~/chatbot/config.php` (nunca en el repo, que es público)

```php
'wa_app_id' => '',          // ID de la app de Meta
'wa_app_secret' => '',      // Clave secreta de la app (firma de webhooks y alta)
'wa_config_id' => '',       // Configuración de Facebook Login for Business
'wa_verify_token' => '',    // texto al azar, el mismo que se carga en el webhook
'wa_conectar_clave' => '',  // texto al azar para abrir wa-conectar.php; vaciar al terminar
'wa_modo' => 'off',         // off | prueba | activo
'wa_numeros_prueba' => [],  // ej. ['5491100000000']
'wa_pausa_horas' => 72,
'wa_graph_version' => 'v24.0',
```

`wa-conectar.php` guarda el token del negocio y el `phone_number_id` en `~/chatbot/whatsapp.php` (600).
Las charlas quedan en `~/chatbot/chat.sqlite` (tablas `wa_msgs` y `wa_contactos`).

## Límites de la coexistencia

- La app tiene que abrirse al menos cada 13 días.
- Se desactivan las listas de difusión, los mensajes temporales y los de ver una vez.
- Los dispositivos vinculados se desvinculan y hay que volver a vincularlos. WhatsApp para Windows no
  sincroniza con la coexistencia (el celular y WhatsApp Web sí).
- Para desconectar: WhatsApp Business → Herramientas para la empresa → Cuenta de la plataforma → Desconectar.
