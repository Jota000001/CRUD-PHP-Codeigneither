<?php

namespace App\Controllers;

use App\Models\ProductoModel;

class Productos extends BaseController
{
    protected $productoModel;
    protected $session;
    
    public function __construct()
    {
        $this->productoModel = new ProductoModel();
        $this->session = \Config\Services::session();
    }
    
    // Mostrar todos los productos (READ)
    public function index()
    {
        $data = [
            'productos' => $this->productoModel->getAllProductos(),
            'estadisticas' => $this->productoModel->getEstadisticas(),
            'mensaje' => $this->session->getFlashdata('mensaje'),
            'tipo_mensaje' => $this->session->getFlashdata('tipo_mensaje')
        ];
        
        return view('productos/index', $data);
    }
    
    // Guardar o actualizar producto (CREATE/UPDATE)
    public function guardar()
    {
        $id = $this->request->getPost('id');
        $nombre = $this->request->getPost('nombre');
        $marca = $this->request->getPost('marca');
        $categoria = $this->request->getPost('categoria');
        $stock = (int)$this->request->getPost('stock');
        
        // Verificar si el producto existe
        $existe = $this->productoModel->find($id);
        
        if ($existe) {
            $this->productoModel->sumarStock($id, $stock);
            $this->session->setFlashdata('mensaje', "✓ Stock actualizado: +$stock unidades");
        } else {
            $this->productoModel->insert([
                'id_producto' => $id,
                'nombre' => $nombre,
                'marca' => $marca,
                'categoria' => $categoria,
                'stock' => $stock
            ]);
            $this->session->setFlashdata('mensaje', "✓ Producto '$nombre' creado exitosamente");
        }
        
        $this->session->setFlashdata('tipo_mensaje', 'success');
        return redirect()->to('/');
    }
    
    // Reponer stock
    public function reponer($id, $cantidad = 10)
    {
        $this->productoModel->sumarStock($id, $cantidad);
        $this->session->setFlashdata('mensaje', "✓ Se agregaron $cantidad unidades");
        $this->session->setFlashdata('tipo_mensaje', 'success');
        return redirect()->to('/');
    }
    
    // Vender producto
    public function vender($id, $cantidad = 1)
    {
        $producto = $this->productoModel->find($id);
        
        if ($producto && $producto['stock'] >= $cantidad) {
            $this->productoModel->restarStock($id, $cantidad);
            $this->session->setFlashdata('mensaje', "✓ Venta realizada: $cantidad unidad(es) de {$producto['nombre']}");
            $this->session->setFlashdata('tipo_mensaje', 'success');
        } else {
            $stockActual = $producto['stock'] ?? 0;
            $this->session->setFlashdata('mensaje', "✗ Stock insuficiente. Solo hay $stockActual unidades");
            $this->session->setFlashdata('tipo_mensaje', 'error');
        }
        
        return redirect()->to('/');
    }
    
    // Eliminar producto
    public function eliminar($id)
    {
        $this->productoModel->delete($id);
        $this->session->setFlashdata('mensaje', "✓ Producto eliminado correctamente");
        $this->session->setFlashdata('tipo_mensaje', 'success');
        return redirect()->to('/');
    }
}