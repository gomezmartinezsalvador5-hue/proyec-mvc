<?php
require_once "config/conexion.php";

class ProductoModel {
    /**
     * Lista todos los productos con el nombre de su categoría y marca
     */
    public static function listar(): array {
        $stmt = Conexion::conectar()->prepare("
            SELECT p.*, c.nombre as categoria_nombre, m.nombre as marca_nombre 
            FROM productos p 
            INNER JOIN categorias c ON p.id_categoria = c.id
            INNER JOIN marcas m ON p.id_marca = m.id
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Inserta un nuevo producto
     */
    public static function insertar(string $nombre, float $precio, int $stock, int $id_categoria, int $id_marca): bool {
        $stmt = Conexion::conectar()->prepare("INSERT INTO productos (nombre, precio, stock, id_categoria, id_marca) VALUES (:nombre, :precio, :stock, :id_categoria, :id_marca)");
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":stock", $stock, PDO::PARAM_INT);
        $stmt->bindParam(":id_categoria", $id_categoria, PDO::PARAM_INT);
        $stmt->bindParam(":id_marca", $id_marca, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Obtiene un producto por su ID
     */
    public static function obtenerPorId(int $id): array|bool {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza los datos de un producto
     */
    public static function actualizar(int $id, string $nombre, float $precio, int $stock, int $id_categoria, int $id_marca): bool {
        $stmt = Conexion::conectar()->prepare("UPDATE productos SET nombre = :nombre, precio = :precio, stock = :stock, id_categoria = :id_categoria, id_marca = :id_marca WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":stock", $stock, PDO::PARAM_INT);
        $stmt->bindParam(":id_categoria", $id_categoria, PDO::PARAM_INT);
        $stmt->bindParam(":id_marca", $id_marca, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Elimina un producto
     */
    public static function eliminar(int $id): bool {
        $stmt = Conexion::conectar()->prepare("DELETE FROM productos WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}