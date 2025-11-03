<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table      = 'category';      // Nombre de la tabla
    protected $primaryKey = 'category_id';            // Campo clave primaria

    protected $allowedFields = ['category_id', 'category_name', 'category_description']; // Campos que se pueden insertar/actualizar

    // Opcional: si tienes timestamps (created_at, updated_at)
    protected $useTimestamps = false;
}
