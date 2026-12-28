# Contenido de las notas del blog de Studio Complex.
# Cada nota: slug, categoría, servicio relacionado, título, bajada, minutos
# de lectura, portada (clave para el generador) y cuerpo en HTML simple
# (h2, p, ul, blockquote). El armado de las páginas lo hace armar-blog.py.

NOTAS = [
{
"slug": "anuncios-con-clics-y-sin-ventas",
"cat": "Publicidad",
"serv": ("servicio-campanas-ads.html", "Campañas de Ads"),
"titulo": "Anuncios con clics y sin ventas: por qué pasa y cómo corregirlo",
"bajada": "Pagás clics baratos y no llegan ventas. Revisá el objetivo de la campaña, la página a la que llega la gente y qué medir antes de sumar más presupuesto.",
"min": 4,
"portada": "anuncios-con-clics-y-sin-ventas",
"fecha": ("2026-12-28", "28 dic 2026"),
"cuerpo": """
<p>¿Tenés anuncios con clics y sin ventas? Imaginá una casa de repuestos de zona sur que paga el clic más barato de su rubro. El reporte se ve hermoso. A fin de mes, ningún pedido.</p>

<p>Rara vez es mala suerte. Muchas veces la plataforma hizo bien lo que se le pidió, y lo que se le pidió fueron visitas.</p>

<p>En esta nota vas a ver qué revisar, en qué orden, antes de poner más plata. Son tres cosas y ninguna pide más presupuesto.</p>

<h2>El problema: pediste clics y te dieron clics</h2>

<p>Las plataformas buscan el resultado que marcás al crear la campaña. Google lo explica así: la estrategia «Maximizar clics» ajusta las pujas para conseguir la mayor cantidad de clics posible con tu presupuesto, mientras que las estrategias de conversiones apuntan a las acciones que te importan (<a href="https://support.google.com/google-ads/answer/2472725?hl=es" target="_blank" rel="noopener">Ayuda de Google Ads</a>).</p>

<p>La gente que hace clic fácil no siempre es la gente que compra. Por eso un clic barato, solo, no dice nada. Si diez clics de $100 no traen a nadie y uno de $600 termina en un pedido, el caro fue el que rindió.</p>

<p>Pasa en Google, en Meta y también en los canales nuevos, como <a href="nota-chatgpt-anuncios-argentina.html">los anuncios de ChatGPT</a>.</p>

<h2>Campaña que junta visitas o campaña que trae pedidos</h2>

<p>La diferencia se ve en cinco puntos:</p>

<div style="overflow-x:auto;margin:0 0 24px"><table style="width:100%;min-width:520px;border-collapse:collapse;font-size:17px;line-height:1.5;color:var(--tj-color-text-body)">
<thead><tr><th scope="col" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top"></th><th scope="col" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Junta visitas</th><th scope="col" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Trae pedidos</th></tr></thead>
<tbody>
<tr><th scope="row" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Objetivo</th><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Tráfico o clics</td><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Ventas o consultas</td></tr>
<tr><th scope="row" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Página de llegada</th><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">La portada del sitio</td><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">La del producto o servicio anunciado</td></tr>
<tr><th scope="row" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Paso siguiente</th><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Muchos botones</td><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Uno solo: comprar o escribir</td></tr>
<tr><th scope="row" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Qué se mira</th><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Costo por clic</td><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Costo por consulta o por venta</td></tr>
<tr><th scope="row" style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">A fin de mes</th><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Sabés cuánta gente entró</td><td style="padding:12px 14px;border-bottom:1px solid var(--borde);text-align:left;vertical-align:top">Sabés qué anuncio vendió</td></tr>
</tbody></table></div>

<p>¿De qué lado está tu campaña hoy?</p>

<h2>La solución: tres cosas antes de sumar presupuesto</h2>

<ul>
<li><strong>Cambiá el objetivo.</strong> Tiene que ser venta o consulta, no visitas. Para eso la medición debe funcionar: hacé una compra o una consulta de prueba y fijate que quede registrada. Acá está <a href="nota-antes-de-invertir-en-google-ads.html">la lista completa de lo que conviene medir</a>.</li>
<li><strong>Arreglá la página a la que llega la gente.</strong> Esa persona no te conoce. Tiene que ver enseguida lo que prometía el anuncio, el precio o desde cuánto sale, y un solo paso claro. La velocidad también pesa: en un estudio de Deloitte encargado por Google, con 37 marcas de Europa y Estados Unidos, una mejora de 0,1 segundos en el celular subió 8,4 % las conversiones de las tiendas (<a href="https://web.dev/case-studies/milliseconds-make-millions" target="_blank" rel="noopener">Milliseconds Make Millions, 2020</a>). No es un dato argentino ni reciente, pero marca la dirección.</li>
<li><strong>Revisá qué sale con tu nombre.</strong> Las herramientas que «mejoran» los anuncios solas pueden cambiarte el texto o la imagen. Mirá cuáles están activas y cómo se ve el anuncio publicado.</li>
</ul>

<p>Si preferís que lo haga alguien por vos, en nuestro servicio de <a href="servicio-campanas-ads.html">campañas de Google Ads y Meta Ads</a> primero dejamos medidas las consultas y las ventas, y recién después invertimos. Si la página es el problema, también la trabajamos desde <a href="servicio-desarrollo-web.html">desarrollo web</a>.</p>

<h2>Un caso: mirar ventas, no clics</h2>

<p>Llevamos las campañas de un comercio en un rubro donde Google limita casi todos los formatos. En lugar de festejar los clics, se controla que las ventas que marca Google coincidan con las de la tienda, y cada mes se suman búsquedas que no corresponden a la lista de exclusiones.</p>

<p>En julio y agosto de 2026 la campaña trajo 63 ventas, a $18.222 cada una, por debajo del objetivo del cliente. Ese es el número que sirve para decidir. Podés ver <a href="caso-retail-rubro-restringido.html">el caso completo</a>.</p>

<h2>Preguntas frecuentes</h2>

<p><strong>¿Un costo por clic bajo es malo?</strong></p>

<p>No, por sí solo no es malo. El problema aparece cuando es lo único que mirás. Un clic barato que nunca termina en una consulta es plata perdida, y uno más caro que trae pedidos puede ser tu mejor inversión. Compará siempre el costo por consulta o por venta.</p>

<p><strong>¿Qué objetivo elijo si vendo por WhatsApp?</strong></p>

<p>Uno de mensajes o de consultas, no uno de tráfico. Además, conviene que quede registrado cada toque en el botón de WhatsApp y de qué anuncio vino. Así vas a saber qué anuncio trae conversaciones y cuál solo trae curiosos.</p>

<p><strong>¿Necesito una página nueva para cada anuncio?</strong></p>

<p>No para cada uno, pero sí una por oferta o por servicio. Si el anuncio habla de un producto, el clic tiene que llevar a ese producto y no a la portada. Con una página clara por oferta alcanza para la mayoría de las pymes.</p>

<h2>¿Cuánto de tu presupuesto se va en visitas que nunca preguntan nada?</h2>

<p>El anuncio trae a la persona. La web es la que cierra. <a href="agenda.html">Agendá una reunión de media hora</a>, sin cargo, y te decimos por dónde empezar.</p>

<p><em>Sebastián Canori es cofundador de Studio Complex. Desarrolla webs, tiendas online y automatizaciones para pymes.</em></p>
"""
},
{
"slug": "como-vender-en-un-vivo",
"cat": "Novedades",
"serv": ("servicio-tiendas-online.html", "Tiendas online"),
"titulo": "Cómo vender en un vivo: por qué nadie compra lo que puede comprar mañana",
"bajada": "Un vivo con comentarios y corazones pero sin ventas tiene un problema: no hay motivo para comprar en ese momento. Cómo armar una oferta que solo exista en vivo.",
"min": 2,
"portada": "como-vender-en-un-vivo",
"fecha": ("2026-12-15", "15 dic 2026"),
"cuerpo": """
<p>Imaginá una marca de cosmética natural que hace una hora de vivo mostrando cremas. Comentarios, corazones, buena onda. Ventas: cero. Al otro día, dos personas compran en la web lo mismo que se mostró.</p>

<h2>El problema: no le diste un motivo para comprar ahora</h2>

<p>No es que el vivo no funcione. Es que si el beneficio está mañana también, la gente lo deja para mañana. Y mañana se olvida.</p>

<p>Cuando el vivo está bien armado, los números cambian: según McKinsey, las empresas que venden en vivo reportan tasas de conversión cercanas al 30 %, hasta diez veces más que en el e-commerce convencional (<a href="https://www.mckinsey.com/capabilities/tech-and-ai/our-insights/its-showtime-how-live-commerce-is-transforming-the-shopping-experience" target="_blank" rel="noopener">McKinsey, 2021</a>). La diferencia no la hace el vivo en sí, sino tener un motivo para comprar en ese momento.</p>

<h2>Vivo catálogo o vivo que vende</h2>

<ul>
<li><strong>Qué muestra:</strong> el vivo catálogo pasa todos los productos, uno tras otro. El vivo que vende muestra pocos productos con una historia.</li>
<li><strong>Oferta:</strong> en el catálogo, la misma que en la web. En el que vende, algo que solo existe en el vivo.</li>
<li><strong>Urgencia:</strong> en el catálogo, ninguna. En el que vende, un cupón de diez minutos o para los primeros cinco.</li>
<li><strong>Tono:</strong> el catálogo se lee. El que vende es un programa: primero entretiene, después vende.</li>
<li><strong>Tienda:</strong> en el catálogo, el cupón se carga después. En el que vende, el cupón funciona en el segundo en que lo nombrás.</li>
</ul>

<h2>La solución: algo que solo exista en el vivo</h2>

<ul>
<li><strong>Una oferta exclusiva:</strong> un producto que se lanza ese día, un precio que no está en la web, o un cupón que dura diez minutos o sirve solo para los primeros cinco.</li>
<li><strong>Pensalo como un programa.</strong> Primero entretiene, después vende.</li>
<li><strong>Del lado técnico:</strong> el cupón tiene que estar cargado y probado en la tienda antes de salir al aire. Si falla en el momento, se pierde la venta y la confianza. En [WooCommerce](servicio-woocommerce.html) y [Tiendanube](servicio-tiendanube.html) se pueden programar cupones con vencimiento y límite de usos.</li>
</ul>

<p>Y si querés que el vivo llegue a gente nueva, sumale el [anuncio en vivo de Meta](nota-anuncios-en-vivo-de-meta-como-usar-tu-vivo-como-anuncio.html).</p>

<h2>Un caso típico</h2>

<p>Una marca pasa de mostrar todo el catálogo a presentar un solo lanzamiento por vivo, con un cupón que dura lo que dura la transmisión. El cupón se prueba en la tienda una hora antes. Las ventas se concentran durante el vivo en lugar de diluirse en la semana.</p>

<h2>Preguntas frecuentes</h2>

<p><strong>¿Cuánto tiene que durar un vivo para vender?</strong></p>

<p>No hay una duración mágica. Importa más tener un momento claro de oferta que estirar el vivo.</p>

<p><strong>¿El cupón conviene en porcentaje o en monto fijo?</strong></p>

<p>Depende del margen. Lo importante es que sea simple de decir en voz alta y de cargar en el checkout.</p>

<p><strong>¿Qué hago si el cupón falla en vivo?</strong></p>

<p>Tené un plan B listo (un link directo con el descuento aplicado) y probalo antes de salir.</p>

<h2>¿Qué ofrecerías en tu negocio que solo se consiga en vivo?</h2>

<p>En Studio Complex armamos tiendas donde el cupón funciona en el segundo en que lo nombrás. [Conocé cómo trabajamos las tiendas online](servicio-tiendas-online.html).</p>
"""
},
{
"slug": "anuncios-en-vivo-de-meta-como-usar-tu-vivo-como-anuncio",
"cat": "Novedades",
"serv": ("servicio-tiendas-online.html", "Tiendas online"),
"titulo": "Anuncios en vivo de Meta: cómo usar tu vivo como anuncio",
"bajada": "Meta permite convertir un vivo en anuncio y mostrarlo a gente nueva mientras estás al aire. Cómo aprovecharlo en una pyme y qué preparar en tu tienda.",
"min": 2,
"portada": "anuncios-en-vivo-de-meta-como-usar-tu-vivo-como-anuncio",
"fecha": ("2026-12-15", "15 dic 2026"),
"cuerpo": """
<p>Imaginá una tienda de ropa de Flores que se prepara toda la semana para el vivo: percheros armados, buena luz, guion. Se conectan 14 personas, tres son de la familia. Es el miedo más común de las pymes con las ventas en vivo: hablarle a una sala vacía.</p>

<h2>El problema: el vivo solo lo ve quien ya te sigue</h2>

<p>Un vivo orgánico llega sobre todo a tus seguidores actuales. Si tu cuenta es chica, la audiencia del vivo también.</p>

<p>En 2026 Meta presentó los anuncios de video en vivo (Live Video Ads) para Facebook e Instagram, que permiten mostrar una transmisión en curso como anuncio a gente que no te sigue. Fuentes: <a href="https://www.mediapost.com/publications/article/418022/" target="_blank" rel="noopener">MediaPost</a> y <a href="https://chainstoreage.com/meta-enables-brands-run-live-shopping-streams-facebook-ads" target="_blank" rel="noopener">Chain Store Age</a>.</p>

<h2>Vivo común o vivo como anuncio</h2>

<ul>
<li><strong>Quién lo ve:</strong> el vivo orgánico, tus seguidores. El vivo como anuncio, tus seguidores y gente nueva.</li>
<li><strong>Dónde aparece:</strong> el orgánico, en tu perfil y en las notificaciones. El anuncio, en el inicio, en historias y en reels.</li>
<li><strong>Botón a la tienda:</strong> en el orgánico no siempre. En el anuncio sí, y lleva directo a comprar.</li>
<li><strong>Pieza extra a producir:</strong> ninguna en los dos casos. El vivo ya es el anuncio.</li>
<li><strong>Costo:</strong> el orgánico es gratis. El anuncio usa presupuesto de pauta.</li>
</ul>

<h2>La solución: dos cosas para hacerlo bien</h2>

<ul>
<li><strong>Programalo con anticipación.</strong> Dejá el anuncio armado unas horas antes para que esté aprobado cuando arrancás.</li>
<li><strong>Mandá el botón a una página donde se pueda comprar sin vueltas.</strong> Si la gente llega desde el vivo a una tienda lenta o con un checkout largo, la oportunidad se pierde. Ahí una [tienda online bien armada](servicio-tiendas-online.html) hace la diferencia.</li>
</ul>

<p>Si todavía no elegiste plataforma, mirá [Tiendanube, Shopify o WooCommerce: cuál conviene](nota-tiendanube-shopify-o-woocommerce.html). Y si vas a sumar pauta, conocé cómo trabajamos las [campañas de anuncios](servicio-campanas-ads.html).</p>

<h2>Un caso típico</h2>

<p>Una marca que ya hace vivos, pero siempre con la misma audiencia, arma el anuncio del vivo con un presupuesto chico, segmentado por zona e intereses. El vivo arranca con gente nueva en la sala, y el botón lleva a la categoría de productos que se muestran ese día, no a la home.</p>

<h2>Preguntas frecuentes</h2>

<p><strong>¿Necesito una cuenta grande para usarlo?</strong></p>

<p>No. Justamente sirve más cuando tu audiencia propia es chica.</p>

<p><strong>¿Tengo que grabar un video aparte para el anuncio?</strong></p>

<p>No. El contenido del anuncio es el vivo mismo.</p>

<p><strong>¿A dónde tiene que llevar el botón?</strong></p>

<p>A la página de los productos que mostrás en el vivo, con compra directa, no a la home.</p>

<h2>¿Tu tienda está lista para recibir ese tráfico?</h2>

<p>En Studio Complex armamos tiendas pensadas para que la persona que llega desde un anuncio compre sin vueltas. [Mirá cómo trabajamos las tiendas online](servicio-tiendas-online.html).</p>
"""
},
{
"slug": "actualizar-woocommerce-11-3-1",
"cat": "Novedades",
"serv": ("servicio-woocommerce.html", "WooCommerce"),
"titulo": "WooCommerce 11.3.1: cómo actualizar sin romper tu tienda",
"bajada": "El 19 de noviembre de 2026 salió una actualización de seguridad de WooCommerce. Qué protege, a quién le cambia algo y cómo actualizar en plena temporada alta sin arriesgar las ventas.",
"min": 4,
"portada": "woo-seguridad",
"fecha": ("2026-11-26", "26 nov 2026"),
"cuerpo": """
<p><strong>En corto:</strong> WooCommerce 11.3.1 salió el 19 de noviembre de 2026 y es una actualización de seguridad, con cambios en la base de datos. Conviene instalarla pronto, pero sin apuro a ciegas: copia de seguridad, prueba en una copia de la tienda y una compra de punta a punta antes de pasarla a la tienda real. Si tu tienda es headless o usás Stripe, hay dos puntos extra para revisar.</p>

<h2>Qué trae la versión 11.3.1</h2>
<p>Según las notas oficiales de WooCommerce, es un parche enfocado en seguridad que toca casi todas las partes sensibles de una tienda:</p>
<ul>
<li><strong>Checkout y pedidos:</strong> controles más firmes de dirección y zonas de venta, en el checkout clásico y en el de bloques. También mejora los cálculos de envío e impuestos y el control del stock reservado.</li>
<li><strong>Cupones:</strong> se respetan mejor los límites de uso, los límites por cliente y las restricciones por email.</li>
<li><strong>Cuentas y privacidad:</strong> mejor verificación de email y manejo de credenciales. Los links de pedidos y las páginas de seguimiento muestran menos datos de clientes a quien no corresponde.</li>
<li><strong>Permisos:</strong> controles de acceso más estrictos en la Store API y en las operaciones de pedidos por REST.</li>
<li><strong>Productos y datos:</strong> más protección para productos sin publicar, importaciones CSV más seguras y exportaciones de Analytics y logs que esconden mejor los datos sensibles.</li>
</ul>

<h2>¿A quién le cambia algo?</h2>
<p>A la mayoría de las tiendas, nada visible: actualizan y siguen vendiendo. Hay tres casos que conviene mirar antes:</p>
<ul>
<li><strong>Tiendas headless.</strong> Si el frente de tu tienda vive en otro dominio y manda la sesión del cliente a la Store API, ahora ese dominio tiene que estar permitido en WordPress. Si no lo agregás, el carrito o el login pueden dejar de funcionar.</li>
<li><strong>Temas con plantillas propias.</strong> La confirmación de email en Mi cuenta suma una plantilla nueva. Si tu tema pisa las plantillas de WooCommerce, revisá que esa pantalla se vea bien.</li>
<li><strong>Integraciones con roles a medida.</strong> Un endpoint viejo de opciones ahora pide el permiso <em>manage_woocommerce</em>. Si un sistema externo entra con un usuario que solo gestiona pedidos, puede empezar a fallar.</li>
</ul>

<blockquote>Una actualización de seguridad no se posterga. Pero tampoco se instala un viernes a la noche en plena temporada alta sin probarla.</blockquote>

<h2>Cómo actualizar sin arriesgar las ventas</h2>
<ul>
<li><strong>Hacé una copia de seguridad completa</strong> de archivos y base de datos. Esta versión trae cambios en la base, así que es el paso que no se saltea.</li>
<li><strong>Probala en una copia de la tienda</strong> (staging), con los mismos plugins y el mismo tema.</li>
<li><strong>Comprá de punta a punta</strong> en esa copia: carrito, cupón, envío, cada medio de pago y el mail de confirmación.</li>
<li><strong>Elegí un horario de pocas ventas</strong> para pasarla a la tienda real y repetí una compra de prueba apenas termine.</li>
<li><strong>Revisá los plugins de pago</strong> y que estén en su última versión (el punto siguiente).</li>
</ul>

<h2>Si usás Stripe, revisá también esto</h2>
<p>WooCommerce publicó aparte un aviso de seguridad del plugin de Stripe. Pide actualizarlo a la versión 11.2.0 (o 11.1.2 si tenés que quedarte en esa rama). Corrige problemas que, en el peor caso, podían permitir compras fraudulentas. WooCommerce aclara que no tiene evidencia de que se hayan aprovechado.</p>
<p>Además, la versión 10.9.0 de ese plugin podía guardar en los datos del pedido la contraseña nueva del cliente, en texto plano. Pasaba solo si se cumplían tres condiciones: checkout clásico con botones de pago exprés, cuenta creada en el checkout y pago con Apple Pay o Google Pay. Las versiones nuevas borran esos datos solas, pero no cambian las contraseñas. Si tu tienda estuvo en ese caso, WooCommerce recomienda revisar copias de seguridad y exportaciones de pedidos, y pedirle a esos clientes que cambien su contraseña.</p>

<h2>Cómo te ayudamos</h2>
<p>Armamos y mantenemos tiendas en WooCommerce: actualizaciones probadas en una copia antes de tocar la tienda real, revisión de plugins de pago y control del checkout después de cada cambio. Si no sabés en qué versión está tu tienda o preferís no hacerlo solo en plena temporada, escribinos y lo miramos.</p>

<h2>Fuentes</h2>
<ul>
<li>WooCommerce, <a href="https://developer.woocommerce.com/2026/11/19/woocommerce-11-3-1/" target="_blank" rel="noopener">notas de la versión 11.3.1</a> (19 de noviembre de 2026).</li>
<li>WooCommerce, <a href="https://developer.woocommerce.com/2026/11/11/stripe-gateway-security-update/" target="_blank" rel="noopener">aviso de seguridad del plugin de Stripe</a> (11 de noviembre de 2026).</li>
</ul>
"""
},
{
"slug": "chatgpt-anuncios-argentina",
"cat": "Novedades",
"serv": ("servicio-campanas-ads.html", "Campañas de Ads"),
"titulo": "ChatGPT ya vende anuncios en Argentina: qué significa para tu empresa",
"bajada": "Desde el 21 de octubre de 2026, las empresas argentinas pueden pagar para aparecer en ChatGPT. Qué se anunció, quién ve los anuncios y qué conviene hacer antes de poner plata.",
"min": 4,
"portada": "novedades",
"fecha": ("2026-11-20", "20 nov 2026"),
"cuerpo": """
<p><strong>En corto:</strong> desde el 21 de octubre de 2026, las empresas argentinas pueden pagar para aparecer en ChatGPT, con el administrador de anuncios de OpenAI o a través de socios. Los anuncios se muestran de a poco y solo a adultos que usan los planes Gratis y Go. Conviene probar con poco y, mientras tanto, trabajar lo que no se paga: que ChatGPT entienda tu web y te pueda recomendar.</p>

<h2>Qué se anunció</h2>
<p>OpenAI empezó a vender anuncios en ChatGPT este año, por etapas. En mayo abrió el administrador de anuncios en autoservicio para Estados Unidos. El 31 de agosto sumó India, Europa, Medio Oriente y el norte de África. Y el 21 de octubre anunció 26 países más, entre ellos Argentina, Chile, Colombia y Perú, con lo que los anuncios llegan a 89 mercados.</p>
<p>Los anuncios aparecen junto a las respuestas, marcados como patrocinados, según el tema de la conversación.</p>

<h2>¿Aplica en Argentina?</h2>
<p>Sí, desde el 21 de octubre de 2026. Algunos datos para tener en cuenta:</p>
<ul>
<li><strong>Cómo se compra:</strong> con el administrador de anuncios de OpenAI, en autoservicio, o a través de socios tecnológicos.</li>
<li><strong>Cómo se paga:</strong> por impresiones, por clic o con optimización a conversiones. Para las campañas por clic, según Forbes Argentina, la referencia sugerida para empezar es de 3 a 5 dólares por clic. Es una referencia, no un precio fijo.</li>
<li><strong>Quién los ve:</strong> adultos de los planes Gratis y Go. Los planes Plus, Pro y los de empresas no ven anuncios.</li>
<li><strong>Cuándo:</strong> la llegada es gradual, así que no todos los usuarios los ven todavía.</li>
</ul>

<h2>Qué cambia para tu negocio</h2>
<p>Hay gente que ya le pregunta a ChatGPT antes de comprar: qué producto elegir, qué negocio le conviene, a quién contratar. Hasta ahora, la única forma de aparecer en esas respuestas era que el asistente encontrara tu empresa y la considerara una buena recomendación. Ahora existe también un camino pago.</p>
<p>Para una tienda online o una empresa de servicios, eso abre un canal nuevo para llegar a gente que ya está decidiendo. Pero es un canal joven: hay poca información sobre cuánto rinde en nuestro mercado, y cada rubro va a responder distinto.</p>

<blockquote>Que se pueda pagar para aparecer no reemplaza lo otro. Si ChatGPT no entiende qué vendés y dónde, el anuncio llega a una web que no convence.</blockquote>

<h2>Qué hacer ahora</h2>
<ul>
<li><strong>Ordená tu web para que ChatGPT la entienda.</strong> Qué vendés, en qué zona, con qué condiciones y precios claros. Es lo que lee el asistente para recomendarte, pagues o no.</li>
<li><strong>Medí cuántas visitas te llegan desde ChatGPT.</strong> En Google Analytics se puede ver cuánta gente entra desde ChatGPT y otros asistentes. Si ya llegan visitas sin pagar, es una buena señal de que el canal te sirve.</li>
<li><strong>Si vas a probar, empezá chico y medido.</strong> Como con cualquier canal nuevo: un presupuesto acotado, un objetivo claro (consultas, ventas) y la medición funcionando antes de subir la inversión.</li>
</ul>

<h2>Cómo te ayudamos</h2>
<p>Trabajamos las dos partes: que tu web y tu tienda estén preparadas para que los buscadores y los asistentes de IA las entiendan, y las campañas pagas con la medición lista desde el primer día. Si querés ver si te conviene probar este canal, escribinos y lo miramos con tu caso.</p>

<h2>Fuentes</h2>
<ul>
<li>OpenAI, <a href="https://openai.com/index/chatgpt-ads-expands-26-new-countries/" target="_blank" rel="noopener">anuncio de la llegada de ChatGPT Ads a 26 países más</a> (21 de octubre de 2026).</li>
<li>Forbes Argentina, <a href="https://www.forbesargentina.com/today/chatgpt-empieza-mostrar-publicidad-argentina-como-funciona-nuevo-negocio-openai-cuanto-cuesta-anunciar-n100809" target="_blank" rel="noopener">cómo funciona la publicidad de ChatGPT en Argentina y cuánto cuesta anunciar</a>.</li>
<li>Infobae y Mobile Time, coberturas del 21 y 22 de octubre de 2026.</li>
</ul>
"""
},
{
"slug": "lanzar-producto-o-servicio-con-marca-personal",
"cat": "Marca personal",
"serv": ("servicio-desarrollo-web.html", "Desarrollo Web"),
"titulo": "Cómo lanzar un producto o un servicio con tu marca personal",
"bajada": "Un curso, una mentoría o una consultoría necesitan más que seguidores. Estos son los pasos, en orden, para pasar de la audiencia a las ventas.",
"min": 6,
"portada": "marca",
"fecha": ("2026-10-06", "6 oct 2026"),
"cuerpo": """
<p><b>Respuesta corta:</b> para lanzar algo con tu marca personal necesitás cinco cosas, en este orden: una oferta que se entienda en una frase, una página propia que la explique, una forma de medir qué funciona, tráfico que no dependa de una sola red social y un seguimiento de cada consulta. Las redes traen atención. La web es donde esa atención se convierte en venta.</p>

<h2>1. Una oferta que se entienda en una frase</h2>
<p>Antes de pensar en diseño o en anuncios, escribí en una línea qué vendés, para quién y qué cambia en esa persona después de comprarte. "Mentoría de ocho semanas para que un diseñador consiga sus primeros clientes" funciona. "Acompañamiento integral de crecimiento profesional" no le dice nada a nadie. Si la frase no sale clara, ningún sitio la va a arreglar.</p>

<h2>2. Una página propia, no el link de la bio</h2>
<p>Un link con ocho botones obliga a elegir antes de entender. Lo que convierte es una página que cuente, en este orden: qué es, para quién es, qué incluye, cuánto cuesta o cómo se accede, y un único botón para dar el siguiente paso. Cuando el contenido ya está definido, una página así se puede tener lista en 48 horas. Lo que más demora no es la web: es decidir la oferta.</p>

<h2>3. Tu nombre y tu dominio, que son tuyos</h2>
<p>Una marca personal vive de que te encuentren por tu nombre. Registrá el dominio con tu nombre o el de tu proyecto, y armá la web para que, al buscarte en Google, aparezca primero tu sitio y no un perfil que no controlás. Un sitio bien armado también le explica a los buscadores y a las herramientas de IA quién sos, qué ofrecés y dónde trabajás, y eso suma para que te recomienden.</p>

<h2>4. Medir desde el primer día</h2>
<p>Si lanzás sin medir, no vas a saber cuál publicación trajo consultas ni cuánto costó cada una. Alcanza con saber cuántas personas llegan a la página, cuántas tocan el botón de WhatsApp o completan el formulario, y desde dónde vinieron. Con eso, la segunda semana ya decidís con datos y no por intuición.</p>

<h2>5. Tráfico que no dependa de un algoritmo</h2>
<p>Publicar contenido ayuda, pero un cambio en la red social puede dejarte sin alcance de un día para el otro. Combiná tres fuentes: contenido orgánico, una pauta chica en Meta o Google que lleve directo a tu página, y una lista de contactos propia (email o WhatsApp) para volver a hablarles. Para un lanzamiento, una pauta acotada y bien medida suele dar más información que meses de publicaciones.</p>

<h2>6. Responder rápido y dar seguimiento</h2>
<p>En servicios y mentorías, la venta casi siempre se cierra por conversación. Quien escribe y no recibe respuesta en el día, compra en otro lado. Dejá un único canal de contacto, respondé con un mensaje que ordene los próximos pasos y anotá cada consulta con su origen y su estado. Es un trabajo simple, pero es donde más ventas se pierden.</p>

<h2>Errores que vemos seguido</h2>
<ul>
<li>Lanzar sin página propia y mandar todo a mensajes directos.</li>
<li>Explicar la trayectoria y no el resultado que consigue el cliente.</li>
<li>Pagar anuncios sin haber definido qué se mide.</li>
<li>Tener tres ofertas distintas en la misma página.</li>
<li>No contestar las consultas fuera del horario de trabajo.</li>
</ul>

<blockquote>Tu marca personal consigue que te presten atención. Tu sitio consigue que esa atención termine en una venta.</blockquote>

<h2>Por dónde empezar esta semana</h2>
<p>Escribí la oferta en una frase, definí el único botón que querés que la gente toque y armá la página alrededor de eso. Todo lo demás (anuncios, contenido, automatizaciones) se apoya en esa base. Si querés que la armemos juntos, la web, el posicionamiento y las campañas son justo lo que hacemos.</p>
"""
},
{
"slug": "cuanto-cuesta-una-tienda-online",
"cat": "Tiendas online",
"serv": ("servicio-tiendas-online.html", "Tiendas Online"),
"titulo": "¿Cuánto cuesta una tienda online? Qué mueve el precio",
"bajada": "No hay un precio único, pero sí cuatro cosas que lo explican. Si las conocés antes de pedir presupuestos, vas a comparar mejor.",
"min": 5,
"portada": "costo",
"fecha": ("2026-10-06", "6 oct 2026"),
"cuerpo": """
<p><b>Respuesta corta:</b> el costo de una tienda online depende de cuatro cosas: el diseño, la cantidad de productos, las funciones que necesites y la plataforma que uses. Por eso no existe un precio fijo para todos, y desconfiá de quien te lo da sin preguntarte nada. Lo que sí tenés que pedir es un presupuesto cerrado por escrito y saber qué se paga aparte.</p>

<h2>1. El diseño: plantilla o a medida</h2>
<p>Una tienda sobre una plantilla ordenada, con tu logo y tus colores, sale menos que una diseñada y programada para tu negocio. A medida vale la pena cuando la plantilla te limita de verdad. Un ejemplo: una tienda de accesorios con más de ochocientos productos y sesenta y nueve categorías necesitaba un menú con foto por categoría, que la plataforma no trae y hubo que programar.</p>

<h2>2. La cantidad de productos y cómo vienen cargados</h2>
<p>Cargar diez productos y cargar quinientos no es el mismo trabajo. Si ya los tenés en una planilla, con variantes y stock, se importan juntos. Lo que más mueve el plazo y el trabajo son las fotos y los datos: cuanto más listo llegue ese material, menos cuesta y menos tarda.</p>

<h2>3. Las funciones que necesitás</h2>
<p>Medios de pago, envíos, cuotas, cupones, integración con un sistema de gestión, venta por mayor y por menor, varios idiomas. Cada función suma trabajo de configuración o de programación. Conviene arrancar con lo imprescindible y sumar el resto cuando las ventas lo justifiquen.</p>

<h2>4. La plataforma, que se paga aparte</h2>
<p>Tiendanube, Shopify y WooCommerce tienen costos distintos: un abono mensual, comisiones por venta o el hosting y los plugins. Ese abono lo pagás directo a la plataforma y no forma parte del trabajo de armado. Antes de elegir, sumá lo que vas a pagar por mes, no solo lo que cuesta empezar. Si todavía no elegiste, mirá <a href="nota-tiendanube-shopify-o-woocommerce.html">cómo elegir entre Tiendanube, Shopify y WooCommerce</a>.</p>

<h2>Qué tiene que incluir un buen presupuesto</h2>
<ul>
<li>Qué se entrega: catálogo, medios de pago, páginas y capacitación para que la manejes vos.</li>
<li>Un cronograma con fechas. Una tienda completa suele llevar entre 3 y 6 semanas.</li>
<li>Qué queda a tu nombre: la cuenta de la plataforma, el dominio y los medios de cobro tienen que ser tuyos.</li>
<li>Qué se paga aparte y cada cuánto.</li>
<li>Cuántas rondas de ajustes incluye después del lanzamiento.</li>
</ul>

<blockquote>El presupuesto más barato no es el que menos cuesta: es el que no te deja costos escondidos para después.</blockquote>

<h2>Cómo lo hacemos nosotros</h2>
<p>En Studio Complex cada tienda se cotiza a medida. Después de una primera reunión te pasamos un precio cerrado por escrito, con el cronograma y lo que queda aparte. Sin sorpresas a mitad de camino.</p>
"""
},
{
"slug": "cuanto-tarda-en-posicionar-una-web-en-google",
"cat": "SEO",
"serv": ("servicio-seo-tecnico.html", "SEO Técnico"),
"titulo": "¿Cuánto tarda una web en posicionar en Google?",
"bajada": "Algunas mejoras se notan en semanas y otras llevan meses. Te contamos qué esperar en cada etapa y qué no creerle a quien promete el primer puesto.",
"min": 5,
"portada": "tiempos",
"fecha": ("2026-10-06", "6 oct 2026"),
"cuerpo": """
<p><b>Respuesta corta:</b> los arreglos técnicos de un sitio se notan en semanas, cuando Google vuelve a recorrerlo. Subir posiciones en búsquedas con competencia lleva meses. Y nadie puede garantizarte el primer puesto, porque el orden lo decide Google.</p>

<h2>Primeras semanas: lo técnico</h2>
<p>Lo primero es lo que impide que Google entienda tu sitio: páginas que no se indexan, direcciones duplicadas, carga lenta, títulos y descripciones vacíos, datos estructurados que faltan. Cuando se corrige, Google tiene que volver a visitar las páginas para registrar el cambio, y eso tarda días o semanas según el tamaño del sitio. Es la etapa en la que más rápido se ve movimiento.</p>

<h2>Del primer al tercer mes: aparecer en búsquedas concretas</h2>
<p>Con la base ordenada, el sitio empieza a aparecer en búsquedas específicas, sobre todo las de tu zona o las muy puntuales de tu rubro. Todavía no es el momento de esperar un salto en ventas, pero ya se ve en Search Console qué búsquedas traen gente y cuáles están cerca de dar el salto.</p>

<h2>Del tercer mes en adelante: competir por las búsquedas difíciles</h2>
<p>Las búsquedas con mucha competencia se ganan con tiempo: contenido útil, enlaces de otros sitios y un sitio que funcione bien. Acá no hay atajos, y por eso el SEO se piensa como un trabajo continuo y no como un arreglo de una vez.</p>

<h2>Qué hace que tarde más o menos</h2>
<ul>
<li><b>La competencia del rubro:</b> posicionar "abogado" tiene otro costo que posicionar un servicio de nicho en tu ciudad.</li>
<li><b>La antigüedad y el estado del sitio:</b> un dominio con historia y sin errores parte con ventaja.</li>
<li><b>El tamaño:</b> más páginas implican más tiempo para que Google las recorra.</li>
<li><b>Si publicás contenido nuevo:</b> el blog suma cuando tus clientes investigan mucho antes de comprar, pero no siempre hace falta.</li>
</ul>

<h2>SEO y Google Ads: cuándo usar cada uno</h2>
<p>Con Ads pagás por cada clic y aparecés desde el primer día. Con SEO aparecés sin pagar el clic, pero lleva más tiempo. Lo ideal es combinarlos: la pauta trae ventas ahora mientras el posicionamiento crece. Si querés ver cómo ordenarlo, leé <a href="nota-seo-tecnico-antes-que-el-contenido.html">por qué el SEO técnico va antes que escribir notas</a>.</p>

<blockquote>Desconfiá de quien te promete el primer puesto: lo que se puede garantizar es que tu sitio cumpla lo que Google pide y que midas cómo evoluciona cada mes.</blockquote>

<h2>Cómo medir si va bien</h2>
<p>Mirá tres datos en Search Console: cuántas páginas están indexadas, cuántas búsquedas muestran tu sitio y en qué posición promedio aparecés. Si los tres suben mes a mes, el trabajo está funcionando aunque las ventas todavía no se noten.</p>
"""
},
{
"slug": "wordpress-o-webflow-cuando-conviene-migrar",
"cat": "Desarrollo web",
"serv": ("servicio-desarrollo-web.html", "Desarrollo Web"),
"titulo": "WordPress o Webflow: cuándo conviene migrar",
"bajada": "Ninguna de las dos es mejor en general. Lo que importa es cuánto trabajo de mantenimiento te genera hoy y qué necesita crecer mañana.",
"min": 5,
"portada": "wpwebflow",
"fecha": ("2026-10-06", "6 oct 2026"),
"cuerpo": """
<p><b>Respuesta corta:</b> conviene migrar de WordPress a Webflow cuando mantener el sitio se volvió una tarea fija (actualizar plugins, aplicar parches de seguridad) y cuando publicar contenido nuevo exige que alguien programe. Si tu WordPress funciona bien y lo manejás sin problemas, no hay motivo para mudarlo.</p>

<h2>Cuándo WordPress sigue siendo buena idea</h2>
<ul>
<li>Tu sitio es sencillo y casi no cambia.</li>
<li>Ya tenés un equipo o un proveedor que lo mantiene al día.</li>
<li>Necesitás una función muy específica que solo existe como plugin.</li>
<li>Vendés con WooCommerce y funciona bien.</li>
</ul>

<h2>Las señales de que es momento de migrar</h2>
<ul>
<li><b>El mantenimiento es una rutina fija:</b> cada mes hay plugins que actualizar y parches que aplicar.</li>
<li><b>Muchos plugins, muchas puertas:</b> cuantos más tiene el sitio, más entradas posibles para un problema de seguridad.</li>
<li><b>Cada página nueva se arma desde cero:</b> si tu oferta crece, esa cuenta no cierra.</li>
<li><b>Querés cargar contenido sin programar:</b> con un CMS bien armado, sumar una solución o un artículo es cargar un registro.</li>
</ul>

<h2>Un caso real: Marker</h2>
<p>Marker vende tecnología geoespacial a empresas de toda Latinoamérica y trabaja con HERE, CARTO y Precisely, además de desarrollos propios. Su sitio vivía en WordPress y todo eso entraba en una única página de soluciones. Lo migramos a Webflow y lo reordenamos: una página por cada capacidad, colecciones de CMS para que el contenido crezca sin rehacer nada y tres idiomas (español, inglés y portugués). El problema de fondo no era la plataforma: era la estructura. Podés ver <a href="caso-marker-webflow.html">el caso completo</a>.</p>

<h2>Lo que no se pierde si se hace bien</h2>
<p>El miedo más común es perder el posicionamiento. Una migración bien hecha mantiene las direcciones o las redirige, conserva los títulos y los textos que ya rinden, y revisa la indexación después de publicar. Por eso conviene empezar entendiendo qué hay antes de tocar nada.</p>

<h2>Cómo decidirlo en una tarde</h2>
<ul>
<li>Anotá cuánto tiempo al mes se va en mantener el sitio.</li>
<li>Listá qué contenido nuevo querés sumar en el próximo año.</li>
<li>Preguntate si quien lo hace hoy puede hacerlo sin programar.</li>
</ul>

<blockquote>No migres por moda. Migrá cuando la plataforma actual te cueste más tiempo del que te devuelve.</blockquote>
"""
},
{
"slug": "google-ads-en-rubros-con-restricciones",
"cat": "Publicidad",
"serv": ("servicio-campanas-ads.html", "Campañas de Ads"),
"titulo": "Google Ads en un rubro con restricciones: cómo evitar que te suspendan la cuenta",
"bajada": "Hay rubros que Google deja vender pero casi no deja publicitar. Con una estructura cuidadosa se puede pautar sin poner en riesgo la cuenta.",
"min": 5,
"portada": "restringido",
"fecha": ("2026-10-06", "6 oct 2026"),
"cuerpo": """
<p><b>Respuesta corta:</b> sí se puede hacer Google Ads en un rubro con restricciones, pero hay que cuidar tres cosas: que los anuncios cumplan la política, que no se acumulen rechazos y que la tienda de destino también cumpla. Lo que se juega no es un anuncio suelto, sino la cuenta entera, porque recuperarla después de una suspensión es muy difícil.</p>

<h2>Por qué es distinto en estos rubros</h2>
<p>En los rubros restringidos los anuncios quedan limitados por política todo el tiempo, y cada anuncio nuevo pasa por una revisión que puede rechazarlo. Además, quedan afuera algunos de los formatos más usados en comercio electrónico, así que toda la inversión tiene que entrar por los que sí están habilitados.</p>

<h2>Cuatro decisiones que sostienen la cuenta</h2>
<ul>
<li><b>Separar por zona:</b> una campaña para el radio del local y otra para el resto del país, con presupuestos aparte. Así se corrige una sin afectar a la otra.</li>
<li><b>Elegir bien las búsquedas:</b> que el aviso aparezca solo en búsquedas muy parecidas a las elegidas, nunca en cualquier cosa relacionada.</li>
<li><b>Excluir lo que no corresponde:</b> una lista de términos bloqueados que se revisa todos los meses con las búsquedas reales, no una lista armada una sola vez.</li>
<li><b>Mirar el estado de políticas:</b> revisar seguido qué anuncios quedaron limitados y por qué. Un rechazo se corrige; una racha sin mirar termina mal.</li>
</ul>

<h2>No te olvides de la tienda</h2>
<p>Google mira la página de destino además del anuncio. Si el catálogo o la ficha de producto no cumplen, el anuncio puede caerse aunque el texto esté bien. Revisar la tienda forma parte del trabajo de la campaña.</p>

<h2>Medir de verdad</h2>
<p>Hay que comprobar que las ventas que marca Google coincidan con las de la tienda, y seguir el saldo y los impuestos que no figuran en el panel. Sin esos controles, la inversión se decide a ciegas.</p>

<h2>Un caso real</h2>
<p>Le llevamos las campañas a un comercio de un rubro con la mitad de los formatos bloqueados. La cuenta publica desde julio y no tuvo una sola suspensión. Con 40.618 impresiones obtuvo 2.469 clics, un CTR de 6,1 %. Los números están en <a href="caso-retail-rubro-restringido.html">el caso completo</a>.</p>

<blockquote>En un rubro restringido, lo más caro no es un clic: es empezar de nuevo con una cuenta nueva.</blockquote>

<h2>Antes de arrancar</h2>
<p>Dejá medido lo básico y definí cuánto estás dispuesto a invertir. Para eso sirve <a href="nota-antes-de-invertir-en-google-ads.html">esta lista de qué dejar medido antes de poner un peso en Google Ads</a>.</p>
"""
},
{
"slug": "vender-cursos-online-con-acceso-automatico",
"cat": "Tiendas online",
"serv": ("servicio-tiendas-online.html", "Tiendas Online"),
"titulo": "Cómo vender cursos online con acceso automático para el alumno",
"bajada": "Que el alumno pague y entre al aula sin que nadie lo habilite es posible, y no hace falta una plataforma que te cobre por cada inscripto.",
"min": 5,
"portada": "cursos",
"fecha": ("2026-10-06", "6 oct 2026"),
"cuerpo": """
<p><b>Respuesta corta:</b> para vender cursos con acceso automático necesitás tres piezas conectadas: una tienda que cobre, un aviso automático cuando el pago se acredita y un aula virtual que dé de alta al alumno. Si las tres están enlazadas, quien compra entra al aula en segundos, a cualquier hora, sin que nadie de tu equipo haga nada.</p>

<h2>El problema de hacerlo a mano</h2>
<p>Cuando cada venta termina en trabajo manual (revisar que el pago esté acreditado, crear el usuario, mandar los accesos por mail), el que compra a las once de la noche quiere entrar esa misma noche. Si tiene que esperar hasta mañana, empieza a dudar de la compra.</p>

<h2>Las dos formas de resolverlo</h2>
<ul>
<li><b>Una plataforma de cursos con abono mensual:</b> es rápida de arrancar, pero suele cobrar por alumno, así que el costo sube justo cuando el negocio empieza a andar.</li>
<li><b>Una tienda propia conectada a un aula:</b> el esfuerzo está al principio, y después vender diez o vender mil cuesta el mismo trabajo.</li>
</ul>

<h2>Cómo funciona el circuito</h2>
<ul>
<li><b>Compra:</b> el alumno elige el curso en la tienda y paga con los medios de pago que ya trae la plataforma, como tarjeta, transferencia o cuotas.</li>
<li><b>Aviso:</b> cuando el pago se acredita, la tienda manda un aviso automático con los datos de la compra. En la jerga se llama webhook.</li>
<li><b>Alta:</b> una herramienta de automatización, como Make, recibe el aviso, ve qué curso compró y quién es, y hace los pasos que antes hacía una persona.</li>
<li><b>Acceso:</b> el alumno queda matriculado y puede empezar a cursar.</li>
</ul>

<h2>Qué ganás</h2>
<ul>
<li>Acceso inmediato, sea martes al mediodía o domingo a la madrugada.</li>
<li>Un aula con tu marca y tu dominio, no dentro de la plataforma de otro.</li>
<li>Sin comisión por cada inscripción.</li>
<li>Menos tareas repetitivas para tu equipo.</li>
</ul>

<h2>Un caso real</h2>
<p>Le armamos a un cliente una tienda en Tiendanube para vender sus cursos y la conectamos con su aula virtual. Cuando alguien compra, el sistema lo da de alta y le abre el acceso solo. Está contado en <a href="caso-plataforma-de-cursos.html">el caso completo</a>.</p>

<blockquote>Un alumno que entra en segundos después de pagar es un alumno que no se arrepiente.</blockquote>

<h2>Qué tener listo antes de arrancar</h2>
<p>Definí qué cursos vendés y a qué precio, tené los contenidos cargados o por cargar en el aula, y elegí la plataforma de tienda. Si estás en duda, te servirá <a href="nota-tiendanube-shopify-o-woocommerce.html">esta comparación entre Tiendanube, Shopify y WooCommerce</a>.</p>
"""
},
{
"slug": "senales-web-necesita-redisenio",
"cat": "Desarrollo web",
"serv": ("servicio-desarrollo-web.html", "Desarrollo Web"),
"titulo": "Cinco señales de que tu web ya no está a la altura de tu empresa",
"bajada": "La empresa creció, cambió lo que vende y hasta el equipo es otro. Si la web sigue igual que hace años, está contando una historia que ya no es la tuya.",
"min": 5,
"portada": "web",
"cuerpo": """
<p>Casi nadie rediseña su sitio porque se aburrió del color. Se rediseña porque el sitio empezó a jugar en contra: el cliente llega, no entiende qué hacés o no encuentra cómo escribirte, y se va a la competencia sin que te enteres. Estas son las cinco señales que más vemos.</p>

<h2>1. Tus vendedores mandan el PDF en vez del link</h2>
<p>Si cuando un cliente pide información tu equipo prefiere mandar una presentación o un catálogo en PDF, es porque la web no explica bien lo que vendés. El sitio tendría que ser lo primero que compartís, no lo que evitás compartir.</p>

<h2>2. En el teléfono se ve chico, lento o desarmado</h2>
<p>La mayoría de las visitas llegan desde el celular, muchas veces con datos móviles. Abrí tu sitio en tu teléfono, fuera del wifi de la oficina, y contá cuánto tarda en mostrar algo útil. Si tenés que hacer zoom para leer o el botón de contacto queda escondido, el sitio está pensado para una pantalla que tu cliente no usa.</p>

<h2>3. Para cambiar un precio o una foto tenés que llamar a alguien</h2>
<p>Una web que no podés actualizar vos envejece rápido. Si cada cambio depende de un proveedor que tarda una semana, el sitio termina con precios viejos, servicios que ya no das y novedades de hace dos años.</p>

<h2>4. No sabés cuántas consultas trae por mes</h2>
<p>Si no tenés medido cuántas personas tocan el botón de WhatsApp o completan el formulario, no podés saber si la web funciona. Y lo que no se mide no se mejora: cualquier decisión sobre el sitio pasa a ser una cuestión de gusto.</p>

<h2>5. La web habla de la empresa y no del cliente</h2>
<p>"Somos una empresa líder con años de trayectoria" no le dice nada al que busca resolver un problema. El que entra quiere saber tres cosas en pocos segundos: qué hacés, si es para él y cómo empezar. Si la primera pantalla no responde eso, el resto del sitio no importa.</p>

<blockquote>Una buena web no se mide por lo linda que es. Se mide por cuántas personas terminan escribiéndote.</blockquote>

<h2>Qué hacer si te reconociste en dos o más</h2>
<p>No siempre hace falta tirar todo y empezar de cero. A veces alcanza con reordenar el contenido, acelerar la carga y dejar el contacto siempre a mano. Otras veces conviene migrar a otra plataforma. Lo primero es mirar el sitio con datos: qué páginas se visitan, desde dónde llegan y dónde se van.</p>
"""
},
{
"slug": "tiendanube-shopify-o-woocommerce",
"cat": "Tiendas online",
"serv": ("servicio-tiendas-online.html", "Tiendas Online"),
"titulo": "Tiendanube, Shopify o WooCommerce: cómo elegir la plataforma de tu tienda",
"bajada": "Las tres sirven para vender online. La diferencia está en cuánto pagás por mes, en qué países vendés y en quién va a manejar la tienda todos los días.",
"min": 6,
"portada": "tiendas",
"cuerpo": """
<p>La pregunta que más nos hacen antes de armar una tienda es cuál plataforma conviene. No hay una respuesta única, pero sí hay tres preguntas que la ordenan: dónde vendés, cuántos productos tenés y quién va a cargar los pedidos y los precios.</p>

<h2>Tiendanube: rápida de arrancar y pensada para la región</h2>
<p>Tiene integrados los medios de pago y de envío que se usan en Latinoamérica, y el panel es simple para cualquier persona del equipo. Es la opción más directa si vendés en un solo país y querés salir a vender rápido. Cuando necesitás algo que la plataforma no trae, se puede programar a medida sobre el tema.</p>

<h2>Shopify: muy completa, con miles de aplicaciones</h2>
<p>Brilla cuando vendés en varios países o en varias monedas, o cuando necesitás funciones avanzadas que resuelve una aplicación de su tienda. Tiene un costo mensual más alto y varias funciones se pagan aparte, así que conviene hacer bien la cuenta antes de elegirla.</p>

<h2>WooCommerce: la tienda dentro de WordPress</h2>
<p>No tiene abono de plataforma: pagás el alojamiento y los complementos que uses. Es muy flexible para catálogos con reglas propias, como precios mayoristas o productos a medida, y se integra con el contenido de un sitio WordPress. A cambio, necesita más mantenimiento técnico.</p>

<h2>Las preguntas que ordenan la decisión</h2>
<ul>
<li><strong>¿En cuántos países vendés?</strong> Uno solo: Tiendanube o WooCommerce. Varios: Shopify.</li>
<li><strong>¿Quién la va a manejar?</strong> Si es alguien sin perfil técnico, conviene la plataforma más simple.</li>
<li><strong>¿Tu catálogo tiene reglas especiales?</strong> Mayorista, cotización o productos configurables suelen pedir WooCommerce o desarrollo a medida.</li>
<li><strong>¿Cuánto podés pagar por mes?</strong> Sumá el abono, las comisiones por venta y las aplicaciones que vas a necesitar.</li>
</ul>

<blockquote>La mejor plataforma es la que tu equipo va a poder manejar solo, sin depender de nadie para subir un producto.</blockquote>

<h2>Si ya tenés tienda y te queda chica</h2>
<p>Mudarse de plataforma es posible sin empezar de cero: se pasan productos, fotos y categorías, y se redirigen las direcciones viejas para no perder lo que ya tenías posicionado en Google. La clave es tener la tienda nueva lista antes de apagar la vieja.</p>

<p>Si ya te decidiste, mirá cómo armamos tiendas en <a href="servicio-tiendanube.html">Tiendanube</a>, en <a href="servicio-shopify.html">Shopify</a> o en <a href="servicio-woocommerce.html">WooCommerce</a>: qué incluye cada una, cuánto tarda, la migración desde otra plataforma y las automatizaciones.</p>
"""
},
{
"slug": "seo-tecnico-antes-que-el-contenido",
"cat": "SEO",
"serv": ("servicio-seo-tecnico.html", "SEO Técnico"),
"titulo": "Por qué el SEO técnico va antes que escribir notas para Google",
"bajada": "Publicar contenido en un sitio que Google no puede leer bien es como imprimir folletos y dejarlos en un cajón. Primero se ordena la casa.",
"min": 5,
"portada": "seo",
"cuerpo": """
<p>Cuando alguien quiere aparecer en Google, lo primero que suele hacer es escribir notas para un blog. No está mal, pero si el sitio tiene problemas técnicos, esas notas no van a rendir. El SEO técnico es lo que le permite a Google encontrar, entender y mostrar tu sitio.</p>

<h2>Que Google encuentre todas tus páginas</h2>
<p>Es más común de lo que parece: páginas importantes que Google nunca indexó porque no tienen enlaces internos, porque quedaron bloqueadas por error o porque el sitio no tiene un mapa ordenado. En Search Console se ve qué páginas están en Google y cuáles no, y por qué.</p>

<h2>Que entienda de qué trata cada una</h2>
<p>Cada página necesita su propio título y su propia descripción, escritos como busca tu cliente. Si diez páginas tienen el mismo título, Google no sabe cuál mostrar y termina sin mostrar ninguna.</p>

<h2>Que cargue rápido</h2>
<p>Google tiene en cuenta la velocidad, sobre todo en el teléfono. Imágenes pesadas, fuentes de más y complementos que nadie usa son los sospechosos de siempre. Medir con PageSpeed Insights antes y después de cada cambio muestra qué mejoró.</p>

<h2>Que sepa qué tipo de negocio sos</h2>
<p>Los datos estructurados son un código invisible para el visitante que le dice a Google qué es tu empresa, dónde atiende y qué preguntas responde. Además de ayudar en los resultados, hoy también los leen los asistentes de inteligencia artificial cuando alguien les pregunta por un proveedor.</p>

<blockquote>El contenido trae visitas. El SEO técnico hace que esas visitas puedan llegar.</blockquote>

<h2>El orden que recomendamos</h2>
<ul>
<li>Auditoría técnica: qué está frenando al sitio y en qué orden resolverlo.</li>
<li>Arreglos de base: indexación, títulos, velocidad y datos estructurados.</li>
<li>Recién después, contenido nuevo para las búsquedas que traen clientes.</li>
</ul>
<p>El SEO lleva tiempo, y desconfiá de quien te garantice el primer puesto: el orden lo decide Google. Lo que sí se puede asegurar es que tu sitio cumpla todo lo que Google pide.</p>
"""
},
{
"slug": "antes-de-invertir-en-google-ads",
"cat": "Publicidad",
"serv": ("servicio-campanas-ads.html", "Campañas de Ads"),
"titulo": "Antes de poner un peso en Google Ads, dejá medido esto",
"bajada": "Una campaña sin medición gasta igual que una medida. La diferencia es que a fin de mes no sabés qué te trajo, y no tenés cómo mejorarla.",
"min": 4,
"portada": "ads",
"cuerpo": """
<p>Crear una campaña en Google Ads lleva unos minutos. Lo que lleva más trabajo, y es lo que decide si la plata rinde, es preparar todo lo que va alrededor. Esta es la lista que revisamos antes de lanzar cualquier campaña.</p>

<h2>1. Qué cuenta como resultado</h2>
<p>Definí qué acción querés que haga el visitante: escribir por WhatsApp, completar un formulario, llamar o comprar. Cada una se mide distinto, y si no está medida, Google optimiza a ciegas y te trae clics en lugar de clientes.</p>

<h2>2. La medición funcionando de verdad</h2>
<p>No alcanza con instalar la etiqueta. Hay que hacer una prueba: tocar el botón de WhatsApp, mandar el formulario, hacer una compra, y verificar que cada conversión llegue a la cuenta. Es el paso que más se saltea y el que más plata ahorra.</p>

<h2>3. Las búsquedas que no querés pagar</h2>
<p>Si vendés un servicio, no querés pagar por alguien que buscó "gratis", "curso" o "empleo". Esas palabras negativas se cargan antes de salir y se revisan todas las semanas mirando qué buscó realmente la gente que hizo clic.</p>

<h2>4. La página a la que llega el clic</h2>
<p>El anuncio promete algo; la página tiene que cumplirlo en la primera pantalla. Si el anuncio habla de un producto y el clic lleva al inicio del sitio, el visitante tiene que buscar de nuevo, y muchos no lo hacen.</p>

<h2>5. Dónde y cuándo aparecer</h2>
<p>Si atendés en una zona, limitá la campaña a esa zona. Si solo respondés en horario comercial, pensá si te conviene aparecer a las tres de la mañana.</p>

<blockquote>Cada peso que va a una campaña medida deja un dato. Cada peso que va a una campaña sin medir se va.</blockquote>

<h2>Y después del lanzamiento</h2>
<p>Las campañas mejoran mucho entre el primer y el tercer mes, a medida que acumulan datos. Revisar búsquedas, anuncios y presupuesto cada semana es lo que convierte una campaña que gasta en una que vende.</p>
"""
},
{
"slug": "repartir-consultas-whatsapp-entre-asesores",
"cat": "Automatización",
"serv": ("servicio-automatizacion-leads.html", "Automatización de Leads"),
"titulo": "Cómo repartir las consultas de WhatsApp entre tu equipo sin pagar la API",
"bajada": "Si todas las consultas le llegan a la misma persona, o cada asesor tiene su botón y nadie sabe cuántas atiende el otro, hay una forma más ordenada de hacerlo.",
"min": 5,
"portada": "auto",
"cuerpo": """
<p>Un problema que vemos seguido en empresas con equipo comercial: el botón de WhatsApp de la web lleva a un solo número, y esa persona se satura. O al revés, hay un botón por asesor, el visitante elige al azar y la carga queda despareja. En los dos casos se pierden consultas.</p>

<h2>La idea: un repartidor en el medio</h2>
<p>En lugar de que el botón lleve a un número fijo, lleva a un pequeño sistema que decide a quién le toca la consulta y abre el chat con esa persona. El visitante no nota la diferencia: toca el botón y le aparece el WhatsApp de un asesor, como siempre.</p>

<h2>Cómo decide a quién le toca</h2>
<ul>
<li><strong>Por turno:</strong> la primera consulta al asesor 1, la segunda al 2, y así.</li>
<li><strong>Por zona o por producto:</strong> según desde qué página llegó el visitante.</li>
<li><strong>Por horario:</strong> solo entre los asesores que están trabajando en ese momento.</li>
</ul>

<h2>No hace falta la API de WhatsApp</h2>
<p>La API oficial sirve para que un sistema responda mensajes en automático dentro del chat. Para repartir consultas no hace falta: el repartidor funciona con los WhatsApp comunes de cada asesor.</p>

<h2>El registro que se arma solo</h2>
<p>Cada vez que alguien toca el botón, el repartidor anota en una planilla la fecha, a qué asesor le tocó y desde qué página llegó. Si el visitante vino de un anuncio, también guarda de qué campaña. Con eso, a fin de mes sabés cuántas consultas entraron, cómo se repartieron y qué inversión las trajo.</p>

<blockquote>Una consulta que espera dos horas ya le escribió a tu competencia. Repartirlas bien es la forma más barata de vender más.</blockquote>

<h2>Por dónde empezar</h2>
<p>Contá cuántos botones de WhatsApp tiene tu sitio y a qué números llevan. Si son varios y nadie sabe cuántas consultas entran por cada uno, ese es el primer lugar para ordenar.</p>
"""
},
{
"slug": "ventas-que-se-pierden-despues-del-presupuesto",
"cat": "Ventas",
"serv": ("servicio-cierre-de-ventas.html", "Cierre de Ventas"),
"titulo": "Las ventas que se pierden después de mandar el presupuesto",
"bajada": "El cliente pidió precio, se lo mandaste y no contestó más. Casi nunca es un no: es una venta que nadie volvió a buscar.",
"min": 4,
"portada": "cierre",
"cuerpo": """
<p>Pasa en todos los rubros. Llega una consulta, se arma el presupuesto con dedicación, se manda, y después silencio. El vendedor supone que el cliente no está interesado y pasa a la siguiente. En muchos casos, el cliente simplemente se distrajo, estaba comparando o esperaba que alguien le volviera a escribir.</p>

<h2>Por qué no se hace el seguimiento</h2>
<p>No es falta de ganas. Es que el seguimiento depende de la memoria de cada vendedor. Con diez presupuestos abiertos se puede; con cincuenta, algunos se caen. Y los que se caen no avisan.</p>

<h2>Tres cosas que cambian el resultado</h2>
<ul>
<li><strong>Cada presupuesto con una próxima fecha.</strong> Cuando se manda, se agenda cuándo volver a escribir.</li>
<li><strong>Mensajes pensados de antemano.</strong> El segundo contacto no es "¿pudiste ver el presupuesto?", sino algo que aporte: una duda frecuente resuelta, una foto del trabajo, un plazo de entrega.</li>
<li><strong>Un lugar donde se ve todo.</strong> Un tablero con cada oportunidad por etapa muestra qué está trabado y a quién hay que escribir hoy.</li>
</ul>

<h2>Registrar por qué se pierde</h2>
<p>Cuando una venta no se da, anotar el motivo cambia todo: precio, plazo, se fue a la competencia, no contestó. A los pocos meses aparece un patrón, y ahí se sabe si hay que mejorar la oferta o el seguimiento.</p>

<blockquote>El que pidió un presupuesto casi nunca dice que no. Deja de contestar. Con un segundo y un tercer mensaje a tiempo, una parte de esas ventas vuelve.</blockquote>

<h2>No hace falta un sistema caro para empezar</h2>
<p>Para un equipo chico, una planilla bien armada con recordatorios alcanza. Cuando el volumen crece, conviene un CRM configurado con las etapas de tu venta. Lo importante no es la herramienta, sino que el seguimiento deje de depender de la memoria.</p>
"""
},
]
