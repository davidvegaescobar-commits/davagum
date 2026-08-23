// js/app.js - Funcionalidades principales

// Carrito de compras
let carrito = [];

// Función para agregar al carrito
function agregarAlCarrito(productoId, nombre, precio, cantidad = 1) {
    const existingItem = carrito.find(item => item.id === productoId);
    
    if (existingItem) {
        existingItem.cantidad += cantidad;
    } else {
        carrito.push({
            id: productoId,
            nombre: nombre,
            precio: parseFloat(precio),
            cantidad: cantidad
        });
    }
    
    actualizarCarrito();
    mostrarNotificacion(`${nombre} agregado al carrito`);
}

// Función para eliminar del carrito
function eliminarDelCarrito(productoId) {
    carrito = carrito.filter(item => item.id !== productoId);
    actualizarCarrito();
}

// Función para actualizar la interfaz del carrito
function actualizarCarrito() {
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
                <button onclick="eliminarDelCarrito(${item.id})" style="background: none; border: none; color: #f44336; cursor: pointer; font-size: 1.2rem;">×</button>
            </div>
        `;
    });
    
    carritoItems.innerHTML = html;
    if (carritoTotal) carritoTotal.textContent = `Bs. ${total.toFixed(2)}`;
    if (contadorCarrito) contadorCarrito.textContent = carrito.reduce((sum, item) => sum + item.cantidad, 0);
    
    // Guardar en localStorage
    localStorage.setItem('carrito', JSON.stringify(carrito));
}

// Función para mostrar notificaciones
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

// Función para abrir/cerrar el carrito
function toggleCarrito() {
    const sidebar = document.getElementById('carrito-sidebar');
    if (sidebar) {
        sidebar.classList.toggle('open');
    }
}

// Filtrar productos por categoría
function filtrarProductos(categoria) {
    const productos = document.querySelectorAll('.producto-card');
    const botones = document.querySelectorAll('.filtros button');
    
    botones.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    productos.forEach(producto => {
        if (categoria === 'todos' || producto.dataset.categoria === categoria) {
            producto.style.display = 'block';
        } else {
            producto.style.display = 'none';
        }
    });
}

// Cargar carrito desde localStorage
function cargarCarrito() {
    const stored = localStorage.getItem('carrito');
    if (stored) {
        try {
            carrito = JSON.parse(stored);
            actualizarCarrito();
        } catch (e) {
            console.error('Error al cargar carrito:', e);
        }
    }
}

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    cargarCarrito();
    
    // Event listeners para filtros
    document.querySelectorAll('.filtros button').forEach(btn => {
        btn.addEventListener('click', function() {
            const categoria = this.dataset.filtro;
            filtrarProductos(categoria);
        });
    });
    
    // Cerrar carrito al hacer clic fuera
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('carrito-sidebar');
        const btnCarrito = document.querySelector('.btn-carrito');
        if (sidebar && sidebar.classList.contains('open') && 
            !sidebar.contains(e.target) && 
            !btnCarrito?.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
});

// Exportar funciones para usar en otros archivos
window.agregarAlCarrito = agregarAlCarrito;
window.eliminarDelCarrito = eliminarDelCarrito;
window.toggleCarrito = toggleCarrito;
window.filtrarProductos = filtrarProductos;