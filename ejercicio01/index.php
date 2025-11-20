<?php require 'productos.php'; ?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <title>Tienda Online</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" crossorigin="anonymous">
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
        <nav class="navbar navbar-expand-md shadow">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="#">Tienda Online</a>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <div class="d-flex align-items-center me-3">
                        <button class="btn btn-sm btn-light me-2">Pedidos</button>
                        <button class="btn btn-sm btn-light me-2">Listas</button>
                        <button class="btn btn-sm btn-light me-2">Ofertas</button>
                    </div>
                    <form class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="Buscar productos..." aria-label="Search">
                        <button class="btn btn-warning" type="submit">Search</button>
                    </form>
                    <div class="ms-3 position-relative">
                        <img src="https://www.pikpng.com/pngl/b/464-4646442_carrito-de-compras-carro-de-compras-blanco-clipart.png" alt="Carrito" width="40">
                        <span id="contador" class="badge bg-danger position-absolute top-0 start-100 translate-middle">0</span>
                    </div>
                </div>
            </div>
        </nav>
        <div class="content">
            <div class="py-4 text-white text-center shadow-sm mb-4">
                <h1 class>Tienda</h1>
                <h6>Compra lo que deseas a tan solo un clic</h6>
            </div>
            <div class="container my-4">
                <div class="row justify-content-center g-4">
                    <?php foreach ($productos as $producto): ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="card h-100 shadow-sm producto-card">
                                <img src="<?php echo $producto['imagen']; ?>" class="card-img-top" alt="<?php echo $producto['nombre']; ?>">
                                <div class="card-body text-center">
                                    <h5 class="card-title text-primary"><?php echo $producto['nombre']; ?></h5>
                                    <p class="card-text text-muted"><?php echo $producto['descripcion']; ?></p>
                                    <p class="fw-bold text-danger fs-5">$<?php echo number_format($producto['precio'], 2); ?></p>
                                </div>
                                <div class="card-footer bg-transparent border-0">
                                    <button class="btn btn-warning w-100 fw-bold" onclick="agregarAlCarrito('<?php echo addslashes($producto['nombre']); ?>')">
                                    <img src="https://www.pikpng.com/pngl/b/464-4646442_carrito-de-compras-carro-de-compras-blanco-clipart.png" width="10px" class="me-2" alt="Agregar"> Agregar al carrito
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <footer class="text-white text-center py-3 mt-auto">
        <small>&copy; <?php echo date('Y'); ?> Tienda Online - Todos los derechos reservados</small>
        </footer>
        <script>
            let contador = 0;
            function agregarAlCarrito(nombreProducto) {
                contador++;
                document.getElementById("contador").innerText = contador;
                alert("Producto agregado al carrito (NOMBRE: " + nombreProducto + ")");
            }
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    </body>
</html>