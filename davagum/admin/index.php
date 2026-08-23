<?php
// admin/index.php - Dashboard Admin
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../login/login.php');
    exit;
}

$ventas_totales = $conexion->query("SELECT SUM(total) as total FROM pedidos")->fetch_assoc()['total'] ?? 0;
$pedidos_totales = $conexion->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'] ?? 0;
$clientes_totales = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'cliente'")->fetch_assoc()['total'] ?? 0;
$productos_total = $conexion->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'] ?? 0;

$ventas_productos = $conexion->query("
    SELECT p.categoria, SUM(dp.cantidad) as total 
    FROM detalles_pedido dp 
    JOIN productos p ON dp.producto_id = p.id 
    GROUP BY p.categoria
");
$ventas_categorias = [];
while ($row = $ventas_productos->fetch_assoc()) {
    $ventas_categorias[$row['categoria']] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 2rem;">🍬</span>
                <h1 style="display: inline-block; margin-left: 0.5rem; color: #feca57;">DAVAGUM ADMIN</h1>
            </div>
            <a href="../index.php" class="btn-secondary">🏠 Ver Tienda</a>
        </div>
        
        <div class="admin-grid">
            <aside class="admin-sidebar">
                <ul>
                    <li><a href="index.php" class="active">📊 Dashboard</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="pedidos.php">📋 Pedidos</a></li>
                    <li><a href="clientes.php">👥 Clientes</a></li>
                    <li><a href="inventario.php">📦 Inventario</a></li>
                    <li><a href="ventas.php">💰 Ventas</a></li>
                    <li><a href="../login/cerrar.php" style="color: #f44336;">🚪 Cerrar sesión</a></li>
                </ul>
            </aside>
            
            <main>
                <div class="admin-stats">
                    <div class="stat-card">
                        <div class="number">Bs. <?php echo number_format($ventas_totales, 2); ?></div>
                        <div class="label">💰 Ventas Totales</div>
                        <div class="trend">📈 +15% este mes</div>
                    </div>
                    <div class="stat-card">
                        <div class="number"><?php echo $pedidos_totales; ?></div>
                        <div class="label">📋 Pedidos Totales</div>
                        <div class="trend">📈 +8% este mes</div>
                    </div>
                    <div class="stat-card">
                        <div class="number"><?php echo $clientes_totales; ?></div>
                        <div class="label">👥 Clientes Totales</div>
                        <div class="trend">📈 +5% este mes</div>
                    </div>
                    <div class="stat-card">
                        <div class="number"><?php echo $productos_total; ?></div>
                        <div class="label">📦 Productos</div>
                        <div class="trend">✅ En inventario</div>
                    </div>
                </div>
                
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 15px;">
                    <h3 style="color: #feca57; margin-bottom: 1rem;">📊 Ventas por producto</h3>
                    <?php
                    $total_ventas = array_sum($ventas_categorias);
                    $labels = ['SOFT', 'MEDIUM', 'STRONG'];
                    $colors = ['#4CAF50', '#FF9800', '#f44336'];
                    $icons = ['🍬', '🍭', '🍫'];
                    ?>
                    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                        <?php foreach ($labels as $i => $label): 
                            $key = strtolower($label);
                            $value = $ventas_categorias[$key] ?? 0;
                            $percentage = $total_ventas > 0 ? round(($value / $total_ventas) * 100) : 0;
                        ?>
                            <div style="flex: 1; min-width: 120px; text-align: center;">
                                <div style="position: relative; width: 100px; height: 100px; margin: 0 auto;">
                                    <svg viewBox="0 0 100 100">
                                        <circle cx="50" cy="50" r="40" fill="none" stroke="#333" stroke-width="10"/>
                                        <circle cx="50" cy="50" r="40" fill="none" 
                                            stroke="<?php echo $colors[$i]; ?>" 
                                            stroke-width="10"
                                            stroke-dasharray="<?php echo $percentage * 2.51; ?> 251"
                                            stroke-dashoffset="0"/>
                                    </svg>
                                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 2rem;">
                                        <?php echo $icons[$i]; ?>
                                    </div>
                                </div>
                                <p style="color: #aaa; margin-top: 0.5rem; font-weight: bold;">
                                    <?php echo $label; ?> 
                                    <span style="color: #feca57;"><?php echo $percentage; ?>%</span>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>