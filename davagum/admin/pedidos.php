<?php
// admin/pedidos.php - Gestión de pedidos
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../login/login.php');
    exit;
}

if (isset($_POST['actualizar_estado'])) {
    $pedido_id = $_POST['pedido_id'];
    $estado = $_POST['estado'];
    $conexion->query("UPDATE pedidos SET estado = '$estado' WHERE id = $pedido_id");
    header('Location: pedidos.php');
    exit;
}

$pedidos = $conexion->query("
    SELECT p.*, u.nombre_completo, u.email, u.telefono 
    FROM pedidos p 
    JOIN usuarios u ON p.usuario_id = u.id 
    ORDER BY p.fecha_pedido DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Admin DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 2rem;">🍬</span>
                <h1 style="display: inline-block; margin-left: 0.5rem; color: #feca57;">GESTIÓN DE PEDIDOS</h1>
            </div>
            <a href="index.php" class="btn-secondary">← Volver</a>
        </div>
        
        <div class="admin-grid">
            <aside class="admin-sidebar">
                <ul>
                    <li><a href="index.php">📊 Dashboard</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="pedidos.php" class="active">📋 Pedidos</a></li>
                    <li><a href="clientes.php">👥 Clientes</a></li>
                    <li><a href="inventario.php">📦 Inventario</a></li>
                    <li><a href="ventas.php">💰 Ventas</a></li>
                    <li><a href="../login/cerrar.php" style="color: #f44336;">🚪 Cerrar sesión</a></li>
                </ul>
            </aside>
            
            <main>
                <div style="overflow-x: auto;">
                    <div class="tabla-pedidos">
                        <table>
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th>👤 Cliente</th>
                                    <th>📅 Fecha</th>
                                    <th>💰 Total</th>
                                    <th>📊 Estado</th>
                                    <th>⚙️ Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($p = $pedidos->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong>#<?php echo $p['id']; ?></strong></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($p['nombre_completo']); ?></strong><br>
                                            <small style="color: #aaa;">📧 <?php echo $p['email']; ?></small>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($p['fecha_pedido'])); ?></td>
                                        <td><strong style="color: #feca57;">Bs. <?php echo number_format($p['total'], 2); ?></strong></td>
                                        <td>
                                            <span class="estado-<?php echo $p['estado']; ?>">
                                                <?php 
                                                $icono = $p['estado'] == 'pendiente' ? '⏳' : ($p['estado'] == 'enviado' ? '🚚' : ($p['estado'] == 'entregado' ? '✅' : '❌'));
                                                echo $icono . ' ' . ucfirst($p['estado']); 
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="pedido_id" value="<?php echo $p['id']; ?>">
                                                <select name="estado" onchange="this.form.submit()" style="background: rgba(255,255,255,0.05); color: #fff; border: 1px solid rgba(255,255,255,0.1); border-radius: 5px; padding: 0.3rem;">
                                                    <option value="pendiente" <?php echo $p['estado'] == 'pendiente' ? 'selected' : ''; ?>>⏳ Pendiente</option>
                                                    <option value="enviado" <?php echo $p['estado'] == 'enviado' ? 'selected' : ''; ?>>🚚 Enviado</option>
                                                    <option value="entregado" <?php echo $p['estado'] == 'entregado' ? 'selected' : ''; ?>>✅ Entregado</option>
                                                    <option value="cancelado" <?php echo $p['estado'] == 'cancelado' ? 'selected' : ''; ?>>❌ Cancelado</option>
                                                </select>
                                                <button type="submit" name="actualizar_estado" style="background: #ff6b6b; color: #fff; border: none; padding: 0.3rem 0.8rem; border-radius: 5px; cursor: pointer;">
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