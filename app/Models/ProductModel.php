<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'product';      // Nombre de la tabla
    protected $primaryKey = 'id';            // Campo clave primaria

    protected $allowedFields = ['product_id', 'product_name', 'quantity', 'price', 'category']; // Campos que se pueden insertar/actualizar

    // Opcional: si tienes timestamps (created_at, updated_at)
    protected $useTimestamps = false;
}
