<?php
declare(strict_types=1);
namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\ProveedoresModel;

class ProveedoresController extends BaseController
{
    public function index()
    {
        $data = [
         'titulo' => 'Proveedores',
         'breadcrumb' => ['Inicio', 'Proveedores'],
        ];

        $model = new ProveedoresModel();
        $model->getProveedores();

        $this->view->showViews(array('templates/header.view.php', 'proveedores.view.php', 'templates/footer.view.php'), $data);
    }
}