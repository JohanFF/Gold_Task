<!-- aca requerimos del csrf que nos sirve para la seguridad de la web-->
<?php require_once __DIR__ . '/../../helpers/csrf.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Gold Task</title>
    <link rel="stylesheet" href="/gold_task/public/assets/css/estilos.css">
</head>
<body>
<div class="flex-wrapper">
    <div class="container">
        <h1>Login</h1>
        <!-- este es el formulario del login, que lo envía a AuthController con la accion de login -->
        <form action="/gold_task/app/Controllers/AuthController.php?accion=login" method="POST">
            <!-- Token CSRF oculto -->
            <input type="hidden" name="csrf_token" value="<?php echo generarTokenCSRF(); ?>">
            <input type="email" name="email" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
        <p style="text-align:center; margin-top:15px;">
            ¿No tienes cuenta? <a href="/gold_task/app/Views/auth/registro.php" style="color:#d4af37;">Regístrate</a>
        </p>
    </div>
</div>
</body>
</html>