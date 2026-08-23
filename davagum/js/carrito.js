// js/carrito.js - Funciones específicas del carrito

// Función para finalizar compra
function finalizarCompra() {
    const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
    
    if (carrito.length === 0) {
        mostrarNotificacion('El carrito está vacío', 'error');
        return;
    }
    
    // Redirigir al checkout
    window.location.href = 'checkout.php';
}

// Función para calcular total
function calcularTotal(carrito) {
    return carrito.reduce((total, item) => total + (item.precio * item.cantidad), 0);
}

// Función para obtener resumen del pedido
function obtenerResumenPedido() {
    const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
    return {
        items: carrito,
        total: calcularTotal(carrito),
        cantidad: carrito.reduce((sum, item) => sum + item.cantidad, 0)
    };
}

// Función para vaciar carrito
function vaciarCarrito() {
    if (confirm('¿Estás seguro de vaciar el carrito?')) {
        carrito = [];
        actualizarCarrito();
        mostrarNotificacion('Carrito vaciado');
    }
}

// Event listeners para checkout
document.addEventListener('DOMContentLoaded', function() {
    // Si estamos en checkout, mostrar resumen
    if (window.location.pathname.includes('checkout.php')) {
        mostrarResumenCheckout();
    }
});

// Mostrar resumen en checkout
function mostrarResumenCheckout() {
    const resumen = document.getElementById('resumen-pedido');
    if (!resumen) return;
    
    const carrito = JSON.parse(localStorage.getItem('carrito') || '[]');
    
    if (carrito.length === 0) {
        resumen.innerHTML = '<p>El carrito está vacío</p>';
        return;
    }
    
    let html = '<h3>Resumen del Pedido</h3>';
    let total = 0;
    
    carrito.forEach(item => {
        const subtotal = item.precio * item.cantidad;
        total += subtotal;
        html += `
            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                <span>${item.nombre} x ${item.cantidad}</span>
                <span>Bs. ${subtotal.toFixed(2)}</span>
            </div>
        `;
    });
    
    html += `
        <div style="display: flex; justify-content: space-between; padding: 1rem 0; font-size: 1.2rem; font-weight: bold; border-top: 2px solid rgba(255,107,107,0.3); margin-top: 1rem;">
            <span>TOTAL</span>
            <span style="color: #feca57;">Bs. ${total.toFixed(2)}</span>
        </div>
    `;
    
    resumen.innerHTML = html;
}

// Función para procesar pago
function procesarPago(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    // Validar campos
    const nombre = formData.get('nombre');
    const telefono = formData.get('telefono');
    const direccion = formData.get('direccion');
    
    if (!nombre || !telefono || !direccion) {
        mostrarNotificacion('Por favor, completa todos los campos', 'error');
        return;
    }
    
    // Mostrar loading
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.textContent = 'Procesando...';
    btn.disabled = true;
    
    // Simular procesamiento
    setTimeout(() => {
        mostrarNotificacion('¡Pedido realizado con éxito!');
        localStorage.removeItem('carrito');
        window.location.href = 'index.php';
    }, 2000);
}

// Exportar funciones
window.finalizarCompra = finalizarCompra;
window.vaciarCarrito = vaciarCarrito;
window.procesarPago = procesarPago;
window.obtenerResumenPedido = obtenerResumenPedido;