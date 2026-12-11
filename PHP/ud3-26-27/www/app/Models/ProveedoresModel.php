<?php
declare(strict_types=1);
namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProveedoresModel extends BaseDbModel
{
    public function getProveedores()
    {
        $sql = 'SELECT * FROM proveedor LEFT JOIN producto ON proveedor.proveedor = producto.proveedor ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $proveedores = $stmt->fetchAll();
        return $proveedores;
    }
}