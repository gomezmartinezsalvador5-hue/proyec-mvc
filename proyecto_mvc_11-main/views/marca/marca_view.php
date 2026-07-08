<?php
/** @var array $datos Viene de MarcaController */
include "views/layouts/header.php"; 
?>

<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Listado de Marcas</h3>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalMarca">Nueva Marca</button>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre de Marca</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datos as $marca): ?>
                <tr>
                    <td><?php echo $marca['id']; ?></td>
                    <td><?php echo $marca['nombre']; ?></td>
                    <td>
                        <a href="index.php?c=Marca&a=editar&id=<?php echo $marca['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="index.php?c=Marca&a=eliminar&id=<?php echo $marca['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar marca?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para Nueva Marca -->
<div class="modal fade" id="modalMarca" tabindex="-1">
    <div class="modal-dialog">
        <form action="index.php?c=Marca&a=guardar" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Marca</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Marca</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Guardar Marca</button>
            </div>
        </form>
    </div>
</div>

<?php include "views/layouts/footer.php"; ?>