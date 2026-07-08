<?php
require_once "config/conexion.php";
try {
    $pdo = Conexion::conectar();
    echo "Conexión exitosa a la base de datos.\n";
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas encontradas: " . implode(", ", $tables) . "\n";
    
    foreach ($tables as $table) {
        echo "\nEstructura de la tabla '$table':\n";
        $columns = $pdo->query("DESCRIBE $table")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $col) {
            echo "- {$col['Field']} ({$col['Type']})\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
