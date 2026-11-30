<?php
declare(strict_types=1);
namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class XogadoresModel extends BaseDbModel
{
    public const B = 'Base';
    public const E = 'Escolta';
    public const A = 'Alero';
    public const F = 'Ala-pívot';
    public const P = 'Pívot';

    public function getXogadores(): array
    {
        $sql = 'SELECT * FROM xogador LEFT JOIN equipo e ON e.codigo = xogador.codigo_equipo';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByName(string $name): true
    {
        $sql = 'SELECT * FROM xogador WHERE nome = :name';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $name);
        $stmt->execute();
        return $stmt->fetch();
    }




}