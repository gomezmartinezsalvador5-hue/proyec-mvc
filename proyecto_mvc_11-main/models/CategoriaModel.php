<?php
require_once "config/conexion.php";

class CategoriaModel {
    /**
     * Lista todas las categorías
     * @return array
     */
    public static function listar(): array {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM categorias");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Inserta una nueva categoría
     */
    public static function insertar(string $nombre): bool {
        $stmt = Conexion::conectar()->prepare("INSERT INTO categorias (nombre) VALUES (:nombre)");
        $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Obtiene una categoría por su ID
     */
    public static function obtenerPorId(int $id): array|bool {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM categorias WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza los datos de una categoría
     */
    public static function actualizar(int $id, string $nombre): bool {
        $stmt = Conexion::conectar()->prepare("UPDATE categorias SET nombre = :nombre WHERE id = :id");
        $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Elimina una categoría
     */
    public static function eliminar(int $id): bool {
        $stmt = Conexion::conectar()->prepare("DELETE FROM categorias WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
