<?php require_once __DIR__ . '/../../helpers/csrf.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarea - Gold Task</title>
    <link rel="stylesheet" href="/gold_task/public/assets/css/estilos.css">
</head>
<body>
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
    <div class="container" style="width:450px;">
        <h1>Editar Tarea</h1>
        <form action="/gold_task/app/Controllers/TareaController.php?accion=editar" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generarTokenCSRF(); ?>">
            <input type="hidden" name="id" value="<?php echo $tarea->getId(); ?>">
            <label>Título de la tarea:</label>
            <!-- aca validamos que la tarea tenga minimo 8 cartacteres -->
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($tarea->getTitulo(), ENT_QUOTES, 'UTF-8'); ?>" minlength="8" required>
            <label>Categoría:</label>
            <select name="categoria_id" required>
                <option value="">-- Selecciona una categoría --</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria->getId(); ?>"
                        <?php echo $categoria->getId() == $tarea->getCategoriaId() ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Fecha de vencimiento:</label>
            <input type="date" name="fecha_vencimiento" value="<?php echo $tarea->getFechaVencimiento(); ?>" required>
            <label>Hora (opcional):</label>
            <input type="time" name="hora" value="<?php echo htmlspecialchars($tarea->getHora(), ENT_QUOTES, 'UTF-8'); ?>">
            <label>Ubicación (opcional):</label>
            <input type="text" name="ubicacion" value="<?php echo htmlspecialchars($tarea->getUbicacion(), ENT_QUOTES, 'UTF-8'); ?>">
            <label>Observaciones (opcional, máximo 250 caracteres):</label>
            <!-- aca validamos y damos diseño a la vez, para comprobar que las observaciones sean de maximo 250 caracteres -->
            <textarea name="observaciones" maxlength="250" style="width:100%; padding:10px; background:#2c2c2c; color:white; border:1px solid #333; border-radius:6px; margin-bottom:20px;"><?php echo htmlspecialchars($tarea->getObservaciones(), ENT_QUOTES, 'UTF-8'); ?></textarea>
            <label>Prioridad:</label>
            <select name="prioridad">
                <option value="1" <?php echo $tarea->getPrioridad() == 1 ? 'selected' : ''; ?>>Baja</option>
                <option value="2" <?php echo $tarea->getPrioridad() == 2 ? 'selected' : ''; ?>>Media</option>
                <option value="3" <?php echo $tarea->getPrioridad() == 3 ? 'selected' : ''; ?>>Alta</option>
            </select>
            <button type="submit">Guardar Cambios</button>
        </form>
        <p style="text-align:center; margin-top:15px;">
            <a href="/gold_task/app/Controllers/DashboardController.php" style="color:#aaa; text-decoration:none;">← Cancelar</a>
        </p>
    </div>
</div>
</body>
</html>