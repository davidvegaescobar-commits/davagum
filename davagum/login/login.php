<?php
// login/login.php - Página de login con logo
session_start();

$USUARIO_VALIDO = 'DAVAGUM';
$CONTRASENA_VALIDA = '1234';

if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    header('Location: ../index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    
    if ($usuario === $USUARIO_VALIDO && $password === $CONTRASENA_VALIDA) {
        $_SESSION['logueado'] = true;
        $_SESSION['usuario'] = $usuario;
        header('Location: ../index.php');
        exit;
    } else {
        $error = "❌ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAVAGUM - Acceso</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="icon" href="../img/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a0a2e 0%, #2d1b4e 50%, #1a0a2e 100%);
            font-family: 'Montserrat', sans-serif;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            padding: 3rem;
            border-radius: 30px;
            border: 2px solid rgba(255, 107, 107, 0.3);
            max-width: 420px;
            width: 100%;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.8s ease;
            text-align: center;
        }
        .login-box .logo-img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin: 0 auto 0.5rem;
            display: block;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            padding: 0.5rem;
        }
        .login-box h1 {
            font-size: 2.5rem;
            color: #ff6b6b;
            margin-bottom: 0.3rem;
            font-weight: 900;
            letter-spacing: 3px;
        }
        .login-box .subtitle {
            color: #feca57;
            font-size: 0.8rem;
            margin-bottom: 2rem;
            letter-spacing: 2px;
        }
        .login-box .credential-info {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 0.8rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .login-box .credential-info small {
            color: #888;
            font-size: 0.8rem;
        }
        .login-box .credential-info strong {
            color: #feca57;
        }
        .login-box .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        .login-box label {
            display: block;
            color: #ccc;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .login-box input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
        }
        .login-box input:focus {
            outline: none;
            border-color: #ff6b6b;
            box-shadow: 0 0 20px rgba(255, 107, 107, 0.2);
        }
        .login-box input::placeholder {
            color: #555;
        }
        .login-box .btn-login {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 15px;
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: #1a0a2e;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 2px;
        }
        .login-box .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
        }
        .login-box .error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid #f44336;
            color: #f44336;
            padding: 0.8rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }
        .login-box .footer-text {
            color: #666;
            margin-top: 1.5rem;
            font-size: 0.75rem;
        }
        .login-box .footer-text span {
            color: #ff6b6b;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="../img/logo.png" alt="DAVAGUM" class="logo-img" onerror="this.style.display='none'">
        <h1>DAVAGUM</h1>
        <p class="subtitle">✦ LA EXPERIENCIA QUE SE SABOREA ✦</p>
        
        <div class="credential-info">
            <small>🔑 Usuario: <strong>DAVAGUM</strong> | Contraseña: <strong>1234</strong></small>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>👤 USUARIO</label>
                <input type="text" name="usuario" placeholder="DAVAGUM" required autofocus>
            </div>
            
            <div class="form-group">
                <label>🔒 CONTRASEÑA</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-login">🚪 INGRESAR</button>
        </form>
        
        <div class="footer-text">
            <span>🍬</span> DAVAGUM - Gomitas con alcohol <span>🍬</span>
        </div>
    </div>
</body>
</html>