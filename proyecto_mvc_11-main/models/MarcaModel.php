<?php
require_once "config/conexion.php";

class MarcaModel {
    /**
     * Lista todas las marcas
     */
    public static function listar(): array {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM marcas");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Inserta una nueva marca
     */
    public static function insertar(string $nombre): bool {
        $stmt = Conexion::conectar()->prepare("INSERT INTO marcas (nombre) VALUES (:nombre)");
        $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Obtiene una marca por su ID
     */
    public static function obtenerPorId(int $id): array|bool {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM marcas WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza los datos de una marca
     */
    public static function actualizar(int $id, string $nombre): bool {
        $stmt = Conexion::conectar()->prepare("UPDATE marcas SET nombre = :nombre WHERE id = :id");
        $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Elimina una marca
     */
    public static function eliminar(int $id): bool {
        $stmt = Conexion::conectar()->prepare("DELETE FROM marcas WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
