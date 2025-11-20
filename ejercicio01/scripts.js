let contador = 0;
function agregarAlCarrito(nombreProducto) {
    contador++;
    document.getElementById("contador").innerText = contador;
    alert("Producto agregado al carrito (NOMBRE: " + nombreProducto + ")");
}