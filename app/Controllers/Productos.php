<?php

namespace App\Controllers;

use App\Models\ProductosModel;

class Productos extends BaseController
{
    protected $productoModel;
    
    public function __construct()
    {
        // Inicializamos el "Cocinero" (Modelo) una sola vez para usarlo en todas las funciones
        $this->productoModel = new ProductosModel();
    }
    
    // 1. LISTADO CON FILTROS INTELIGENTES
    public function index()
    {
        // Capturamos el filtro de la URL (Ej: ?filtro=activos)
        $filtro = $this->request->getGet('filtro');
        
        // Preparamos la consulta base
        // Nota: No ejecutamos findAll() todavía, primero aplicamos reglas
        $modelo = $this->productoModel;

        if ($filtro == 'activos') {
            // Si el filtro es activos, le decimos al cocinero: "Solo los que digan 'activo'"
            $modelo->where('estado', 'activo');
        } elseif ($filtro == 'inactivos') {
            // Si el filtro es inactivos, le decimos: "Solo los que digan 'inactivo'"
            $modelo->where('estado', 'inactivo');
        }
        // Si no hay filtro (o es 'todos'), el modelo traerá todo por defecto.

        // AHORA SÍ, ejecutamos la búsqueda final
        $productos = $modelo->findAll();
        
        $data = [
            'titulo'       => 'Listado de Productos', 
            'productos'    => $productos,
            'filtroActual' => $filtro // Para que la vista sepa qué botón pintar
        ];
        
        return view('productos', $data);
    }

    // 2. DETALLE DEL PRODUCTO
    public function detalle($sku)
    {
        // find($sku) busca automáticamente donde la primaryKey sea igual al $sku
        $producto = $this->productoModel->find($sku);
        
        if (!$producto) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Producto no encontrado');
        }
        
        $data = [
            'producto' => $producto,
            'sku'      => $sku
        ];
        
        // Retornamos el sándwich de vistas
        return view('layout/header')
             . view('detalle', $data) // Tu vista se llama detalle.php (singular)
             . view('layout/footer');
    }
    
    // 3. BUSCADOR (Ya lo tenías, lo dejamos igual)
    public function buscar($nombre)
    {
        $productos = $this->productoModel
            ->like('nombre', $nombre)
            ->findAll();
        
        $data = [
            'titulo'    => 'Resultados de búsqueda: ' . $nombre,
            'productos' => $productos
        ];
        
        return view('productos', $data);
    }

    // 4. NUEVA FUNCIÓN: CAMBIAR ESTADO
    // Esta función recibe el SKU y la palabra "activo" o "inactivo" desde la ruta
    public function cambiarEstado($sku, $nuevoEstado)
    {
        // Usamos el método update() del modelo.
        // Es muy seguro: busca el registro con ese ID ($sku) y cambia solo el campo que le digamos.
        $this->productoModel->update($sku, [
            'estado' => $nuevoEstado
        ]);
        
        // Redirigimos de vuelta a la ficha del producto para ver el cambio
        return redirect()->to('/productos/detalle/' . $sku);
    }
    public function filtrar($estado)
    {
        // 1. Instanciamos el modelo
        $modelo = new ProductosModel();

        // 2. Buscamos los productos donde la columna 'estado' coincida con lo que recibimos
        // Usamos 'findAll()' para traer todos los que coincidan
        $datos['productos'] = $modelo->where('estado', $estado)->findAll();

        // 3. Cargamos la MISMA vista de productos, pero ahora con la lista filtrada
        return view('productos', $datos);
    }
}