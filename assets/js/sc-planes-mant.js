/* Signo de pregunta de los planes: se abre y se cierra con un toque (sin hover), con Esc o tocando afuera. */
(function () {
  "use strict";
  function cerrarTodos(excepto) {
    document.querySelectorAll(".scpm-ayuda[aria-expanded='true']").forEach(function (b) {
      if (b === excepto) return;
      b.setAttribute("aria-expanded", "false");
      var p = document.getElementById(b.getAttribute("aria-controls"));
      if (p) p.hidden = true;
    });
  }
  document.addEventListener("click", function (e) {
    var b = e.target.closest(".scpm-ayuda");
    if (b) {
      e.preventDefault();
      var abierto = b.getAttribute("aria-expanded") === "true";
      cerrarTodos(b);
      b.setAttribute("aria-expanded", abierto ? "false" : "true");
      var p = document.getElementById(b.getAttribute("aria-controls"));
      if (p) p.hidden = abierto;
      return;
    }
    if (!e.target.closest(".scpm-pop")) cerrarTodos(null);
  });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") cerrarTodos(null); });
})();
