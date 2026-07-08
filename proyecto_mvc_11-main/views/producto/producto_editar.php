<?php
/** @var array $prod Viene de ProductoController */
/** @var array $categorias Viene de ProductoController */
/** @var array $marcas Viene de ProductoController */
include "views/layouts/header.php"; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">Editar Producto</h3>
            </div>
            <form action="index.php?c=Producto&a=actualizar" method="POST" class="card-body">
                <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" name="nombre" class="form-control" value="<?php echo $prod['nombre']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $prod['precio']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" value="<?php echo $prod['stock']; ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <select name="id_categoria" class="form-select" required>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $prod['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo $cat['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <select name="id_marca" class="form-select" required>
                        <?php foreach($marcas as $m): ?>
                            <option value="<?php echo $m['id']; ?>" <?php echo ($m['id'] == $prod['id_marca']) ? 'selected' : ''; ?>>
                                <?php echo $m['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?c=Producto" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-warning">Actualizar Datos</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "views/layouts/footer.php"; ?>