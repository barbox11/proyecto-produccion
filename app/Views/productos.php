<?= $this->include('layout/header'); ?>

<div class="bg-black min-vh-100 py-5">
    
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-black">Nuestra Colección</h2>
            <hr class="mx-auto text-success" style="width: 100px; height: 3px; opacity: 1;">
            <p class="text-secondary">Disponibilidad inmediata para entrega</p>
        </div>

        <div class="d-flex justify-content-end mb-3 gap-2">
            <span class="align-self-center text-white me-2">Filtrar por:</span>
            <div class="btn-group" role="group">
                <a href="<?= base_url('productos') ?>" class="btn btn-outline-secondary">Todos</a>
                
                <a href="<?= base_url('productos/filtrar/activo') ?>" class="btn btn-outline-success">Activos</a>
                
                <a href="<?= base_url('productos/filtrar/inactivo') ?>" class="btn btn-outline-danger">Inactivos</a>
            </div>
        </div>
        <div class="table-responsive"> 

        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle text-center border-secondary">
                <thead>
                    <tr class="table-active">
                        <th scope="col" class="py-3">Producto</th>
                        <th scope="col" class="py-3 text-start">Detalles</th>
                        <th scope="col" class="py-3">Stock</th>
                        <th scope="col" class="py-3">Precio</th>
                        <th scope="col" class="py-3">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($productos)): ?>
                        <?php foreach ($productos as $producto): ?>
                        <tr >
                            <td>
                                <img src="<?= base_url('img/' . ($producto['sku'] ?? 'default') . '.jpg') ?>" 
                                        alt="<?= $producto['nombre'] ?? 'Producto' ?>" 
                                        class="rounded border border-secondary"
                                        style="width: 100px; height: 100px; object-fit: cover;">
                            </td>
                            <td class="text-start">
                                <h5 class="mb-0"><?= $producto['nombre'] ?? 'Sin nombre' ?></h5>
                                <small class="text-secondary">SKU: <?= $producto['sku'] ?? 'N/A' ?></small>
                            </td>
                            <td>
                                <?php 
                                    // 1. Obtenemos el stock asegurándonos de que sea un número
                                    $stock = $producto['stock'] ?? 0;
                                    
                                    // 2. Definimos el color por defecto (Verde / bg-success)
                                    $colorStock = 'bg-success'; 

                                    // 3. Aplicamos las reglas
                                    if ($stock < 5) {
                                        $colorStock = 'bg-danger'; // Rojo si es crítico
                                    } elseif ($stock <= 20) {
                                        // Amarillo si es bajo. 
                                        // Nota: Agregamos 'text-dark' porque letra blanca sobre amarillo no se lee bien.
                                        $colorStock = 'bg-warning text-dark'; 
                                    }
                                ?>

                                <span class="badge <?= $colorStock ?> rounded-pill px-3">
                                    <?= $stock ?> disp.
                                </span>
                            </td>
                            <td class="fs-5 fw-bold text-success">
                                $<?= isset($producto['valor']) ? number_format($producto['valor'], 0, ',', '.') : '0' ?>
                            </td>
                            <td>
                                <a href="<?= base_url('productos/detalle/' . $producto['sku']) ?>" 
                                class="btn btn-outline-light btn-sm rounded-pill px-3">Ver</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <p class="text-secondary">No hay productos disponibles</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer'); ?>
