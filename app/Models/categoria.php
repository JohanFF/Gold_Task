<?php

// aca tenemos la clase de una categoria de las tareas
class Categoria {
    private int $id;
    private string $nombre;

    public function __construct(int $id, string $nombre) {
        $this->id = $id;
        $this->nombre = $nombre;
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }

    // aca se obtienen todas las categorias 
    public static function obtenerTodas($conexion): array {
        $categorias = [];
        $resultado = mysqli_query($conexion, "SELECT * FROM categorias ORDER BY nombre ASC");
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $categorias[] = new Categoria($fila['id'], $fila['nombre']);
        }
        return $categorias;
    }
}