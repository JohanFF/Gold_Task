<?php
$host = "localhost";   // este es el servidor de la base de datos, que es localhost
$user = "root";        // aca ponemos el usuario de mySQL
$pass = "";            // XAMPP pone aca la contraseña vacia por defecto
$db   = "gold_task_db"; // aca tenemos el nombre de la base de datos
$port = 3307;          // este es el puerto por defecto de SQL

// aca intentamos con try catch (para caso de excepciones) conectarnos usando mySQLli
try {
    $conexion = mysqli_connect($host, $user, $pass, $db, $port);
} catch (mysqli_sql_exception $e) {
    // si la conexion falla entonces se enseña el error
    die("Error de conexión: " . $e->getMessage());
}
// si la conexion no falla entonces la variable queda disponible