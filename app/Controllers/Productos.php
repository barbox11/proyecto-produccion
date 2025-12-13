<?php

namespace App\Controllers;

use App\Models\ProductosModel;

class Productos extends BaseController
{
    protected $productoModel;
    
    public function __construct()
    {
        $this->productoModel = new ProductosModel();
    }
    
    public function index()
    {
        $productos = $this->productoModel->findAll();
        
        $data = [
            'titulo' => 'Listado de Productos', 
            'productos' => $productos
        ];
        
        return view('productos', $data);
    }

    public function detalle($sku)
    {
        $producto = $this->productoModel->find($sku);
        
        if (!$producto) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Producto no encontrado');
        }
        
        $data = [
            'producto' => $producto,
            'sku' => $sku
        ];
        
        return view('layout/header')
            . view('detalle', $data)
            . view('layout/footer');
    }
    
    public function buscar($nombre)
    {
        $productos = $this->productoModel
            ->like('nombre', $nombre)
            ->findAll();
        
        $data = [
            'titulo' => 'Resultados de búsqueda: ' . $nombre,
            'productos' => $productos
        ];
        
        return view('productos', $data);
    }
}