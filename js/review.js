document.addEventListener("DOMContentLoaded", () => {
    const reviewsContainer = document.getElementById("reviews");
    let offset = 0;
    const interval = 8000;
    const fadeDuration = 800;

    // Modal y formulario
    const btnAdd = document.getElementById("add-review-btn");
    const modal = document.getElementById("review-modal");
    const btnCancel = document.getElementById("btn-cancel-review");
    const tipoSelect = document.getElementById("tipo");
    const itemSelect = document.getElementById("item-id");
    const calInput = document.getElementById("calificacion");
    const stars = document.querySelectorAll(".star-rating span");
    const form = document.getElementById("review-form");

    // Abrir/cerrar modal
    if(btnAdd){
        btnAdd.addEventListener("click", () => modal.style.display = "flex");
        btnCancel.addEventListener("click", () => modal.style.display = "none");
    }

    // Manejo de estrellas
    stars.forEach(star => {
        star.addEventListener("click", () => {
            calInput.value = star.dataset.value;
            stars.forEach(s => s.classList.remove("selected"));
            star.classList.add("selected");
            let prev = star.previousElementSibling;
            while(prev){
                prev.classList.add("selected");
                prev = prev.previousElementSibling;
            }
        });
    });

    // Cambiar opciones según tipo
    tipoSelect.addEventListener("change", async () => {
        const tipo = tipoSelect.value;
        itemSelect.innerHTML = "<option value=''>Cargando...</option>";
        try{
            const res = await fetch(`get_items.php?tipo=${tipo}`);
            const data = await res.json();
            itemSelect.innerHTML = "<option value=''>Selecciona...</option>";
            data.items.forEach(i => {
                const option = document.createElement("option");
                option.value = i.id;
                option.textContent = i.nombre;
                itemSelect.appendChild(option);
            });
        } catch(e){
            console.error("Error cargando items:", e);
            itemSelect.innerHTML = "<option value=''>Error al cargar</option>";
        }
    });

    // Enviar formulario
    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        
        // Actualizar calificación antes de enviar
        document.getElementById("calificacion").value = calInput.value;
        
        const formData = new FormData(form);
        
        try{
            const res = await fetch("add_review.php", {
                method: "POST",
                body: formData
            });
            const data = await res.json();
            if(data.success){
                alert("Reseña enviada correctamente");
                modal.style.display = "none";
                form.reset();
                calInput.value = 0;
                stars.forEach(s => s.classList.remove("selected"));
                cargarReseñas();
            } else {
                alert("Error: " + data.message);
            }
        } catch(e){
            console.error("Error enviando reseña:", e);
        }
    });

    // Función cargar reseñas
    async function cargarReseñas() {
        try {
            const res = await fetch(`get_reseña.php?offset=${offset}`);
            const data = await res.json();

            if (data.success && data.reseñas.length > 0) {
                const existingCards = reviewsContainer.querySelectorAll(".review-card");
                existingCards.forEach(card => card.classList.remove("show"));

                setTimeout(() => {
                    reviewsContainer.innerHTML = "";
                    data.reseñas.forEach(r => {
                        const card = document.createElement("div");
                        card.classList.add("review-card");
                        card.innerHTML = `
                            <div class="review-stars">${'★'.repeat(r.calificacion)}${'☆'.repeat(5 - r.calificacion)}</div>
                            <h4>${r.usuario}</h4>
                            <h4>${r.item} - (${r.tipo})</h4>
                            <p>${r.comentario}</p>
                        `;
                        reviewsContainer.appendChild(card);
                        setTimeout(() => card.classList.add("show"), 50);
                    });
                    offset += data.reseñas.length;
                }, fadeDuration);
            } else {
                offset = 0;
                cargarReseñas();
            }
        } catch (err) {
            console.error("Error cargando reseñas:", err);
        }
    }

    cargarReseñas();
    setInterval(cargarReseñas, interval);
});