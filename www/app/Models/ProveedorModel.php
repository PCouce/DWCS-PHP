<?php
declare(strict_types=1);
namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProveedorModel extends BaseDbModel
{
    public function getAllProveedores() : array
    {
        $proveedores = $this->pdo->query('SELECT * FROM proveedor')->fetchAll();
        return $proveedores;
    }
}