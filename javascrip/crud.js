document.addEventListener("DOMContentLoaded", function () {

    const buscador = document.getElementById("buscar");

    const filas = document.querySelectorAll(
        "#tablaAnimes tbody tr"
    );

    // Buscar animes
    if (buscador) {

        buscador.addEventListener("input", function () {

            const texto = this.value.toLowerCase();

            filas.forEach(function (fila) {

                const contenido = fila.textContent.toLowerCase();

                fila.style.display =
                    contenido.includes(texto) ? "" : "none";

            });

        });

    }

    // Confirmar eliminación
    const formularios = document.querySelectorAll(
        ".form-eliminar"
    );

    formularios.forEach(function (formulario) {

        formulario.addEventListener("submit", function (evento) {

            if (!confirm("¿Deseas eliminar este anime?")) {

                evento.preventDefault();

            }

        });

    });

});