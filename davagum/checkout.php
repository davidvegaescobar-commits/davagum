<?php
// checkout.php - Finalizar compra
session_start();

if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: login/login.php');
    exit;
}

require_once 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra - DAVAGUM</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">
                <span style="font-size: 2.5rem;">🍬</span> 
                DAVAGUM<span style="color: #feca57;">.</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">🏠 Inicio</a></li>
                <li><a href="productos.php">📦 Productos</a></li>
                <li><a href="login/cerrar.php">🚪 Cerrar Sesión</a></li>
                <li><a href="#" class="btn-carrito" onclick="toggleCarrito()">🛒 <span id="contador-carrito">0</span></a></li>
            </ul>
        </nav>
    </header>

    <div class="checkout-container">
        <h2>✅ FINALIZAR COMPRA</h2>
        
        <form onsubmit="procesarPago(event)">
            <h3 style="color: #feca57; margin-bottom: 1rem;">📦 Datos de Envío</h3>
            
            <div class="form-group">
                <label>👤 Nombre completo</label>
                <input type="text" name="nombre" required placeholder="Juan Pérez">
            </div>
            
            <div class="form-group">
                <label>📱 Teléfono</label>
                <input type="tel" name="telefono" required placeholder="78912345">
            </div>
            
            <div class="form-group">
                <label>📍 Dirección</label>
                <input type="text" name="direccion" required placeholder="Avenida">
            </div>
            
            <div class="form-group">
                <label>🏙️ Ciudad</label>
                <select name="ciudad">
                    <option value="La Paz">🏙️ La Paz</option>
                    <option value="Santa Cruz">🏙️ Santa Cruz</option>
                    <option value="Cochabamba">🏙️ Cochabamba</option>
                    <option value="Sucre">🏙️ Sucre</option>
                    <option value="Potosi">🏙️ Potosí</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>🚚 Método de entrega</label>
                <select name="metodo_entrega">
                    <option value="domicilio">🚚 Envío a domicilio</option>
                    <option value="tienda">🏪 Recoger en tienda (Gratis)</option>
                </select>
            </div>
            
            <div id="resumen-pedido" class="resumen-pedido"></div>
            
            <div style="display: flex; gap: 1rem; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <span style="font-size: 1.5rem; font-weight: bold; color: #feca57;">TOTAL: <span id="total-checkout">Bs. 0.00</span></span>
                <button type="submit" class="btn-primary" style="padding: 1rem 3rem;">✅ FINALIZAR COMPRA</button>
            </div>
        </form>
    </div>

    <div id="carrito-sidebar" class="carrito-sidebar">
        <h2>🛒 Tu Carrito</h2>
        <button onclick="toggleCarrito()" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;">✕</button>
        <div id="carrito-items"></div>
        <div class="carrito-total">
            <span>TOTAL</span>
            <span class="total" id="carrito-total">Bs. 0.00</span>
        </div>
    </div>

    <footer>
        <p>© 2024 DAVAGUM - Todos los derechos reservados</p>
        <p style="font-size: 0.8rem; color: #666;">🔞 +18 - Consumo responsable</p>
    </footer>

    <script src="js/app.js"></script>
    <script src="js/carrito.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
            const resumen = document.getElementById('resumen-pedido');
            const totalSpan = document.getElementById('total-checkout');
            
            if (carrito.length === 0) {
                resumen.innerHTML = '<p style="color: #aaa;">El carrito está vacío</p>';
                totalSpan.textContent = 'Bs. 0.00';
                return;
            }
            
            let html = '<h3 style="color: #feca57;">📋 Resumen del Pedido</h3>';
            let total = 0;
            
            carrito.forEach(item => {
                const subtotal = item.precio * item.cantidad;
                total += subtotal;
                html += `
                    <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <span>🍬 ${item.nombre} x ${item.cantidad}</span>
                        <span style="color: #ff6b6b;">Bs. ${subtotal.toFixed(2)}</span>
                    </div>
                `;
            });
            
            html += `
                <div style="display: flex; justify-content: space-between; padding: 1rem 0; font-size: 1.2rem; font-weight: bold; border-top: 2px solid rgba(255,107,107,0.3); margin-top: 1rem;">
                    <span style="color: #feca57;">TOTAL</span>
                    <span style="color: #feca57;">Bs. ${total.toFixed(2)}</span>
                </div>
            `;
            
            resumen.innerHTML = html;
            totalSpan.textContent = `Bs. ${total.toFixed(2)}`;
        });

        function procesarPago(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            
            const nombre = formData.get('nombre');
            const telefono = formData.get('telefono');
            const direccion = formData.get('direccion');
            
            if (!nombre || !telefono || !direccion) {
                mostrarNotificacion('⚠️ Completa todos los campos', 'error');
                return;
            }
            
            const btn = form.querySelector('button[type="submit"]');
            btn.textContent = '⏳ Procesando...';
            btn.disabled = true;
            
            setTimeout(() => {
                mostrarNotificacion('✅ ¡Pedido realizado con éxito! 🎉');
                localStorage.removeItem('carrito');
                setTimeout(() => window.location.href = 'index.php', 1500);
            }, 2000);
        }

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

        function toggleCarrito() {
            const sidebar = document.getElementById('carrito-sidebar');
            if (sidebar) sidebar.classList.toggle('open');
        }
    </script>
</body>
</html>