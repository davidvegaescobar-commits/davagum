<?php
// carrito.php - Página del carrito de compras
session_start();
require_once 'conexion.php';

// Si el usuario no está logueado, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - DAVAGUM</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="icon" href="img/favicon.ico">
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <a href="index.php" class="logo">DAVAGUM<span>.</span></a>
            <ul class="nav-links">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php">Productos</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li><a href="contacto.php">Contacto</a></li>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="login/cerrar.php">Cerrar Sesión</a></li>
                    <?php if ($_SESSION['rol'] == 'admin'): ?>
                        <li><a href="admin/" style="color: #feca57;">Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="login/login.php">Iniciar Sesión</a></li>
                <?php endif; ?>
                <li><a href="#" class="btn-carrito" onclick="toggleCarrito()">
                    🛒 <span id="contador-carrito">0</span>
                </a></li>
            </ul>
        </nav>
    </header>

    <!-- Contenido Principal del Carrito -->
    <div class="checkout-container" style="max-width: 900px;">
        <h2>🛒 Tu Carrito de Compras</h2>
        
        <!-- Mensaje si el carrito está vacío -->
        <div id="carrito-vacio" style="display: none; text-align: center; padding: 3rem 0;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
            <h3 style="color: #ccc;">Tu carrito está vacío</h3>
            <p style="color: #aaa; margin: 1rem 0;">¡Explora nuestros productos y agrega tus favoritos!</p>
            <a href="productos.php" class="btn-primary">Ver Productos</a>
        </div>

        <!-- Tabla del carrito -->
        <div id="carrito-contenido">
            <div style="overflow-x: auto;">
                <table class="tabla-pedidos" id="tabla-carrito">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unit.</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="carrito-body">
                        <!-- Los items se llenan con JavaScript -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right; font-weight: bold; font-size: 1.2rem;">
                                TOTAL:
                            </td>
                            <td style="font-weight: bold; font-size: 1.5rem; color: #feca57;" id="carrito-total-pagina">
                                Bs. 0.00
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Botones de acción -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; justify-content: space-between;">
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <button onclick="vaciarCarrito()" class="btn-secondary">
                        🗑️ Vaciar Carrito
                    </button>
                    <a href="productos.php" class="btn-secondary">
                        ➕ Seguir Comprando
                    </a>
                </div>
                <button onclick="finalizarCompra()" class="btn-primary" id="btn-finalizar">
                    ✅ FINALIZAR COMPRA
                </button>
            </div>
        </div>
    </div>

    <!-- Carrito Sidebar (flotante) -->
    <div id="carrito-sidebar" class="carrito-sidebar">
        <h2>🛒 Tu Carrito</h2>
        <button class="btn-cerrar" onclick="toggleCarrito()">✕</button>
        <div id="carrito-items"></div>
        <div class="carrito-total">
            <span>Total:</span>
            <span class="total" id="carrito-total">Bs. 0.00</span>
        </div>
        <div style="display: flex; gap: 1rem; margin-top: 1rem; flex-direction: column;">
            <button onclick="finalizarCompra()" class="btn-primary" style="width: 100%; text-align: center;">FINALIZAR COMPRA</button>
            <button onclick="vaciarCarrito()" class="btn-secondary" style="width: 100%; text-align: center;">Vaciar Carrito</button>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 DAVAGUM - Todos los derechos reservados</p>
        <p style="font-size: 0.8rem; color: #666;">+18 - Consumo responsable</p>
    </footer>

    <script src="js/app.js"></script>
    <script src="js/carrito.js"></script>
    
    <!-- Script específico para esta página -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            mostrarCarritoPagina();
        });

        // Función para mostrar el carrito en la página
        function mostrarCarritoPagina() {
            const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
            const tbody = document.getElementById('carrito-body');
            const totalSpan = document.getElementById('carrito-total-pagina');
            const carritoVacio = document.getElementById('carrito-vacio');
            const carritoContenido = document.getElementById('carrito-contenido');
            
            if (carrito.length === 0) {
                carritoVacio.style.display = 'block';
                carritoContenido.style.display = 'none';
                return;
            }
            
            carritoVacio.style.display = 'none';
            carritoContenido.style.display = 'block';
            
            let html = '';
            let total = 0;
            
            carrito.forEach((item, index) => {
                const subtotal = item.precio * item.cantidad;
                total += subtotal;
                
                html += `
                    <tr>
                        <td>
                            <strong style="color: #feca57;">${item.nombre}</strong>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <button onclick="cambiarCantidad(${index}, -1)" 
                                    style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #fff; border-radius: 5px; padding: 0.2rem 0.8rem; cursor: pointer; font-size: 1.2rem;">
                                    −
                                </button>
                                <span style="font-weight: bold; font-size: 1.2rem; min-width: 30px; text-align: center;">${item.cantidad}</span>
                                <button onclick="cambiarCantidad(${index}, 1)" 
                                    style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #fff; border-radius: 5px; padding: 0.2rem 0.8rem; cursor: pointer; font-size: 1.2rem;">
                                    +
                                </button>
                            </div>
                        </td>
                        <td>Bs. ${item.precio.toFixed(2)}</td>
                        <td style="color: #ff6b6b; font-weight: bold;">Bs. ${subtotal.toFixed(2)}</td>
                        <td>
                            <button onclick="eliminarDelCarritoPorIndex(${index})" 
                                style="background: none; border: none; color: #f44336; cursor: pointer; font-size: 1.5rem; transition: transform 0.3s ease;"
                                onmouseover="this.style.transform='scale(1.2)'" 
                                onmouseout="this.style.transform='scale(1)'">
                                ×
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            totalSpan.textContent = `Bs. ${total.toFixed(2)}`;
            
            // Actualizar el contador del carrito
            const contador = document.getElementById('contador-carrito');
            if (contador) {
                contador.textContent = carrito.reduce((sum, item) => sum + item.cantidad, 0);
            }
        }

        // Función para cambiar cantidad
        function cambiarCantidad(index, cambio) {
            const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
            
            if (carrito[index]) {
                carrito[index].cantidad += cambio;
                
                // Si la cantidad es 0, eliminar el item
                if (carrito[index].cantidad <= 0) {
                    carrito.splice(index, 1);
                }
                
                localStorage.setItem('carrito', JSON.stringify(carrito));
                mostrarCarritoPagina();
                actualizarCarrito(); // Actualizar sidebar
            }
        }

        // Función para eliminar del carrito por índice
        function eliminarDelCarritoPorIndex(index) {
            const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
            carrito.splice(index, 1);
            localStorage.setItem('carrito', JSON.stringify(carrito));
            mostrarCarritoPagina();
            actualizarCarrito(); // Actualizar sidebar
            mostrarNotificacion('Producto eliminado del carrito');
        }

        // Función para vaciar carrito
        function vaciarCarrito() {
            if (confirm('¿Estás seguro de que quieres vaciar el carrito?')) {
                localStorage.removeItem('carrito');
                mostrarCarritoPagina();
                actualizarCarrito();
                mostrarNotificacion('Carrito vaciado');
            }
        }

        // Función para finalizar compra
        function finalizarCompra() {
            const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
            
            if (carrito.length === 0) {
                mostrarNotificacion('El carrito está vacío', 'error');
                return;
            }
            
            // Verificar si el usuario está logueado
            <?php if (!isset($_SESSION['usuario_id'])): ?>
                mostrarNotificacion('Debes iniciar sesión para finalizar la compra', 'error');
                setTimeout(() => {
                    window.location.href = 'login/login.php';
                }, 1500);
                return;
            <?php endif; ?>
            
            // Redirigir al checkout
            window.location.href = 'checkout.php';
        }

        // Función para mostrar notificaciones (sobrescribe la de app.js)
        function mostrarNotificacion(mensaje, tipo = 'success') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${tipo}`;
            notification.textContent = mensaje;
            notification.style.position = 'fixed';
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.zIndex = '3000';
            notification.style.maxWidth = '300px';
            notification.style.animation = 'fadeIn 0.5s ease';
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 500);
            }, 3000);
        }

        // Función para actualizar el sidebar
        function actualizarCarrito() {
            const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
            const carritoItems = document.getElementById('carrito-items');
            const carritoTotal = document.getElementById('carrito-total');
            const contadorCarrito = document.getElementById('contador-carrito');
            
            if (!carritoItems) return;
            
            if (carrito.length === 0) {
                carritoItems.innerHTML = '<p style="color: #aaa;">El carrito está vacío</p>';
                if (carritoTotal) carritoTotal.textContent = 'Bs. 0.00';
                if (contadorCarrito) contadorCarrito.textContent = '0';
                return;
            }
            
            let total = 0;
            let html = '';
            
            carrito.forEach(item => {
                const subtotal = item.precio * item.cantidad;
                total += subtotal;
                
                html += `
                    <div class="carrito-item fade-in">
                        <div class="item-info">
                            <strong>${item.nombre}</strong>
                            <div>Cantidad: ${item.cantidad}</div>
                        </div>
                        <div class="item-precio">Bs. ${subtotal.toFixed(2)}</div>
                        <button onclick="eliminarDelCarritoPorIndex(${carrito.indexOf(item)})" 
                            style="background: none; border: none; color: #f44336; cursor: pointer; font-size: 1.2rem;">
                            ×
                        </button>
                    </div>
                `;
            });
            
            carritoItems.innerHTML = html;
            if (carritoTotal) carritoTotal.textContent = `Bs. ${total.toFixed(2)}`;
            if (contadorCarrito) contadorCarrito.textContent = carrito.reduce((sum, item) => sum + item.cantidad, 0);
        }

        // Función para toggle del carrito sidebar
        function toggleCarrito() {
            const sidebar = document.getElementById('carrito-sidebar');
            if (sidebar) {
                sidebar.classList.toggle('open');
            }
        }
    </script>
</body>
</html>