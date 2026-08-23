<?php
// productos.php - Catálogo de productos con imágenes
session_start();

if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: login/login.php');
    exit;
}

require_once 'conexion.php';

$query = "SELECT * FROM productos ORDER BY categoria";
$result = $conexion->query($query);
$productos = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - DAVAGUM</title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="icon" href="img/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        .producto-imagen {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin: 0.5rem auto;
            display: block;
            border-radius: 15px;
            transition: transform 0.3s ease;
        }
        .producto-imagen:hover {
            transform: scale(1.1);
        }
        .logo-nav {
            height: 40px;
            width: auto;
            vertical-align: middle;
        }
        .logo-texto {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo logo-texto">
                <img src="img/logo.png" alt="DAVAGUM" class="logo-nav" onerror="this.style.display='none'">
                <span style="font-size: 2rem; font-weight: 900;">DAVAGUM<span style="color: #feca57;">.</span></span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">🏠 Inicio</a></li>
                <li><a href="productos.php" style="color: #feca57; font-weight: bold;">📦 Productos</a></li>
                <li><a href="nosotros.php">📖 Nosotros</a></li>
                <li><a href="contacto.php">📞 Contacto</a></li>
                <li><a href="login/cerrar.php">🚪 Cerrar Sesión</a></li>
                <li><a href="#" class="btn-carrito" onclick="toggleCarrito()">🛒 <span id="contador-carrito">0</span></a></li>
            </ul>
        </nav>
    </header>

    <section class="catalogo">
        <h2>🍬 CATÁLOGO DE PRODUCTOS</h2>
        
        <div class="filtros">
            <button data-filtro="todos" class="active">📋 TODOS</button>
            <button data-filtro="soft">🍬 SOFT (5%)</button>
            <button data-filtro="medium">🍭 MEDIUM (10%)</button>
            <button data-filtro="strong">🍫 STRONG (15%)</button>
        </div>

        <div class="productos-grid">
            <?php foreach ($productos as $producto): 
                $icono = $producto['categoria'] == 'soft' ? '🍬' : ($producto['categoria'] == 'medium' ? '🍭' : '🍫');
                $imagen = $producto['categoria'] == 'soft' ? 'gomita-soft.png' : ($producto['categoria'] == 'medium' ? 'gomita-medium.png' : 'gomita-strong.png');
            ?>
                <div class="producto-card fade-in" data-categoria="<?php echo $producto['categoria']; ?>">
                    <span class="badge badge-<?php echo $producto['categoria']; ?>">
                        <?php echo strtoupper($producto['categoria']); ?> (<?php echo $producto['alcohol_porcentaje']; ?>%)
                    </span>
                    <img src="img/<?php echo $imagen; ?>" alt="<?php echo $producto['nombre']; ?>" class="producto-imagen" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Ctext y=%2260%22 x=%2220%22 font-size=%2260%22%3E<?php echo urlencode($icono); ?>%3C/text%3E%3C/svg%3E'">
                    <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                    <p class="info"><?php echo $producto['alcohol_porcentaje']; ?>% Alcohol</p>
                    <p class="info"><?php echo $producto['cantidad_gomitas']; ?> gomitas</p>
                    <p class="precio">Bs. <?php echo number_format($producto['precio'], 2); ?></p>
                    <button class="btn-agregar" onclick="agregarAlCarrito(<?php echo $producto['id']; ?>, '<?php echo htmlspecialchars($producto['nombre']); ?>', <?php echo $producto['precio']; ?>)">
                        🛒 AGREGAR AL CARRITO
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div id="carrito-sidebar" class="carrito-sidebar">
        <h2>🛒 Tu Carrito</h2>
        <button onclick="toggleCarrito()" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;">✕</button>
        <div id="carrito-items"></div>
        <div class="carrito-total">
            <span>TOTAL</span>
            <span class="total" id="carrito-total">Bs. 0.00</span>
        </div>
        <div style="display: flex; gap: 1rem; margin-top: 1rem; flex-direction: column;">
            <button onclick="finalizarCompra()" class="btn-primary" style="width: 100%;">✅ FINALIZAR COMPRA</button>
            <button onclick="vaciarCarrito()" class="btn-secondary" style="width: 100%;">🗑️ Vaciar Carrito</button>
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