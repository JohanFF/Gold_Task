<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gold Task - Mis Tareas</title>
    <link rel="stylesheet" href="/gold_task/public/assets/css/estilos.css">
</head>
<body>

<header class="main-header">
    <a href="/gold_task/public/index.php" class="brand">
        <img src="/gold_task/public/assets/img/logo.jpeg" class="logo-img">
        <h2 style="margin:0; color:#d4af37;">Gold Task</h2>
    </a>
    <nav class="nav-links">
        <!-- este saludo es hacia el usuario y tiene seguridad implementad -->
        <span style="color:#aaa; font-size:14px; margin-right:15px;">
            Hola, <?php echo htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <a href="/gold_task/app/Controllers/LogoutController.php" style="color:#e74c3c;">Salir</a>
    </nav>
</header>

<div class="dashboard-container">
    <!-- este es el diseño de la cabecera para titulo y el boton de nueva tarea -->
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #d4af37; padding-bottom:10px; margin-bottom:20px;">
        <h2 style="margin:0;">Mis Tareas</h2>
        <a href="/gold_task/app/Controllers/TareaController.php?accion=crear_form"
           style="background:#d4af37; color:#000; padding:8px 14px; border-radius:20px; text-decoration:none; font-weight:bold;">
            + Nueva Tarea
        </a>
    </div>

    <!-- diseño de filtro por categorias -->
    <div style="margin-bottom:25px;">
        <!-- Enlace "Todas" -->
        <a href="/gold_task/app/Controllers/DashboardController.php"
           style="display:inline-block; margin:4px; padding:7px 14px; border-radius:20px; text-decoration:none; font-size:13px;
           background:<?php echo !$categoria_filtro ? '#d4af37' : '#2c2c2c'; ?>;
           color:<?php echo !$categoria_filtro ? '#000' : '#fff'; ?>;">
            Todas
        </a>
        <?php foreach ($categorias as $categoria): ?>
            <a href="/gold_task/app/Controllers/DashboardController.php?categoria_id=<?php echo $categoria->getId(); ?>"
               style="display:inline-block; margin:4px; padding:7px 14px; border-radius:20px; text-decoration:none; font-size:13px;
               background:<?php echo $categoria_filtro === $categoria->getId() ? '#d4af37' : '#2c2c2c'; ?>;
               color:<?php echo $categoria_filtro === $categoria->getId() ? '#000' : '#fff'; ?>;">
                <?php echo htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- aca se imprime un mensaje por si no hay tareas, y lleva diseño tambien-->
    <?php if (empty($tareas)): ?>
        <div style="text-align:center; color:#aaa; margin-top:50px; padding:30px; border:2px dashed #333; border-radius:10px;">
            <p>No tienes tareas en esta categoría.</p>
            <p><small>Añade algo nuevo para empezar</small></p>
        </div>
    <?php endif; ?>

    <!-- esta es la lista de tareas con su respectivo diseño -->
    <?php foreach ($tareas as $tarea): ?>
        <!-- esta es la tarjeta de la tarea, que cambia de color en base a la prioridad de la tarea -->
        <div class="task-card"
             style="border-left:8px solid <?php
                if ($tarea->estaCompletada()) echo '#2ecc71';          // verde si la tarea esta completada
                elseif ($tarea->getPrioridad() == 3) echo '#e74c3c';   // rojo si es de prioridad alta
                elseif ($tarea->getPrioridad() == 2) echo '#f1c40f';   // amarillo si es de prioridad media
                else echo '#3498db';                                    // azul si es de priuoridad baja
             ?>;
             opacity:<?php echo $tarea->estaCompletada() ? '0.6' : '1'; ?>;">
            <!-- este es el diseño del contenido de la tarea -->
            <div class="task-info" style="<?php echo $tarea->estaCompletada() ? 'text-decoration:line-through; color:#777;' : ''; ?>">
                <strong style="font-size:18px;"><?php echo htmlspecialchars($tarea->getTitulo(), ENT_QUOTES, 'UTF-8'); ?></strong><br>
                <small style="color:#d4af37;">📅 Vence: <?php echo date('d M Y', strtotime($tarea->getFechaVencimiento())); ?></small>
                <?php if ($tarea->getHora()): ?>
                    <small style="color:#aaa;"> · 🕐 <?php echo htmlspecialchars($tarea->getHora(), ENT_QUOTES, 'UTF-8'); ?></small>
                <?php endif; ?>
                <?php if ($tarea->getUbicacion()): ?>
                    <br><small style="color:#aaa;">📍 <?php echo htmlspecialchars($tarea->getUbicacion(), ENT_QUOTES, 'UTF-8'); ?></small>
                <?php endif; ?>
                <?php if ($tarea->getObservaciones()): ?>
                    <br><small style="color:#aaa;">📝 <?php echo htmlspecialchars($tarea->getObservaciones(), ENT_QUOTES, 'UTF-8'); ?></small>
                <?php endif; ?>
                <?php if ($tarea->estaVencida() && !$tarea->estaCompletada()): ?>
                    <br><small style="color:#e74c3c;">⚠ Tarea vencida</small>
                <?php endif; ?>
            </div>
            <!-- estos son los botones de accion-->
            <div style="display:flex; gap:15px; align-items:center;">
                <?php if (!$tarea->estaCompletada()): ?>
                    <a href="/gold_task/app/Controllers/TareaController.php?accion=completar&id=<?php echo $tarea->getId(); ?>"
                       style="color:#2ecc71; font-weight:bold; font-size:14px; text-decoration:none;">Completar</a>
                <?php else: ?>
                    <span style="color:#2ecc71; font-weight:bold;">Hecho</span>
                <?php endif; ?>
                <?php if ($tarea->esEditable()): ?>
                    <a href="/gold_task/app/Controllers/TareaController.php?accion=editar_form&id=<?php echo $tarea->getId(); ?>"
                       style="color:#f1c40f; font-size:14px; text-decoration:none;">Editar</a>
                <?php endif; ?>
                <a href="/gold_task/app/Controllers/TareaController.php?accion=eliminar&id=<?php echo $tarea->getId(); ?>"
                   style="color:#e74c3c; font-size:14px; text-decoration:none;"
                   onclick="return confirm('¿Borrar esta tarea?')">Eliminar</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>