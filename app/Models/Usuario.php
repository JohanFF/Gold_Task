<?php

// aca esta linea sirve para gestionar usuarios en inicio de sesion y su registro 
class Usuario {
    public static function emailExiste($conexion, $email) {
    $sql = "SELECT id FROM usuarios WHERE email = ? LIMIT 1";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    // Si encuentra filas, significa que el correo ya está registrado
    return mysqli_stmt_num_rows($stmt) > 0;
    }

    // aca busca un usuario por email y ademas da seguridad contra inyecciones de SQL B
    public static function buscarPorEmail($conexion, $email) {
        // Prepara la consulta con marcador ?
        $stmt = mysqli_prepare($conexion, "SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // aca se crea un nuevo usuario
    public static function crear($conexion, $nombre, $email, $hash) {
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $nombre, $email, $hash);

        try {
            // Intentamos ejecutar la inserción
            $resultado = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return $resultado; // Devuelve true si todo salió bien
        } catch (mysqli_sql_exception $e) {
            // Si el código de error es 1062 significa que el correo ya existía
            if ($e->getCode() == 1062) {
                mysqli_stmt_close($stmt);
                return false; // Le avisa al controlador que el correo está repetido
            }
            // Si es cualquier otro error de base de datos, lo lanza para no ocultarlo
            throw $e; 
        }
    }
}