<?php
declare(strict_types = 1);
namespace Com\Daw2\Controllers;

class InicioController extends \Com\Daw2\Core\BaseController {

    public function index() {
        $data = array(
            'titulo' => 'Página de inicio - Evaluación T1',
            'breadcrumb' => ['Inicio'],
            'seccion' => '/inicio'
        );
        $this->view->showViews(array('templates/header.view.php', 'inicio.view.php', 'templates/footer.view.php'), $data);
    }
    
    public function demo() {
        $data = array(
            'titulo' => 'Demo html xogadores',
            'breadcrumb' => ['Inicio', 'Demo xogadores'],
            'seccion' => '/demo-proveedores'
        );        
        $this->view->showViews(array('templates/header.view.php', 'xogadores.sample.php', 'templates/footer.view.php'), $data);
    }

}
