    <div class="container py-5">
    <h1>Producto SKU: <?= $producto['sku'] ?></h1>
    
    <div class="row">
        <div class="col-md-6">
            <img src="<?= base_url('img/' . $producto['sku'] . '.jpg') ?>" 
                    alt="<?= $producto['nombre'] ?>" 
                    class="img-fluid rounded">
        </div>
        <div class="col-md-6">
            <h2><?= $producto['nombre'] ?></h2>
            <p class="text-muted">SKU: <?= $producto['sku'] ?></p>
            
            <!-- Descripción del producto -->
            <div class="mt-3 mb-3">
                <h5>Descripción:</h5>
                <p><?= $producto['descripción'] ?? 'Sin descripción' ?></p>
            </div>
            
            <h3 class="text-success">$<?= number_format($producto['valor'], 0, ',', '.') ?></h3>
            <p>Stock disponible: <span class="badge bg-success"><?= $producto['stock'] ?></span></p>
            
                <div class="mt-4 d-flex gap-2">
                    <a href="<?= base_url('productos') ?>" class="btn btn-secondary">Volver</a>

                    <?php 
                        if (strtolower($producto['estado']) == 'activo'): 
                    ?>
                        <a href="<?= base_url('productos/estado/' . $producto['sku'] . '/inactivo') ?>" 
                        class="btn btn-danger">
                        Inactivar Producto
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('productos/estado/' . $producto['sku'] . '/activo') ?>" 
                        class="btn btn-success">
                        Activar Producto
                        </a>
                    <?php endif; ?>
                </div>
            
                <div class="mt-3">
                    Estado actual: 
                    <?php if (strtolower($producto['estado']) == 'activo'): ?>
                        <span class="badge bg-success">Activo</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Inactivo</span>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</div>