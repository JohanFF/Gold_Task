<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

// aca se inicia la sesion, si es que no esta activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a Gold Task</title>
    <!-- esta es la conexion a la hoja de estilos -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <!-- este es el encabezado con logo y navegacion -->
    <header class="main-header">
        <div class="brand">
            <img src="assets/img/logo.jpeg" alt="Logo" class="logo-img">
            <h2 style="margin:0;">Gold Task</h2>
        </div>
        <nav class="nav-links">
            <!-- si el usuario inicia sesion, muestra para ir al panel y salir -->
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <a href="/gold_task/app/Controllers/DashboardController.php">Mi Panel</a>
                <a href="/gold_task/app/Controllers/LogoutController.php" style="color: #e74c3c;">Salir</a>
            <?php else: ?>
                <!-- si el usuario no ha iniciado sesion entonces solo podra mostrar el inicio de sesion y registro-->
                <a href="../app/Views/auth/login.php">Entrar</a>
                <a href="../app/Views/auth/registro.php">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <!-- este es el diseño de la sesion principal de la cabecera -->
        <section class="section-card" style="text-align: center; margin-top: 50px;">
            <h1>Organiza tu éxito con Gold Task</h1>
            <p>La herramienta diseñada para optimizar tu productividad y el control de tus tareas diarias.</p>
            <br>
            <?php if(!isset($_SESSION['usuario_id'])): ?>
                <!-- este boton sirve para comenzar -->
                <a href="../app/Views/auth/registro.php" class="btn-cta">Comenzar ahora</a>
            <?php else: ?>
                <!-- si el usuario esta logueado lo manda al dashboard-->
                <a href="/gold_task/app/Controllers/DashboardController.php" class="btn-cta">Ir a mis tareas</a>
            <?php endif; ?>
        </section>

        <!-- este es el manual de uso rapido para goldtask -->
        <section class="section-card">
            <h2>Manual de Uso Rápido</h2>
            <div style="text-align: left; max-width: 600px; margin: 0 auto;">
                <p><strong>1. Cuenta:</strong> Regístrate e inicia sesión de forma segura.</p>
                <p><strong>2. Tareas:</strong> Crea tareas asignando prioridad (Baja, Media, Alta).</p>
                <p><strong>3. Gestión:</strong> Visualiza tus pendientes en el panel y elimínalos al terminar.</p>
            </div>
        </section>
    </main>

    <!-- este es el footer -->
    <footer style="text-align: center; padding: 40px; color: #666; font-size: 14px;">
        &copy; 2026 Gold Task.
    </footer>
</body>
</html>