<?php
// aca se inicia la sesion 
session_start();
// aca se carga la bd, los tokens y los modelos
require_once '../../config/db.php';
require_once '../Models/Tarea.php';
require_once '../Models/Categoria.php';
require_once '../helpers/csrf.php';

// aca tenemos la clase del controlador de las tareas 
class TareaController {
    private $conexion;
    private $usuario_id;

    // el constructor para guardar la conexion y veririficar la sesion
    public function __construct($conexion) {
        $this->conexion = $conexion;
        $this->verificarSesion();
    }

    // aca verificamos que el usuario este debidamente autenticado
    private function verificarSesion() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: ../Views/auth/login.php");
            exit();
        }
        $this->usuario_id = $_SESSION['usuario_id'];
    }

    // aca eliminamos una tarea pero nos basamos y aseguramos que le pertenezca al usuario
    public function eliminar() {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            Tarea::eliminar($this->conexion, $id, $this->usuario_id);
            header("Location: /gold_task/app/Controllers/DashboardController.php");
            exit();
        }
    }

    // aca marcamos una tarea como completada, en base al id del usuario tambien y el id de la tarea
    public function completar() {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            Tarea::completar($this->conexion, $id, $this->usuario_id);
            header("Location: /gold_task/app/Controllers/DashboardController.php");
            exit();
        }
    }

    // aca msotramos la informacion del formulario para la creacion de una tarea
    public function crearForm() {
        $categorias = Categoria::obtenerTodas($this->conexion);
        require_once '../Views/tasks/crear_tarea.php';
    }

    // aca procesamos en esta funcion la creacion de una nueva tarea con las respectivas validaciones y la seguridad del csrf 
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verificar token CSRF
            if (!isset($_POST['csrf_token']) || !verificarTokenCSRF($_POST['csrf_token'])) {
                die("Error de seguridad: token CSRF inválido");
            }

            // aca recogemos los datos del formulario 
            $titulo = trim($_POST['titulo']);
            $fecha_vencimiento = $_POST['fecha_vencimiento'];
            $hora = $_POST['hora'] ?? null;
            $ubicacion = $_POST['ubicacion'] ?? null;
            $observaciones = $_POST['observaciones'] ?? null;
            $prioridad = (int)$_POST['prioridad'];
            $categoria_id = (int)$_POST['categoria_id'];

            // aca validamos que el titlo tenga al menos 8 caracteres
            if (strlen($titulo) < 8) {
                echo "<script>alert('El título debe tener al menos 8 caracteres'); window.history.back();</script>";
                exit();
            }
            // aca validamos que la fecha no sea anterior a la de hoy
            if ($fecha_vencimiento < date('Y-m-d')) {
                echo "<script>alert('La fecha no puede ser anterior a hoy'); window.history.back();</script>";
                exit();
            }
            // aca validamos que la prioridad de la tarea
            if (!in_array($prioridad, [1,2,3])) {
                echo "<script>alert('Prioridad inválida'); window.history.back();</script>";
                exit();
            }
            // aca validamos que las observaciones no excedan los 250 caracteres
            if (strlen($observaciones) > 250) {
                echo "<script>alert('Las observaciones no pueden superar los 250 caracteres'); window.history.back();</script>";
                exit();
            }

            // aca como tal creamos la tarea 
            Tarea::crear(
                $this->conexion, $titulo, $fecha_vencimiento, $hora,
                $ubicacion, $observaciones, $prioridad, $this->usuario_id, $categoria_id
            );
            header("Location: /gold_task/app/Controllers/DashboardController.php");
            exit();
        }
    }

    // aca se muestra el formulario para la edicion de la tarea
    public function editarForm() {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            // aca se obtiene la tarea unicamente si es del usuario
            $tarea = Tarea::obtenerPorIdYUsuario($this->conexion, $id, $this->usuario_id);
            if (!$tarea) {
                header("Location: /gold_task/app/Controllers/DashboardController.php");
                exit();
            }
            $categorias = Categoria::obtenerTodas($this->conexion);
            require_once '../Views/tasks/editar_tarea.php';
        }
    }

    // aca se procesa la actualizacion de una tarea
    public function editar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verificar CSRF
            if (!isset($_POST['csrf_token']) || !verificarTokenCSRF($_POST['csrf_token'])) {
                die("Error de seguridad: token CSRF inválido");
            }

            $id = (int)$_POST['id'];
            $titulo = trim($_POST['titulo']);
            $fecha_vencimiento = $_POST['fecha_vencimiento'];
            $hora = $_POST['hora'] ?? null;
            $ubicacion = $_POST['ubicacion'] ?? null;
            $observaciones = $_POST['observaciones'] ?? null;
            $prioridad = (int)$_POST['prioridad'];
            $categoria_id = (int)$_POST['categoria_id'];

            // validamos el titulo con 8 catacteres como minimo
            if (strlen($titulo) < 8) {
                echo "<script>alert('El título debe tener al menos 8 caracteres'); window.history.back();</script>";
                exit();
            }
            // validamos que la fecha no sea anterior al dia de hoy
            if ($fecha_vencimiento < date('Y-m-d')) {
                echo "<script>alert('La fecha no puede ser anterior a hoy'); window.history.back();</script>";
                exit();
            }
            // validamos la prioridad de la tarea
            if (!in_array($prioridad, [1,2,3])) {
                echo "<script>alert('Prioridad inválida'); window.history.back();</script>";
                exit();
            }
            // aca validamos el campo de observaciones, con maximo 250 carcteres
            if (strlen($observaciones) > 250) {
                echo "<script>alert('Las observaciones no pueden superar los 250 caracteres'); window.history.back();</script>";
                exit();
            }

            // aca verificamos la seguridad m,ediante ownership antes de actualizar
            $tarea = Tarea::obtenerPorIdYUsuario($this->conexion, $id, $this->usuario_id);
            if (!$tarea) {
                header("Location: /gold_task/app/Controllers/DashboardController.php");
                exit();
            }

            // aca ya actualizamos la tarea y lo mandamos al dashboard con ella actualizada
            Tarea::actualizar(
                $this->conexion, $id, $this->usuario_id, $titulo, $fecha_vencimiento,
                $hora, $ubicacion, $observaciones, $prioridad, $categoria_id
            );
            header("Location: /gold_task/app/Controllers/DashboardController.php");
            exit();
        }
    }
}

//  aca esta el enrutamiento segun la accion
$accion = $_GET['accion'] ?? '';
$controller = new TareaController($conexion);
switch ($accion) {
    case 'eliminar': $controller->eliminar(); break;
    case 'completar': $controller->completar(); break;
    case 'crear_form': $controller->crearForm(); break;
    case 'crear': $controller->crear(); break;
    case 'editar_form': $controller->editarForm(); break;
    case 'editar': $controller->editar(); break;
    default: header("Location: /gold_task/app/Controllers/DashboardController.php"); exit();
}