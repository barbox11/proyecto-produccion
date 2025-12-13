<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductosModel extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'sku';

    protected $useAutoIncrement = false; // Porque usas SKU como clave

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['sku', 'nombre', 'stock', 'valor', 'descripcion', 'estado'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';

}