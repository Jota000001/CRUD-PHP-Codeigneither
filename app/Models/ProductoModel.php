<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    protected $allowedFields = ['id_producto', 'nombre', 'marca', 'categoria', 'stock'];
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    
    // Obtener todos los productos
    public function getAllProductos()
    {
        return $this->orderBy('id_producto', 'DESC')->findAll();
    }
    
    // Sumar stock
    public function sumarStock($id, $cantidad)
    {
        return $this->set('stock', "stock + $cantidad", false)
                    ->where('id_producto', $id)
                    ->update();
    }
    
    // Restar stock
    public function restarStock($id, $cantidad)
    {
        return $this->set('stock', "stock - $cantidad", false)
                    ->where('id_producto', $id)
                    ->where('stock >=', $cantidad)
                    ->update();
    }
    
    // Obtener estadísticas
    public function getEstadisticas()
    {
        $totalProductos = $this->countAll();
        $totalStock = $this->selectSum('stock')->get()->getRow()->stock ?? 0;
        $productosBajos = $this->where('stock <', 5)->countAllResults();
        
        return [
            'total_productos' => $totalProductos,
            'total_stock' => $totalStock,
            'productos_bajos' => $productosBajos
        ];
    }
}