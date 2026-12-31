# Quiz de ventas

- `quiz-ventas.html`: página autónoma (8 preguntas, contacto, plan por reglas, sin IA). Tiene `noindex`.
- `api/quiz.php`: guarda en `~/chatbot/quiz.sqlite`, carga Solicitudes web del panel y avisa por Telegram y mail.
- Usa la configuración que ya está en el servidor (`~/chatbot/config.php`, `assets/mail/panel-config.php`). No suma claves.
- Publicar: subir solo esos dos archivos, que son nuevos. Requiere `assets/mail/sc-mail.php` y `privacidad.html`, ya en producción.
- Después de subir: hacer un quiz de prueba y confirmar panel, CRM, Telegram y mail. El email es obligatorio porque el panel rechaza solicitudes sin email.
- Link por pieza: `/quiz-ventas.html?utm_source=instagram&utm_medium=reel&utm_campaign=ORDEN`.
- Puntaje del resultado: promedio de 4 áreas de 0 a 100 (respuesta, seguimiento, responsable, carga de datos). El área que la persona marca como fuga no pasa de 40 y va primera; el resto se ordena de peor a mejor. Va de 18 a 81. Los valores son criterio propio, no datos medidos.
