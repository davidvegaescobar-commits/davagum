<?php
// admin/inventario.php - Gestión de inventario
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../login/login.php');
    exit;
}

if (isset($_POST['actualizar_stock'])) {
    $id = $_POST['producto_id'];
    $stock = $_POST['stock'];
    $conexion->query("UPDATE productos SET stock = $stock WHERE id = $id");
    header('Location: inventario.php?msg=actualizado');
    exit;
}

$productos = $conexion->query("SELECT * FROM productos ORDER BY categoria");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Admin DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 2rem;">🍬</span>
                <h1 style="display: inline-block; margin-left: 0.5rem; color: #feca57;">CONTROL DE INVENTARIO</h1>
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
                    <li><a href="inventario.php" class="active">📦 Inventario</a></li>
                    <li><a href="ventas.php">💰 Ventas</a></li>
                    <li><a href="../login/cerrar.php" style="color: #f44336;">🚪 Cerrar sesión</a></li>
                </ul>
            </aside>
            
            <main>
                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert alert-success">✅ Stock actualizado exitosamente</div>
                <?php endif; ?>
                
                <div style="overflow-x: auto;">
                    <div class="tabla-pedidos">
                        <table>
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th>🍬 Producto</th>
                                    <th>📊 Categoría</th>
                                    <th>📦 Stock Actual</th>
                                    <th>⚙️ Actualizar Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($p = $productos->fetch_assoc()): 
                                    $icono = $p['categoria'] == 'soft' ? '🍬' : ($p['categoria'] == 'medium' ? '🍭' : '🍫');
                                ?>
                                    <tr>
                                        <td>#<?php echo $p['id']; ?></td>
                                        <td><?php echo $icono . ' ' . htmlspecialchars($p['nombre']); ?></td>
                                        <td><?php echo strtoupper($p['categoria']); ?></td>
                                        <td>
                                            <span style="<?php echo $p['stock'] < 10 ? 'color: #f44336; font-weight: bold;' : 'color: #4CAF50;'; ?>">
                                                <?php echo $p['stock']; ?>
                                                <?php if ($p['stock'] < 10): ?>
                                                    ⚠️
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                                                <input type="hidden" name="producto_id" value="<?php echo $p['id']; ?>">
                                                <input type="number" name="stock" value="<?php echo $p['stock']; ?>" min="0" style="width: 80px; padding: 0.3rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 5px; color: #fff;">
                                                <button type="submit" name="actualizar_stock" class="btn-secondary" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">
                                                    ✅ Actualizar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>