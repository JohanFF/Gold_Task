<?php

// aca tenemos una clase que representa una tarea con toda su informacion, almacenada en las propiedades privadas 
class Tarea {
    private int $id;
    private string $titulo;
    private string $fecha_vencimiento;
    private ?string $hora;
    private ?string $ubicacion;
    private ?string $observaciones;
    private int $prioridad;
    private int $usuario_id;
    private int $completada;
    private ?int $categoria_id;

    // aca esta el constructor, que sirve para asignar la informacion a cada propiedad 
    public function __construct(int $id, string $titulo, string $fecha_vencimiento, ?string $hora, ?string $ubicacion, ?string $observaciones, int $prioridad, int $usuario_id, int $completada, ?int $categoria_id
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha_vencimiento = $fecha_vencimiento;
        $this->hora = $hora;
        $this->ubicacion = $ubicacion;
        $this->observaciones = $observaciones;
        $this->prioridad = $prioridad;
        $this->usuario_id = $usuario_id;
        $this->completada = $completada;
        $this->categoria_id = $categoria_id;
    }

    // aca tenemos unos getters para controlar el acceso
    public function getId(): int { return $this->id; }
    public function getTitulo(): string { return $this->titulo; }
    public function getFechaVencimiento(): string { return $this->fecha_vencimiento; }
    public function getHora(): ?string { return $this->hora; }
    public function getUbicacion(): ?string { return $this->ubicacion; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function getPrioridad(): int { return $this->prioridad; }
    public function getCompletada(): int { return $this->completada; }
    public function getCategoriaId(): ?int { return $this->categoria_id; }

    // aca verificamos si la tarea se vencio en base a la fehca de hoy 
    public function estaVencida(): bool {
        return $this->fecha_vencimiento < date('Y-m-d');
    }

    // aca verificamos que, si la tarea ya fue completada, entonces retornamos true con el 1
    public function estaCompletada(): bool {
        return $this->completada === 1;
    }

    // aca verificamos si se puede editar o no una tarea en base a si esta vencida o si esta completada 
    public function esEditable(): bool {
        return !$this->estaVencida() && !$this->estaCompletada();
    }

    // aca obtenemos todas las tareas del usuario
    public static function obtenerPorUsuario($conexion, int $usuario_id): array {
        $stmt = mysqli_prepare($conexion, "SELECT * FROM tareas WHERE usuario_id = ? ORDER BY fecha_vencimiento ASC");
        mysqli_stmt_bind_param($stmt, "i", $usuario_id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $tareas = [];
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $tareas[] = new Tarea(
                $fila['id'], $fila['titulo'], $fila['fecha_vencimiento'], $fila['hora'],
                $fila['ubicacion'], $fila['observaciones'], $fila['prioridad'],
                $fila['usuario_id'], $fila['completada'], $fila['categoria_id']
            );
        }
        return $tareas;
    }

    // aca obtenemos las tareas por categoria 
    public static function obtenerPorCategoria($conexion, int $usuario_id, int $categoria_id): array {
        $stmt = mysqli_prepare($conexion, "SELECT * FROM tareas WHERE usuario_id = ? AND categoria_id = ? ORDER BY fecha_vencimiento ASC");
        mysqli_stmt_bind_param($stmt, "ii", $usuario_id, $categoria_id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $tareas = [];
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $tareas[] = new Tarea(
                $fila['id'], $fila['titulo'], $fila['fecha_vencimiento'], $fila['hora'],
                $fila['ubicacion'], $fila['observaciones'], $fila['prioridad'],
                $fila['usuario_id'], $fila['completada'], $fila['categoria_id']
            );
        }
        return $tareas;
    }

    // aca obtenemos una tarea por id y usuario, y se verifica el ownership
    public static function obtenerPorIdYUsuario($conexion, int $id_tarea, int $usuario_id): ?Tarea {
        $stmt = mysqli_prepare($conexion, "SELECT * FROM tareas WHERE id = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id_tarea, $usuario_id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $fila = mysqli_fetch_assoc($resultado);
        if (!$fila) return null;
        return new Tarea(
            $fila['id'], $fila['titulo'], $fila['fecha_vencimiento'], $fila['hora'],
            $fila['ubicacion'], $fila['observaciones'], $fila['prioridad'],
            $fila['usuario_id'], $fila['completada'], $fila['categoria_id']
        );
    }

    // aca esta funcion crea una nueva tarea, con los campos a llenar ya establecidos
    public static function crear(
        $conexion,
        string $titulo,
        string $fecha_vencimiento,
        ?string $hora,
        ?string $ubicacion,
        ?string $observaciones,
        int $prioridad,
        int $usuario_id,
        int $categoria_id
    ): bool {
        $stmt = mysqli_prepare($conexion, "INSERT INTO tareas (titulo, fecha_vencimiento, hora, ubicacion, observaciones, prioridad, usuario_id, categoria_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssiii", $titulo, $fecha_vencimiento, $hora, $ubicacion, $observaciones, $prioridad, $usuario_id, $categoria_id);
        return mysqli_stmt_execute($stmt);
    }

    // aca se actualiza la tarea con la funcion
    public static function actualizar(
        $conexion,
        int $id_tarea,
        int $usuario_id,
        string $titulo,
        string $fecha_vencimiento,
        ?string $hora,
        ?string $ubicacion,
        ?string $observaciones,
        int $prioridad,
        int $categoria_id
    ): bool {
        $stmt = mysqli_prepare($conexion, "UPDATE tareas SET titulo=?, fecha_vencimiento=?, hora=?, ubicacion=?, observaciones=?, prioridad=?, categoria_id=? WHERE id=? AND usuario_id=?");
        mysqli_stmt_bind_param($stmt, "sssssiiii", $titulo, $fecha_vencimiento, $hora, $ubicacion, $observaciones, $prioridad, $categoria_id, $id_tarea, $usuario_id);
        return mysqli_stmt_execute($stmt);
    }

    // aca eliminamos la tarea
    public static function eliminar($conexion, int $id_tarea, int $usuario_id): bool {
        $stmt = mysqli_prepare($conexion, "DELETE FROM tareas WHERE id = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id_tarea, $usuario_id);
        return mysqli_stmt_execute($stmt);
    }

    // aca marcamos una tarea como completada
    public static function completar($conexion, int $id_tarea, int $usuario_id): bool {
        $stmt = mysqli_prepare($conexion, "UPDATE tareas SET completada = 1 WHERE id = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $id_tarea, $usuario_id);
        return mysqli_stmt_execute($stmt);
    }
}