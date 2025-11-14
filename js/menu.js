document.addEventListener("DOMContentLoaded", () => {
  const botones = document.querySelectorAll(".card__button");
  const overlay = document.getElementById("overlay");
  const popupNombre = document.getElementById("popup-nombre");
  const popupIngredientes = document.getElementById("popup-ingredientes");
  const popupPreparacion = document.getElementById("popup-preparacion");

  botones.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const id = btn.getAttribute("data-id");
      const tipo = btn.getAttribute("data-tipo");

      fetch(`get_menu.php?id=${id}&tipo=${tipo}`)
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            popupNombre.textContent = data.nombre;
            popupIngredientes.textContent = data.ingredientes;
            popupPreparacion.textContent = data.preparacion;
            overlay.style.display = "flex";
          } else {
            alert("No se encontró la información del platillo.");
          }
        })
        .catch((err) => console.error(err));
    });
  });

  // Cerrar el popup al hacer clic fuera del cuadro
  overlay.addEventListener("click", (e) => {
    if (e.target === overlay) {
      overlay.style.display = "none";
    }
  });
});