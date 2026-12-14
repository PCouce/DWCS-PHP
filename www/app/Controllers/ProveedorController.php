<?php
declare(strict_types=1);
namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\ProveedorModel;

class ProveedorController extends BaseController
{
    public function index(): void
    {
        $data = array(
            'titulo' => 'Todos los proveedores',
            'breadcrumb' => ['Inicio', 'Consultas simples'],
        );
        $model = new ProveedorModel();
        $data['proveedores'] = $model->getAllProveedores();
        $this->view->showViews(array('templates/header.view.php', 'proveedores.view.php', 'templates/footer.view.php'), $data);
    }

    public function new(): void{}
    public function doNew(): void{}
    public function edit(): void{
        $data = array(
            'titulo' => 'Todos los proveedores',
            'breadcrumb' => ['Inicio', 'Consultas simples'],
        );
        $model = new ProveedorModel();
        $data['proveedores'] = $model->getAllProveedores();
        $this->view->showViews(array('templates/header.view.php', 'proveedores.view.php', 'templates/footer.view.php'), $data);
    }
    public function doEdit(): void{}
}