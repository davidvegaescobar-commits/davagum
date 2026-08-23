<?php
// nosotros.php - Página de nosotros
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
    <title>Nosotros - DAVAGUM</title>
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
                <li><a href="nosotros.php" style="color: #feca57; font-weight: bold;">📖 Nosotros</a></li>
                <li><a href="contacto.php">📞 Contacto</a></li>
                <li><a href="login/cerrar.php">🚪 Cerrar Sesión</a></li>
                <li><a href="#" class="btn-carrito" onclick="toggleCarrito()">🛒 <span id="contador-carrito">0</span></a></li>
            </ul>
        </nav>
    </header>

    <div class="checkout-container" style="max-width: 700px;">
        <div style="text-align: center; font-size: 4rem;">🍬</div>
        <h2 style="text-align: center;">DAVAGUM</h2>
        <p style="text-align: center; color: #feca57; font-size: 1.2rem; font-weight: bold;">LA EXPERIENCIA QUE SE SABOREA</p>
        
        <div style="margin: 2rem 0; padding: 1.5rem; background: rgba(255,255,255,0.03); border-radius: 15px; border-left: 4px solid #ff6b6b;">
            <p style="color: #ccc; line-height: 1.8; font-size: 1.1rem;">
                DAVAGUM es una marca innovadora que combina la diversión de las gomitas con la experiencia de un sabor único.
                Nuestras gomitas con alcohol son perfectas para momentos inolvidables.
            </p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin: 2rem 0;">
            <div style="background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 15px; text-align: center;">
                <div style="font-size: 2.5rem;">🎯</div>
                <h3 style="color: #feca57; margin: 0.5rem 0;">Misión</h3>
                <p style="color: #aaa; font-size: 0.9rem;">Ofrecer una experiencia única y de calidad a nuestros clientes.</p>
            </div>
            <div style="background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 15px; text-align: center;">
                <div style="font-size: 2.5rem;">🌟</div>
                <h3 style="color: #feca57; margin: 0.5rem 0;">Visión</h3>
                <p style="color: #aaa; font-size: 0.9rem;">Ser la marca líder en gomitas con alcohol en Bolivia.</p>
            </div>
        </div>
        
        <div style="text-align: center; padding: 1rem; background: rgba(255,107,107,0.1); border-radius: 15px; border: 1px solid rgba(255,107,107,0.2);">
            <span style="font-size: 1.5rem;">🔞</span>
            <p style="color: #ff6b6b; font-weight: bold; display: inline-block; margin-left: 0.5rem;">+18 - Consumo responsable</p>
        </div>
    </div>

    <footer>
        <p>© 2024 DAVAGUM - Todos los derechos reservados</p>
        <p style="font-size: 0.8rem; color: #666;">🔞 +18 - Consumo responsable</p>
    </footer>

    <script src="js/app.js"></script>
    <script src="js/carrito.js"></script>
</body>
</html>