document.addEventListener('DOMContentLoaded', () => {
    const carrito = document.querySelector('#lista-carrito tbody');
    const listaProductos = document.querySelector('#lista');
    const vaciarCarritoBtn = document.querySelector('#vaciar-carrito');

    listaProductos.addEventListener('click', agregarProducto);
    carrito.addEventListener('click', eliminarProducto);
    vaciarCarritoBtn.addEventListener('click', () => {
        carrito.innerHTML = '';
    });

    function agregarProducto(e) {
        e.preventDefault();
        if (e.target.classList.contains('agregar-carrito')) {
            const producto = e.target.closest('.card');
            leerDatosProducto(producto);
        }
    }

    function leerDatosProducto(producto) {
        const infoProducto = {
            imagen: producto.querySelector('img').src,
            titulo: producto.querySelector('h3').textContent,
            precio: producto.querySelector('.precio').textContent,
            id: producto.querySelector('a').getAttribute('data-id')
        };
        insertarCarrito(infoProducto);
    }

    function insertarCarrito(producto) {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><img src="${producto.imagen}" width="100"></td>
            <td>${producto.titulo}</td>
            <td>${producto.precio}</td>
            <td><a href="#" class="btn btn-danger btn-sm eliminar" data-id="${producto.id}">X</a></td>
        `;
        carrito.appendChild(row);
    }

    function eliminarProducto(e) {
        e.preventDefault();
        if (e.target.classList.contains('eliminar')) {
            e.target.closest('tr').remove();
        }
    }
});
