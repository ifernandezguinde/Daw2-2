<?php
declare(strict_types=1);
namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\XogadoresModel;

class XogadoresController extends BaseController
{

    public function getXogadores(): void
    {
        $data = array(
            'titulo' => 'Listado xogadores',
            'breadcrumb' => ['Inicio', 'xogadores'],
        );

        $model = new XogadoresModel();
        $data['xogadores'] = $model->getXogadores();


        $this->view->showViews(array('templates/header.view.php', 'xogadores.view.php', 'templates/footer.view.php'), $data);
    }



}