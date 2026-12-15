<?php

declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\AuxCountriesModel;
use Com\Daw2\Models\ProveedoresModel;
use Com\Daw2\Libraries\Mensaje;

class ProveedoresController extends BaseController
{
    public function getByFilters(): void
    {
        $auxCountryModel = new AuxCountriesModel();
        $paises = $auxCountryModel->getAll();
        $proveedoresModel = new ProveedoresModel();
        $proveedores = $proveedoresModel->getBy($_GET);
        $copiaGET = $_GET;
        unset($copiaGET['page']);
        $urlPage = http_build_query($copiaGET);
        unset($copiaGET['order']);
        $sec = strtok($_SERVER['REQUEST_URI'], '?');
        $urlOrder = http_build_query($copiaGET);
        $data = array(
            'titulo' => 'Proveedores',
            'breadcrumb' => ['Inicio', 'Proveedores'],
            'proveedores' => $proveedores,
            'paises' => $paises,
            'input' => filter_input_array(INPUT_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS),
            'urlOrder' => $sec . '?' . $urlOrder,
            'urlPage' => $sec . '?' . $urlPage,
            'intOrder' => $proveedoresModel->getOrderInt($_GET),
            'currentPage' => $proveedoresModel->getCurrentPage($_GET),
            'maxPage' => $proveedoresModel->countPagesBy($_GET)
        );
        $this->view->showViews(array('templates/header.view.php', 'proveedores.view.php', 'templates/footer.view.php'), $data);
    }

    public function newProveedor(array $input = [], array $errors = []): void
    {
        $data = [];
        $data['input'] = $input;
        $data['errores'] = $errors;
        $data['titulo'] = 'Nuevo proveedor';
        $data['countries'] = (new AuxCountryModel())->getAll();
        $this->view->showViews(array('templates/header.view.php', 'proveedor.edit.view.php', 'templates/footer.view.php'), $data);
    }

    public function editProveedor(string $cif, array $input = [], array $errors = []): void
    {
        $data = [];
        $data['titulo'] = 'Proveedor ' . $cif;
        $data['countries'] = (new AuxCountryModel())->getAll();
        $modelo = new \Com\Daw2\Models\ProveedoresModel();
        if ($input === []) {
            $input = $modelo->find($cif);
            if ($input === false) {
                $this->addFlashMessage(new Mensaje('No se encontró el proveedor ' . $cif, Mensaje::ERROR));
                header('location: /proveedores');
                die;
            }
        }
        $data['input'] = filter_var_array($input, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $data['errores'] = $errors;
        $this->view->showViews(array('templates/header.view.php', 'proveedor.edit.view.php', 'templates/footer.view.php'), $data);
    }

    public function delete(string $cif): void
    {
        try {
            $modelo = new ProveedoresModel();
            $result = $modelo->delete($cif);
            if ($result) {
                $this->addFlashMessage(new Mensaje('El proveedor se ha eliminado correctamente.', Mensaje::SUCCESS));
            } else {
                $this->addFlashMessage(new Mensaje("El proveedor $cif no se ha eliminado.", Mensaje::ERROR));
            }
            header('Location: /proveedores');
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                $this->addFlashMessage(new Mensaje('El proveedor seleccionado tiene productos en el sistema y no se puede borrar', Mensaje::WARNING));
            } else {
                throw $e;
            }
            header('Location: /proveedores');
        }
    }

    public function doNewProveedor(): void
    {
        $data = [];
        $errores = $this->checkForm($_POST);
        if (count($errores) === 0) {
            $modelo = new \Com\Daw2\Models\ProveedoresModel();
            $result = $modelo->add($_POST);

            if ($result == 1) {
                $this->addFlashMessage(new Mensaje('El proveedor se ha añadido correctamente.', Mensaje::SUCCESS));
            } else {
                $this->addFlashMessage(new Mensaje('Error indeterminado al guardar.', Mensaje::ERROR));
            }
            header('Location: /proveedores');
        } else {
            $input = filter_var_array($_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $this->newProveedor($input, $errores);
        }
    }

    public function doEditProveedor(string $cif): void
    {
        $errores = $this->checkForm($_POST, $cif);
        if (count($errores) === 0) {
            $modelo = new \Com\Daw2\Models\ProveedoresModel();
            $result = $modelo->edit($cif, $_POST);
            if ($result) {
                $this->addFlashMessage(new Mensaje('El proveedor se ha editado correctamente.', Mensaje::SUCCESS));
            } else {
                $this->addFlashMessage(new Mensaje('El proveedor se ha editado correctamente.', Mensaje::SUCCESS));
            }
            header('Location: /proveedores');
        } else {
            $input = filter_var_array($_POST, FILTER_SANITIZE_SPECIAL_CHARS);
            $this->editProveedor($cif, $input, $errores);
        }
    }

    /**
     * Comprueba que el formulario es válido
     * @param array $data Valores recibidos por post
     * @return array Array de errores
     */
    public function checkForm(array $data, string $cif = ''): array
    {
        $errores = [];
        if (empty($data['cif'])) {
            $errores['cif'] = "Campo obligatorio";
        } elseif (!preg_match("/[a-zA-Z][0-9]{7}[a-zA-Z]/", $data['cif'])) {
            $errores['cif'] = "El cif debe seguir el siguiente formato: A0000000A";
        } elseif ($cif !== '' && $cif !== $data['cif']) {
            $modelo = new \Com\Daw2\Models\ProveedoresModel();
            $row = $modelo->find($cif);
            if ($row !== false) {
                $errores['cif'] = 'El cif se encuentra en uso por otro proveedor';
            }
        }

        if (empty($data['codigo'])) {
            $errores['codigo'] = "Campo obligatorio";
        } elseif (mb_strlen($data['codigo']) > 10 || mb_strlen($data['codigo']) < 3) {
            $errores['codigo'] = 'La longitud debe estar comprendida entre 3 y 10';
        } else {
            $model = new \Com\Daw2\Models\ProveedoresModel();
            $byCodigo = $model->findByCodigo($data['codigo']);
            if ($byCodigo !== false && $byCodigo['cif'] !== $cif) {
                $errores['codigo'] = 'El código se encuentra en uso por otro proveedor';
            }
        }

        if (empty($data['nombre'])) {
            $errores['nombre'] = "Campo obligatorio";
        } elseif (mb_strlen($data['nombre']) > 255 || mb_strlen($data['nombre']) < 3) {
            $errores['nombre'] = 'La longitud debe estar comprendida entre 3 y 255';
        }

        if (!empty($data['website']) && !filter_var($data['website'], FILTER_VALIDATE_URL)) {
            $errores['website'] = 'Debe insertar una URL valida';
        }

        if (empty($data['email'])) {
            $errores['email'] = "Campo obligatorio";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'Inserte un email válido';
        }

        if (empty($data['id_country'])) {
            $errores['id_country'] = "Campo obligatorio";
        } else {
            $countryModel = new AuxCountryModel();
            if ($countryModel->find((int)$data['id_country']) === false) {
                $errores['id_country'] = "Campo obligatorio";
            }
        }

        if (empty($data['direccion'])) {
            $errores['direccion'] = "Campo obligatorio";
        }

        if (!empty($data['telefono']) && !preg_match("/[0-9+]{9,12}/", $data['telefono'])) {
            $errores['telefono'] = "El telefono debe tener un formato válido";
        }
        return $errores;
    }
}
