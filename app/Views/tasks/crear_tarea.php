<?php require_once __DIR__ . '/../../helpers/csrf.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Tarea - Gold Task</title>
    <link rel="stylesheet" href="/gold_task/public/assets/css/estilos.css">
</head>
<body>
    <!-- este es el encabezado con el logo y la navegacion -->
    <header class="main-header">
        <a href="/gold_task/app/Controllers/DashboardController.php" class="brand">
            <img src="/gold_task/public/assets/img/logo.jpeg" alt="Logo" class="logo-img">
            <h2 style="margin:0;">Gold Task</h2>
        </a>
        <nav class="nav-links">
            <a href="/gold_task/app/Controllers/DashboardController.php">Mi Panel</a>
            <a href="/gold_task/app/Controllers/LogoutController.php" style="color:#e74c3c;">Salir</a>
        </nav>
    </header>

    <div class="flex-wrapper">
        <div class="container" style="width: 450px;">
            <h1>Crear Nueva Tarea</h1>
            <!-- este es el formulario para crear la tarea, y envia una accion de crear del controlador -->
            <form action="/gold_task/app/Controllers/TareaController.php?accion=crear" method="POST">
                <!-- Token CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo generarTokenCSRF(); ?>">
                <label>Título de la tarea:</label>
                <!-- aca validamos que sean minimo 8 caracteres -->
                <input type="text" name="titulo" placeholder="Ej: Ir al gimnasio" minlength="8" required>
                <label>Categoría:</label>
                <select name="categoria_id" required>
                    <option value="">-- Selecciona una categoría --</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo $categoria->getId(); ?>">
                            <?php echo htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label>Fecha de vencimiento:</label>
                <input type="date" name="fecha_vencimiento" required>
                <label>Hora: <small style="color:#aaa;">(opcional)</small></label>
                <input type="time" name="hora">
                <label>Ubicación: <small style="color:#aaa;">(opcional)</small></label>
                <input type="text" name="ubicacion" placeholder="Ej: Parque central">
                <label>Observaciones: <small style="color:#aaa;">(opcional, máximo 250 caracteres)</small></label>
                <!-- aca validamos que sean maximo 250 caracteres en las observaciones -->
                <textarea name="observaciones" placeholder="Detalles adicionales..." maxlength="250"
                    style="width:100%; padding:10px; background:#2c2c2c; color:white; border:1px solid #333; border-radius:6px; margin-bottom:20px; resize:vertical;"></textarea>
                <label>Prioridad:</label>
                <select name="prioridad">
                    <option value="1">Baja</option>
                    <option value="2">Media</option>
                    <option value="3">Alta</option>
                </select>
                <button type="submit">Guardar Tarea</button>
            </form>
            <p style="text-align:center; margin-top:15px;">
                <a href="/gold_task/app/Controllers/DashboardController.php" style="color:#666; text-decoration:none; font-size:14px;">← Cancelar y volver</a>
            </p>
        </div>
    </div>
</body>
</html>