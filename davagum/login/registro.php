<?php
// login/registro.php
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    if ($password !== $confirm) {
        $error = "❌ Las contraseñas no coinciden";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO usuarios (nombre_completo, email, password) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sss", $nombre, $email, $hashed);
        
        if ($stmt->execute()) {
            header('Location: login.php?registro=exitoso');
            exit;
        } else {
            $error = "❌ Error al registrar: " . $conexion->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - DAVAGUM</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div style="text-align: center; font-size: 4rem;">🍬</div>
        <h2>📝 Crear Cuenta</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>👤 Nombre completo</label>
                <input type="text" name="nombre" required placeholder="Juan Pérez">
            </div>
            
            <div class="form-group">
                <label>📧 Correo electrónico</label>
                <input type="email" name="email" required placeholder="juan@email.com">
            </div>
            
            <div class="form-group">
                <label>🔒 Contraseña</label>
                <input type="password" name="password" required placeholder="**********">
            </div>
            
            <div class="form-group">
                <label>✅ Confirmar contraseña</label>
                <input type="password" name="confirm_password" required placeholder="**********">
            </div>
            
            <button type="submit" class="btn-primary">✅ REGISTRARSE</button>
        </form>
        
        <div class="auth-link">
            ¿Ya tienes cuenta? <a href="login.php">🔑 Inicia sesión</a>
        </div>
    </div>
</body>
</html>