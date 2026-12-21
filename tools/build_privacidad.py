#!/usr/bin/env python3
"""Arma privacidad.html a partir de cookies.html (mismo header, footer y estilos).

Uso: python3 tools/build_privacidad.py <cookies.html de origen> <privacidad.html de salida>
Usar como origen el cookies.html de PRODUCCIÓN para no arrastrar diferencias del repo.
"""
import re, sys

src, dst = sys.argv[1], sys.argv[2]
html = open(src, encoding="utf-8").read()

DESC = "Qué datos personales recibimos por la web, el asistente y WhatsApp, para qué los usamos, con quién se comparten y cómo pedís que los borremos."
CUERPO = """<section class="sc-legal">
          <div class="container">
            <div class="sc-legal-caja">

              <span class="sc-legal-fecha">Última actualización: diciembre de 2026</span>

              <p>Studio Complex es una agencia digital de Berazategui, provincia de Buenos Aires. Acá contamos qué datos personales recibimos, para qué los usamos y cómo podés pedir que los borremos. Lo que guarda el sitio en tu navegador está explicado en <a href="cookies.html">Cookies</a>.</p>

              <h2>Qué datos recibimos</h2>

              <ul>
                <li><strong>Formularios y agenda</strong>: tu nombre, email, teléfono o WhatsApp, empresa y lo que nos cuentes de tu proyecto.</li>
                <li><strong>Asistente con IA de la web</strong>: los mensajes que escribís en el chat y los datos de contacto que decidas darnos.</li>
                <li><strong>WhatsApp</strong>: si nos escribís, tu número, el nombre de tu perfil y los mensajes de la charla. Algunas respuestas las da nuestro asistente con IA y siempre podés pedir hablar con una persona.</li>
              </ul>

              <h2>Para qué los usamos</h2>

              <p>Solo para responderte, preparar una propuesta, coordinar reuniones y darte el servicio que contrates. No te sumamos a listas de difusión ni te mandamos promociones sin que lo pidas, y no vendemos ni alquilamos tus datos.</p>

              <h2>Con quién se comparten</h2>

              <p>Con los servicios que usamos para funcionar, y solo en lo necesario: nuestro hosting, donde se guardan las consultas; Meta, que es dueña de WhatsApp; Anthropic, que procesa los mensajes del asistente con IA para generar la respuesta; Telegram, por donde el equipo recibe los avisos de consultas nuevas con tus datos de contacto; y nuestro correo. Algunos de estos servicios pueden procesar datos fuera de Argentina.</p>

              <h2>Cuánto tiempo los guardamos</h2>

              <p>Mientras haga falta para atender tu consulta o el servicio contratado, y lo que pida la ley en temas de facturación. Los borramos cuando nos lo pedís.</p>

              <h2>Tus derechos</h2>

              <p>Podés pedirnos ver, corregir o borrar tus datos cuando quieras, sin costo, según la Ley 25.326 de Protección de Datos Personales. La Agencia de Acceso a la Información Pública es el órgano de control de esa ley y recibe denuncias si creés que no cumplimos.</p>

              <h2>Cuándo cambia esta página</h2>

              <p>Cada vez que cambie algo de lo que decimos acá. La fecha de arriba te dice cuándo fue la última vez.</p>

              <div class="sc-legal-contacto">
                <p>Para pedir tus datos o que los borremos, escribinos a <a href="mailto:hola@studiocomplex.com.ar">hola@studiocomplex.com.ar</a> y te respondemos.</p>
              </div>

            </div>
          </div>
        </section>"""

n0 = len(html)
html, n = re.subn(r'<section class="sc-legal">.*?</section>', lambda m: CUERPO, html, count=1, flags=re.S)
assert n == 1, "no encontré la sección sc-legal"
html = html.replace("https://studiocomplex.com.ar/cookies.html", "https://studiocomplex.com.ar/privacidad.html")
html = re.sub(r"<title>Cookies - Studio Complex</title>", "<title>Política de privacidad - Studio Complex</title>", html)
html = html.replace('content="Cookies - Studio Complex"', 'content="Política de privacidad - Studio Complex"')
html = re.sub(r'(<meta name="description"\s+content=")[^"]*(")', lambda m: m.group(1) + DESC + m.group(2), html, flags=re.S)
html = re.sub(r'(<meta (?:property|name)="(?:og|twitter):description" content=")[^"]*(")', lambda m: m.group(1) + DESC + m.group(2), html)
html = html.replace('<h1 class="tj-page-title tj-split-text-2">Cookies</h1>', '<h1 class="tj-page-title tj-split-text-2">Política de privacidad</h1>')
html = html.replace("<span>Cookies</span>", "<span>Política de privacidad</span>", 1)
html = re.sub(r'("name":\s*")Cookies(")', r'\1Política de privacidad\2', html)
# En el footer, sumar el enlace a privacidad al lado de Cookies.
html = html.replace('<p><a class="sc-legal-link" href="cookies.html">Cookies</a></p>',
                    '<p><a class="sc-legal-link" href="privacidad.html">Privacidad</a> · <a class="sc-legal-link" href="cookies.html">Cookies</a></p>', 1)
open(dst, "w", encoding="utf-8").write(html)
print("ok", dst, n0, "->", len(html))
