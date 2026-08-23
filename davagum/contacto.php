<?php
// contacto.php - Página de contacto
session_start();

if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: login/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - DAVAGUM</title>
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
                <li><a href="nosotros.php">📖 Nosotros</a></li>
                <li><a href="contacto.php" style="color: #feca57; font-weight: bold;">📞 Contacto</a></li>
                <li><a href="login/cerrar.php">🚪 Cerrar Sesión</a></li>
                <li><a href="#" class="btn-carrito" onclick="toggleCarrito()">🛒 <span id="contador-carrito">0</span></a></li>
            </ul>
        </nav>
    </header>

    <div class="checkout-container" style="max-width: 600px;">
        <div style="text-align: center; font-size: 3rem;">📞</div>
        <h2 style="text-align: center;">Contacto</h2>
        <p style="text-align: center; color: #aaa; margin-bottom: 2rem;">¿Tienes alguna consulta? Escríbenos</p>
        
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <div class="alert alert-success">✅ ¡Mensaje enviado con éxito!</div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>👤 Nombre</label>
                <input type="text" name="nombre" required placeholder="Tu nombre">
            </div>
            
            <div class="form-group">
                <label>📧 Email</label>
                <input type="email" name="email" required placeholder="tu@email.com">
            </div>
            
            <div class="form-group">
                <label>📝 Mensaje</label>
                <textarea name="mensaje" required rows="5" placeholder="Escribe tu mensaje..." style="width: 100%; padding: 0.8rem; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; background: rgba(255,255,255,0.05); color: #fff;"></textarea>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%;">📤 Enviar Mensaje</button>
        </form>
    </div>

    <footer>
        <p>© 2024 DAVAGUM - Todos los derechos reservados</p>
        <p style="font-size: 0.8rem; color: #666;">🔞 +18 - Consumo responsable</p>
    </footer>

    <script src="js/app.js"></script>
    <script src="js/carrito.js"></script>
</body>
</html>