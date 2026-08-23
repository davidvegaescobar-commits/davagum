<?php
// admin/ventas.php - Reporte de ventas
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../login/login.php');
    exit;
}

$ventas_mensuales = $conexion->query("
    SELECT 
        DATE_FORMAT(fecha_pedido, '%Y-%m') as mes,
        COUNT(*) as pedidos,
        SUM(total) as total
    FROM pedidos 
    WHERE estado != 'cancelado'
    GROUP BY mes
    ORDER BY mes DESC
    LIMIT 6
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas - Admin DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 2rem;">🍬</span>
                <h1 style="display: inline-block; margin-left: 0.5rem; color: #feca57;">REPORTE DE VENTAS</h1>
            </div>
            <a href="index.php" class="btn-secondary">← Volver</a>
        </div>
        
        <div class="admin-grid">
            <aside class="admin-sidebar">
                <ul>
                    <li><a href="index.php">📊 Dashboard</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="pedidos.php">📋 Pedidos</a></li>
                    <li><a href="clientes.php">👥 Clientes</a></li>
                    <li><a href="inventario.php">📦 Inventario</a></li>
                    <li><a href="ventas.php" class="active">💰 Ventas</a></li>
                    <li><a href="../login/cerrar.php" style="color: #f44336;">🚪 Cerrar sesión</a></li>
                </ul>
            </aside>
            
            <main>
                <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 15px;">
                    <h3 style="color: #feca57; margin-bottom: 1rem;">📊 Ventas Mensuales</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <?php 
                        $ventas_data = [];
                        while ($v = $ventas_mensuales->fetch_assoc()) {
                            $ventas_data[] = $v;
                        }
                        $max = !empty($ventas_data) ? max(array_column($ventas_data, 'total')) : 1;
                        ?>
                        
                        <?php foreach (array_reverse($ventas_data) as $v): ?>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="min-width: 80px; color: #aaa;">📅 <?php echo $v['mes']; ?></div>
                                <div style="flex: 1; background: rgba(255,255,255,0.05); border-radius: 10px; height: 35px; overflow: hidden; position: relative;">
                                    <div style="height: 100%; width: <?php echo ($v['total'] / $max) * 100; ?>%; background: linear-gradient(90deg, #ff6b6b, #feca57); border-radius: 10px; display: flex; align-items: center; justify-content: flex-end; padding-right: 10px; transition: width 1s ease;">
                                        <span style="font-size: 0.8rem; font-weight: bold; color: #1a0a2e;">💰 Bs. <?php echo number_format($v['total'], 0); ?></span>
                                    </div>
                                </div>
                                <div style="min-width: 80px; color: #aaa; font-size: 0.9rem;">📦 <?php echo $v['pedidos']; ?> pedidos</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>