Gold Task es una aplicación web full-stack diseñada para optimizar la productividad diaria, permitiendo a los usuarios registrarse de forma segura, crear tareas, asignarles prioridades y gestionar sus pendientes de manera eficiente.

# Enlace en Vivo

Puedes probar la aplicación en producción aquí:https://goldtask.infinityfreeapp.com/index.php

# Tecnologías Utilizadas

- **Backend:** PHP Nativo (Programación Orientada a Objetos - POO)
- **Base de Datos:** MySQL (Conexiones seguras mediante PDO)
- **Frontend:** HTML5, CSS3, JavaScript
- **Seguridad:** Implementación de hashing de contraseñas (`password_hash`) y validación de tokens CSRF.
- **Arquitectura:** Patrón Modelo-Vista-Controlador (MVC).

# Estructura del Proyecto

Este proyecto está organizado con buenas prácticas de desarrollo:

- `app/`: Contiene los Modelos, Vistas y Controladores (MVC).
- `config/`: Archivos de configuración de la base de datos con detección automática de entorno (Local/Producción).
