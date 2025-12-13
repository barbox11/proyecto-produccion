<?php

namespace App\Controllers;

class Productos extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $productos = $db->query('SELECT * FROM productos');
        $resultados = $productos->getResultArray(); 
        $data = [
            'titulo' => 'Listado de Productos', 
            'productos' => $resultados  
        ];
        
        // FALTABA ESTO: retornar la vista
        return view('productos', $data);
    }

    public function detalle($sku)
{
    $db = \Config\Database::connect();
    $query = $db->query('SELECT * FROM productos WHERE sku = ?', [$sku]);
    $producto = $query->getRowArray();
    
    if (!$producto) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    
    $data = [
        'producto' => $producto,
        'sku' => $sku
    ];
    
    return view('layout/header')
        . view('detalle', $data)
        . view('layout/footer');
}
}