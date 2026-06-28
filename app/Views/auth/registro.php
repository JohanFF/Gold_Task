<?php require_once __DIR__ . '/../../helpers/csrf.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrarse - Gold Task</title>
    <link rel="stylesheet" href="/gold_task/public/assets/css/estilos.css">
</head>
<body>
<div class="flex-wrapper">
    <div class="container">
        <h1>Registro</h1>
        <!-- este formulario de registro lo envía a AuthController con la accion de registro -->
        <form action="/gold_task/app/Controllers/AuthController.php?accion=registro" method="POST">
            <!-- Token CSRF -->
            <input type="hidden" name="csrf_token" value="<?php echo generarTokenCSRF(); ?>">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña (mínimo 8 caracteres)" required>
            <button type="submit">Registrarme</button>
        </form>
        <!-- Enlace a login si ya tiene cuenta -->
        <p style="text-align:center; margin-top:15px;">
            ¿Ya tienes cuenta? <a href="/gold_task/app/Views/auth/login.php" style="color:#d4af37;">Inicia sesión</a>
        </p>
    </div>
</div>
</body>
</html>