<?php
/** @var array $datos Viene de ProductoController */
/** @var array $categorias Viene de ProductoController */
/** @var array $marcas Viene de ProductoController */
include "views/layouts/header.php"; 
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Listado de Productos</h3>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalProd">Nuevo Producto</button>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datos as $prod): ?>
                <tr>
                    <td><?php echo $prod['id']; ?></td>
                    <td><?php echo $prod['nombre']; ?></td>
                    <td>S/ <?php echo number_format($prod['precio'], 2); ?></td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo $prod['categoria_nombre']; ?></span></td>
                    <td><span class="badge bg-secondary"><?php echo $prod['marca_nombre']; ?></span></td>
                    <td>
                        <a href="index.php?c=Producto&a=editar&id=<?php echo $prod['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="index.php?c=Producto&a=eliminar&id=<?php echo $prod['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para Nuevo Producto -->
<div class="modal fade" id="modalProd" tabindex="-1">
    <div class="modal-dialog">
        <form action="index.php?c=Producto&a=guardar" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="id_categoria" class="form-select" required>
                        <option value="">Seleccione Categoría</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['nombre']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <select name="id_marca" class="form-select" required>
                        <option value="">Seleccione Marca</option>
                        <?php foreach($marcas as $m): ?>
                            <option value="<?php echo $m['id']; ?>"><?php echo $m['nombre']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Guardar Producto</button>
            </div>
        </form>
    </div>
</div>

<?php include "views/layouts/footer.php"; ?>