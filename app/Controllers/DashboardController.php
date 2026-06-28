<?php
// aca iniciamos la sesion
session_start();
// cargamos la bd y modelos
require_once '../../config/db.php';
require_once '../Models/Tarea.php';
require_once '../Models/Categoria.php';

// este es el controlador del panel principal
class DashboardController {
    private $conexion;
    private $usuario_id;

    // este constructor guarda la conexion y verifica la sesion
    public function __construct($conexion) {
        $this->conexion = $conexion;
        $this->verificarSesion();
    }

    // aca la funcion verirfica que el usuario este autenticado 
    private function verificarSesion() {
        if (!isset($_SESSION['usuario_id'])) {
            header("Location: ../Views/auth/login.php");
            exit();
        }
        $this->usuario_id = $_SESSION['usuario_id'];
    }

    // esta funcion sirve para que se muestre el dashboard 
    public function index() {
        // aca se captura el filtro por categoria
        $categoria_filtro = isset($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;
        // aca se obtienen las tareas en base al filtro que se utilice
        if ($categoria_filtro) {
            $tareas = Tarea::obtenerPorCategoria($this->conexion, $this->usuario_id, $categoria_filtro);
        } else {
            $tareas = Tarea::obtenerPorUsuario($this->conexion, $this->usuario_id);
        }
        // aca obtenemos todas las categorias en lso botones que filtran por categoria
        $categorias = Categoria::obtenerTodas($this->conexion);
        // aca mandamos la ruta y cargamos el dashboard
        require_once '../Views/dashboard/dashboard.php';
    }
}

// esta es la ejecucion y la instancia de la clase
$controller = new DashboardController($conexion);
$controller->index();