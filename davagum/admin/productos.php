<?php
// admin/productos.php - Gestión de productos
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../login/login.php');
    exit;
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conexion->query("DELETE FROM productos WHERE id = $id");
    header('Location: productos.php?msg=eliminado');
    exit;
}

$productos = $conexion->query("SELECT * FROM productos ORDER BY categoria");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Admin DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 2rem;">🍬</span>
                <h1 style="display: inline-block; margin-left: 0.5rem; color: #feca57;">GESTIÓN DE PRODUCTOS</h1>
            </div>
            <a href="index.php" class="btn-secondary">← Volver</a>
        </div>
        
        <div class="admin-grid">
            <aside class="admin-sidebar">
                <ul>
                    <li><a href="index.php">📊 Dashboard</a></li>
                    <li><a href="productos.php" class="active">📦 Productos</a></li>
                    <li><a href="pedidos.php">📋 Pedidos</a></li>
                    <li><a href="clientes.php">👥 Clientes</a></li>
                    <li><a href="inventario.php">📦 Inventario</a></li>
                    <li><a href="ventas.php">💰 Ventas</a></li>
                    <li><a href="../login/cerrar.php" style="color: #f44336;">🚪 Cerrar sesión</a></li>
                </ul>
            </aside>
            
            <main>
                <div style="overflow-x: auto;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                        <h3 style="color: #feca57;">📋 Lista de Productos</h3>
                        <button class="btn-primary" onclick="location.href='productos.php?accion=agregar'">
                            ➕ Agregar Producto
                        </button>
                    </div>
                    
                    <?php if (isset($_GET['msg'])): ?>
                        <div class="alert alert-success">✅ Producto eliminado exitosamente</div>
                    <?php endif; ?>
                    
                    <div class="tabla-pedidos">
                        <table>
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th>🍬 Producto</th>
                                    <th>📊 Categoría</th>
                                    <th>🍷 Alcohol</th>
                                    <th>💰 Precio</th>
                                    <th>📦 Stock</th>
                                    <th>⚙️ Acciones</th>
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
                                        <td><?php echo $p['alcohol_porcentaje']; ?>%</td>
                                        <td><strong style="color: #feca57;">Bs. <?php echo number_format($p['precio'], 2); ?></strong></td>
                                        <td><?php echo $p['stock']; ?></td>
                                        <td>
                                            <a href="productos.php?editar=<?php echo $p['id']; ?>" style="color: #feca57; margin-right: 0.5rem; text-decoration: none;">✏️ Editar</a>
                                            <a href="productos.php?eliminar=<?php echo $p['id']; ?>" style="color: #f44336; text-decoration: none;" onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</a>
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