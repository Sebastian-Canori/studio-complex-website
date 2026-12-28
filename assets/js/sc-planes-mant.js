/* Signo de pregunta de la tabla de planes: cada toque abre o cierra la explicación de ese renglón (sin hover).
   Las explicaciones ya están en el HTML (para buscadores); esto solo las muestra u oculta. */
(function () {
  "use strict";
  document.addEventListener("click", function (e) {
    var b = e.target.closest(".scpm-ayuda");
    if (!b) return;
    e.preventDefault();
    var abierto = b.getAttribute("aria-expanded") === "true";
    var fila = document.getElementById(b.getAttribute("aria-controls"));
    b.setAttribute("aria-expanded", abierto ? "false" : "true");
    if (fila) fila.hidden = abierto;
  });
})();
