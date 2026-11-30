function suscripcion(event){
    event.preventDefault();

    const email = document.getElementById("email").value;

    alert("Gracias por tu interés: " + email +
          ". Próximamente habilitaremos las suscripciones.");

    event.target.reset();
}
/* ===== FILTROS DEL CATALOGO ===== */

const botonesFiltro = document.querySelectorAll(".filtro");
const productos = document.querySelectorAll(".producto");
const buscador = document.getElementById("buscador");

let categoriaSeleccionada = "todos";

function filtrarProductos() {

    const texto = buscador.value.toLowerCase();

    productos.forEach(producto => {

        const categoria = producto.dataset.categoria;
        const nombre = producto.dataset.nombre;

        const coincideCategoria =
            categoriaSeleccionada === "todos" ||
            categoria === categoriaSeleccionada;

        const coincideBusqueda = nombre.includes(texto);

        producto.style.display =
            coincideCategoria && coincideBusqueda
            ? ""
            : "none";

    });
}

botonesFiltro.forEach(boton => {

    boton.addEventListener("click", () => {

        botonesFiltro.forEach(b =>
            b.classList.remove("activo")
        );

        boton.classList.add("activo");

        categoriaSeleccionada =
            boton.dataset.categoria;

        filtrarProductos();

    });

});

if (buscador) {
    buscador.addEventListener("input", filtrarProductos);
}

/* DEMOSTRACION DEL BOTON */

function agregarProducto(nombre) {
    alert("Has seleccionado: " + nombre +
          ". En la siguiente fase conectaremos el carrito.");
}