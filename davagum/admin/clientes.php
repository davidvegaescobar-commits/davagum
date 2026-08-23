<?php
// admin/clientes.php - Gestión de clientes
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header('Location: ../login/login.php');
    exit;
}

$clientes = $conexion->query("SELECT * FROM usuarios WHERE rol = 'cliente' ORDER BY fecha_registro DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Admin DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <span style="font-size: 2rem;">🍬</span>
                <h1 style="display: inline-block; margin-left: 0.5rem; color: #feca57;">GESTIÓN DE CLIENTES</h1>
            </div>
            <a href="index.php" class="btn-secondary">← Volver</a>
        </div>
        
        <div class="admin-grid">
            <aside class="admin-sidebar">
                <ul>
                    <li><a href="index.php">📊 Dashboard</a></li>
                    <li><a href="productos.php">📦 Productos</a></li>
                    <li><a href="pedidos.php">📋 Pedidos</a></li>
                    <li><a href="clientes.php" class="active">👥 Clientes</a></li>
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
                                    <th>👤 Nombre</th>
                                    <th>📧 Email</th>
                                    <th>📱 Teléfono</th>
                                    <th>🏙️ Ciudad</th>
                                    <th>📅 Registro</th>
                                    <th>📋 Pedidos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($c = $clientes->fetch_assoc()): 
                                    $pedidos = $conexion->query("SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = {$c['id']}")->fetch_assoc()['total'];
                                ?>
                                    <tr>
                                        <td>#<?php echo $c['id']; ?></td>
                                        <td><?php echo htmlspecialchars($c['nombre_completo']); ?></td>
                                        <td><?php echo $c['email']; ?></td>
                                        <td><?php echo $c['telefono'] ?: '-'; ?></td>
                                        <td><?php echo $c['ciudad'] ?: '-'; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($c['fecha_registro'])); ?></td>
                                        <td><strong style="color: #feca57;"><?php echo $pedidos; ?></strong></td>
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