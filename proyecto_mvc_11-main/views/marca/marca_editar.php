<?php
/** @var array $marca Viene de MarcaController */
include "views/layouts/header.php"; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">Editar Marca</h3>
            </div>
            <form action="index.php?c=Marca&a=actualizar" method="POST" class="card-body">
                <input type="hidden" name="id" value="<?php echo $marca['id']; ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Marca</label>
                    <input type="text" name="nombre" class="form-control" value="<?php echo $marca['nombre']; ?>" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?c=Marca" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-warning">Actualizar Marca</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "views/layouts/footer.php"; ?>