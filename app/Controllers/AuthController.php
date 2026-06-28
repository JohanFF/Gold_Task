<?php
// esta linea sirve para que se pueda iniciar sesión
session_start();
// aca vamos a cargar la conexion a la bd, el archivo usuario de mode la carpeta modelo y el helper de csrf 
require_once '../../config/db.php';
require_once '../Models/Usuario.php';
require_once '../helpers/csrf.php';

//  esta clase sirve para controlar la autenticacion
class AuthController {
    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    // esta funcion o metodo sirve para procesar el inicio de sesion
    public function login() {
        // Si es POST, procesar formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // aca se verifica el token csrf para mantener la seguridad
            if (!isset($_POST['csrf_token']) || !verificarTokenCSRF($_POST['csrf_token'])) {
                die("Error de seguridad: token CSRF inválido");
            }

            $email = $_POST['email'];
            $password = $_POST['password'];

            // aca validamos el formato del email, si falla nos imprime que el email no es valido y nos saca con el metodo exit
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "<script>alert('Email inválido'); window.history.back();</script>";
                exit();
            }

            // aca la variable $user sirve para buscar el usuario por email, utilizando la conexion a la bd y el email 
            $user = Usuario::buscarPorEmail($this->conexion, $email);

            // aca vamos a verificar que los datos sean correctos, si lo es, nos envia al dashboard
            if ($user && password_verify($password, $user['password'])) {
                // aca se regenera el id de la sesion para mantener el estandar de seguridad 
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nombre'] = $user['nombre'];
                header("Location: /gold_task/app/Controllers/DashboardController.php");
                exit();
            } else {
                echo "<script>alert('Credenciales incorrectas'); window.history.back();</script>";
                exit();
            }
        }
        //  aca se va a msotrar el formulario del login en caso de una peticion con get 
        require_once '../Views/auth/login.php';
    }

    // esta funcion sirve para procesar el registro
    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !verificarTokenCSRF($_POST['csrf_token'])) {
                die("Error de seguridad: token CSRF inválido");
            }

            $nombre = trim($_POST['nombre']);
            $email = $_POST['email'];
            $password = $_POST['password'];

            // aca hacemos las validaciones
            if (strlen($nombre) < 3) {
                echo "<script>alert('El nombre debe tener al menos 3 caracteres'); window.history.back();</script>";
                exit();
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "<script>alert('Email inválido'); window.history.back();</script>";
                exit();
            }
            if (strlen($password) < 8) {
                echo "<script>alert('La contraseña debe tener mínimo 8 caracteres'); window.history.back();</script>";
                exit();
            }

            // aca aplicamos el hash a la contraseña
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Intentar crear usuario
            $ok = Usuario::crear($this->conexion, $nombre, $email, $hash);

            if ($ok) {
                echo "<script>alert('Registro exitoso'); window.location='/gold_task/app/Views/auth/login.php';</script>";
                exit();
            } else {
                echo "<script>alert('El correo electrónico ya se encuentra registrado. Intenta con otro.'); window.history.back();</script>";
                exit();
            }
        } else {
            // aca mostramos el formulario del registro si la petición es GET
            require_once '../Views/auth/registro.php';
        }
    }
}

//aca usamo el enrutamiento en base a la accion
$accion = $_GET['accion'] ?? 'login';
$controller = new AuthController($conexion);
if ($accion === 'login') {
    $controller->login();
} elseif ($accion === 'registro') {
    $controller->registro();
}