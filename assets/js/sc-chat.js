/* =========================================================================
   Complex — asistente con IA de Studio Complex
   El widget es el mismo de siempre (mismo diseño, sc-chat.css), pero ahora
   responde una IA entrenada con el contenido del sitio: el backend es
   api/chat.php en el mismo hosting (ver docs/asistente-ia.md). Califica al
   visitante, guarda el lead en el panel y deriva a WhatsApp cuando hace
   falta una persona.

   Sin dependencias. La conversacion se guarda en sessionStorage para que no
   se reinicie al cambiar de pagina. Con ?chat=demo en la URL corre con un
   guion local, sin IA (sirve para revisar el diseño).
   ========================================================================= */
(function () {
  "use strict";

  if (window.__scChatLoaded) return;
  window.__scChatLoaded = true;

  var CONFIG = {
    endpoint: "/api/chat.php",
    whatsapp: "5491153362945",
    privacyUrl: "cookies.html",
    nudgeDelayMs: 9000,
    timeoutMs: 45000,
    maxHistory: 24,
    maxInput: 800,
  };

  var STORE_KEY = "sc-chat-v2";
  var DEMO = !CONFIG.endpoint || /[?&]chat=demo\b/.test(location.search);

  var WELCOME = {
    role: "assistant",
    content:
      "Hola, soy Complex, el asistente de Studio Complex.\n\nTe ayudo con webs, tiendas online, SEO, campañas y automatizaciones con IA. ¿Qué estás necesitando?",
    quick: ["Necesito una web", "Quiero vender online", "Quiero más consultas", "Hablar con una persona"],
  };

  /* --- Utilidades ------------------------------------------------------- */
  function el(tag, cls, html) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (html != null) n.innerHTML = html;
    return n;
  }

  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }

  // Markdown minimo y seguro: **negrita**, [texto](url) y URLs sueltas.
  function format(text) {
    var s = escapeHtml(text);
    s = s.replace(/\*\*([^*]+)\*\*/g, "<b>$1</b>");
    s = s.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+|\/[^\s)]*)\)/g, function (_, t, u) {
      var ext = /^https?:/.test(u) && u.indexOf(location.host) === -1;
      return '<a href="' + u + '"' + (ext ? ' target="_blank" rel="noopener"' : "") + ">" + t + "</a>";
    });
    s = s.replace(/(^|[\s(])(https?:\/\/[^\s<)]+)/g, function (_, p, u) {
      return p + '<a href="' + u + '" target="_blank" rel="noopener">' + u.replace(/^https?:\/\//, "") + "</a>";
    });
    return s;
  }

  function uid() {
    var a = new Uint8Array(12);
    (window.crypto || window.msCrypto).getRandomValues(a);
    return Array.prototype.map.call(a, function (b) { return ("0" + b.toString(16)).slice(-2); }).join("");
  }

  function track(name, params) {
    if (typeof window.gtag === "function") window.gtag("event", name, params || {});
  }

  function origen() {
    try { return typeof window.scOrigenCampana === "function" ? window.scOrigenCampana() : {}; } catch (e) { return {}; }
  }

  function waLink(text) {
    return "https://wa.me/" + CONFIG.whatsapp + "?text=" +
      encodeURIComponent(text || "Hola, vengo del asistente de la web de Studio Complex.");
  }

  /* --- Estado ----------------------------------------------------------- */
  function fresh() { return { id: uid(), messages: [], lead: "none", handoff: null, opened: false }; }
  var state = null;
  try { state = JSON.parse(sessionStorage.getItem(STORE_KEY)); } catch (e) {}
  if (!state || !state.id || !Array.isArray(state.messages)) state = fresh();

  function persist() {
    try { sessionStorage.setItem(STORE_KEY, JSON.stringify(state)); } catch (e) {}
  }

  /* --- Markup (mismas clases que sc-chat.css) ---------------------------- */
  var ICON_RESET = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg>';
  var ICON_WA = '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.6 0-3.1-.4-4.4-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.8 2.8 4.5 3.9 1.7.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>';

  var root = el("div", "sc-chat");
  root.setAttribute("data-nosnippet", "");
  root.innerHTML = [
    '<div class="sc-chat-panel" role="dialog" aria-label="Asistente de Studio Complex">',
    '  <div class="sc-chat-head">',
    '    <span class="sc-chat-av"><img src="/assets/images/logos/logo-icon.png" alt=""></span>',
    '    <span class="sc-chat-id">',
    '      <span class="sc-chat-name">Complex</span>',
    '      <span class="sc-chat-state">Asistente con IA · responde al instante</span>',
    "    </span>",
    '    <button type="button" class="sc-chat-close sc-chat-reset" aria-label="Empezar una conversación nueva" title="Empezar de nuevo">' + ICON_RESET + "</button>",
    '    <button type="button" class="sc-chat-close" data-close aria-label="Cerrar el asistente">',
    '      <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">',
    '        <path d="M13 1L1 13M1 1l12 12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
    "      </svg>",
    "    </button>",
    "  </div>",
    '  <div class="sc-chat-log" role="log" aria-live="polite"></div>',
    '  <div class="sc-chat-chips"></div>',
    '  <form class="sc-chat-form" novalidate>',
    '    <input type="text" autocomplete="off" maxlength="' + CONFIG.maxInput + '" placeholder="Escribí tu consulta..." aria-label="Escribí tu consulta">',
    '    <button type="submit" aria-label="Enviar">',
    '      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">',
    '        <path d="M1.5 8h11M8 3.5L12.5 8 8 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
    "      </svg>",
    "    </button>",
    "  </form>",
    '  <div class="sc-chat-foot">Asistente con IA: puede equivocarse. Para casos puntuales te pasamos con una persona.' +
      (DEMO ? " · <b>modo demo</b>" : "") + "</div>",
    "</div>",
    '<div class="sc-chat-nudge" role="status">',
    "  ¿Te ayudo a encontrar lo que buscás?",
    '  <button type="button" aria-label="Cerrar el aviso">&times;</button>',
    "</div>",
    '<button type="button" class="sc-chat-launcher" aria-label="Abrir el asistente de Studio Complex" aria-expanded="false">',
    '  <span class="sc-chat-ico">',
    '    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">',
    '      <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
    "    </svg>",
    "  </span>",
    '  <span class="sc-chat-label">¿Hablamos?</span>',
    "</button>",
  ].join("\n");
  document.body.appendChild(root);

  var logBox = root.querySelector(".sc-chat-log");
  var chipBox = root.querySelector(".sc-chat-chips");
  var form = root.querySelector(".sc-chat-form");
  var input = form.querySelector("input");
  var sendBtn = form.querySelector("button");
  var nudge = root.querySelector(".sc-chat-nudge");
  var launcher = root.querySelector(".sc-chat-launcher");
  var busy = false;

  /* --- Render ----------------------------------------------------------- */
  function scrollDown() { logBox.scrollTop = logBox.scrollHeight; }

  function bubble(m, animate) {
    var b = el("div", "sc-chat-msg " + (m.role === "user" ? "me" : "bot") + (m.error ? " err" : ""), format(m.content));
    if (!animate) b.style.animation = "none";
    logBox.appendChild(b);
  }

  function chips(list) {
    chipBox.innerHTML = "";
    if (busy) return;
    (list || []).slice(0, 4).forEach(function (q) {
      var c = el("button", "sc-chat-chip");
      c.type = "button";
      c.textContent = q;
      c.addEventListener("click", function () { send(q); });
      chipBox.appendChild(c);
    });
  }

  function handoffCard(h) {
    var old = logBox.querySelector(".sc-chat-card");
    if (old) old.remove();
    var card = el("div", "sc-chat-card");
    card.appendChild(el("p", null, escapeHtml(h.title || "Seguí la conversación con el equipo por WhatsApp. Ya va con el resumen.")));
    var a = el("a", "sc-chat-wa", ICON_WA + "<span>Seguir por WhatsApp</span>");
    a.href = waLink(h.text);
    a.target = "_blank";
    a.rel = "noopener";
    a.addEventListener("click", function () { track("chat_whatsapp", { lead_status: state.lead }); });
    card.appendChild(a);
    logBox.appendChild(card);
  }

  function render() {
    logBox.innerHTML = "";
    logBox.appendChild(el("p", "sc-chat-note",
      'Responde una IA entrenada con el contenido de esta web. No compartas datos sensibles. <a href="' + CONFIG.privacyUrl + '">Privacidad</a>.'));
    bubble(WELCOME, false);
    state.messages.forEach(function (m) { bubble(m, false); });
    var last = state.messages[state.messages.length - 1];
    chips(last ? last.quick : WELCOME.quick);
    if (state.handoff) handoffCard(state.handoff);
    scrollDown();
  }

  var typingEl = null;
  function setBusy(on) {
    busy = on;
    sendBtn.disabled = on;
    if (on) {
      chipBox.innerHTML = "";
      if (!typingEl) {
        typingEl = el("div", "sc-chat-typing", "<span></span><span></span><span></span>");
        typingEl.setAttribute("aria-label", "Complex está escribiendo");
        logBox.appendChild(typingEl);
        scrollDown();
      }
    } else if (typingEl) {
      typingEl.remove();
      typingEl = null;
    }
  }

  /* --- Conversacion ----------------------------------------------------- */
  function send(text) {
    if (busy) return;
    text = String(text).trim().slice(0, CONFIG.maxInput);
    if (!text) return;
    var m = { role: "user", content: text };
    state.messages.push(m);
    persist();
    bubble(m, true);
    if (state.messages.filter(function (x) { return x.role === "user"; }).length === 1) {
      track("chat_first_message", { page: location.pathname });
    }
    setBusy(true);
    (DEMO ? demoReply(text) : callBackend())
      .then(receive)
      .catch(function () {
        receive({
          reply: "Se me cortó la conexión. Probá de nuevo en unos segundos o escribinos directo por WhatsApp.",
          error: true,
          handoff: { title: "Mientras tanto, te responde una persona del equipo.", text: "Hola, quise usar el asistente de la web de Studio Complex y no me respondió. Mi consulta: " + text },
        });
      });
  }

  function callBackend() {
    var ctrl = window.AbortController ? new AbortController() : null;
    var timer = setTimeout(function () { if (ctrl) ctrl.abort(); }, CONFIG.timeoutMs);
    var o = origen();
    var history = state.messages
      .filter(function (m) { return !m.error; })
      .slice(-CONFIG.maxHistory)
      .map(function (m) { return { role: m.role, content: m.content }; });
    return fetch(CONFIG.endpoint, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        session_id: state.id,
        messages: history,
        page: location.pathname,
        page_title: document.title,
        utm: o,
        referrer: document.referrer || "",
        landing: o.landing_page || "",
      }),
      signal: ctrl ? ctrl.signal : undefined,
    }).then(function (r) {
      clearTimeout(timer);
      if (!r.ok) throw new Error("HTTP " + r.status);
      return r.json();
    }, function (e) { clearTimeout(timer); throw e; });
  }

  function receive(res) {
    setBusy(false);
    var bot = {
      role: "assistant",
      content: (res && res.reply) || "Perdón, no pude procesar eso. ¿Me lo contás de otra forma?",
      quick: res && Array.isArray(res.quick_replies) ? res.quick_replies.slice(0, 4) : [],
      error: !!(res && res.error),
    };
    state.messages.push(bot);
    if (res && res.lead_status && res.lead_status !== state.lead) {
      if (res.lead_status === "complete") track("generate_lead", { form_id: "chatbot", page: location.pathname });
      state.lead = res.lead_status;
    }
    if (res && res.handoff) state.handoff = res.handoff;
    persist();
    bubble(bot, true);
    chips(bot.quick);
    if (state.handoff) handoffCard(state.handoff);
    scrollDown();
  }

  /* --- Abrir / cerrar --------------------------------------------------- */
  function open() {
    root.classList.add("is-open");
    launcher.setAttribute("aria-expanded", "true");
    nudge.classList.remove("is-visible");
    if (!state.opened) { state.opened = true; persist(); }
    track("chat_open", { page: location.pathname });
    scrollDown();
    setTimeout(function () { if (window.innerWidth > 767) input.focus(); }, 60);
  }

  function close() {
    root.classList.remove("is-open");
    launcher.setAttribute("aria-expanded", "false");
  }

  launcher.addEventListener("click", function () {
    root.classList.contains("is-open") ? close() : open();
  });
  root.querySelector("[data-close]").addEventListener("click", close);
  root.querySelector(".sc-chat-reset").addEventListener("click", function () {
    state = fresh();
    state.opened = true;
    persist();
    render();
    input.focus();
  });
  nudge.querySelector("button").addEventListener("click", function (e) {
    e.stopPropagation();
    nudge.classList.remove("is-visible");
    try { sessionStorage.setItem(STORE_KEY + "-nudge", "off"); } catch (err) {}
  });
  nudge.addEventListener("click", function () { track("chat_teaser_click"); open(); });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && root.classList.contains("is-open")) { close(); launcher.focus(); }
  });

  // Cualquier enlace a #chat (o con data-chat-open="pregunta") abre el asistente.
  document.addEventListener("click", function (e) {
    var a = e.target.closest && e.target.closest('a[href="#chat"],[data-chat-open]');
    if (!a) return;
    e.preventDefault();
    open();
    var q = a.getAttribute("data-chat-open");
    if (q && q.length > 1) send(q);
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    var v = input.value;
    input.value = "";
    send(v);
  });

  /* --- Modo demo (sin IA) ----------------------------------------------- */
  function demoReply(text) {
    var t = text.toLowerCase();
    var n = state.messages.filter(function (m) { return m.role === "user"; }).length;
    var r;
    if (/persona|hablar|whatsapp|llamad/.test(t)) {
      r = { reply: "Dale. Te dejo el acceso directo a WhatsApp con el resumen de la charla, así no te preguntamos todo de nuevo.", quick: [],
        handoff: { title: "Te responde una persona del equipo.", text: "Hola, vengo del asistente de la web de Studio Complex." } };
    } else if (/precio|cuesta|costo|cotiz/.test(t)) {
      r = { reply: "No tenemos lista de precios: cada proyecto se cotiza **a medida**, y la cotización y la primera reunión son sin cargo. ¿Qué necesitás resolver?",
        quick: ["Una web nueva", "Una tienda online", "Más consultas"] };
    } else if (n === 1) {
      r = { reply: "Buenísimo. Para orientarte bien: **¿de qué rubro es tu negocio?**", quick: ["Comercio", "Servicios", "Industria"] };
    } else if (n === 2) {
      r = { reply: "Perfecto. ¿Hoy tenés sitio web o tienda? Si es así, contame en qué plataforma está.", quick: ["No tengo", "WordPress", "Tiendanube"] };
    } else if (n === 3) {
      r = { reply: "Con eso el equipo ya puede armarte una propuesta. ¿Me dejás tu **nombre y un WhatsApp o email**?", quick: [] };
    } else {
      r = { reply: "¡Gracias! El equipo te escribe en menos de 24 horas hábiles. Si querés adelantarte, seguí por WhatsApp.", quick: [], lead: "complete",
        handoff: { title: "Tu resumen ya está listo para enviar.", text: "Hola, vengo del asistente de la web de Studio Complex." } };
    }
    return new Promise(function (resolve) {
      setTimeout(function () {
        resolve({ reply: r.reply, quick_replies: r.quick, handoff: r.handoff || null, lead_status: r.lead || "partial" });
      }, 700);
    });
  }

  /* --- Arranque --------------------------------------------------------- */
  render();
  var nudgeOff = false;
  try { nudgeOff = sessionStorage.getItem(STORE_KEY + "-nudge") === "off"; } catch (e) {}
  if (!state.opened && !nudgeOff) {
    setTimeout(function () {
      if (!root.classList.contains("is-open")) nudge.classList.add("is-visible");
    }, CONFIG.nudgeDelayMs);
  }
})();
