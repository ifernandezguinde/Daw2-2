<?php
declare(strict_types=1);
namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProveedoresModel extends BaseDbModel
{
    public function getProveedores()
    {
        $sql = 'SELECT * FROM proveedor LEFT JOIN producto ON proveedor.proveedor = producto.proveedor LEFT JOIN aux_countries ON proveedor.id_country = aux_countries.id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $stmt->fetchAll();
        return $stmt;
    }

    public function getNumProd(int $codProov)
    {
        $sql = 'SELECT COUNT(*) FROM producto WHERE producto.codigo = $codProov GROUP BY proveedor ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $stmt->fetchAll();
        return $stmt;
    }
}