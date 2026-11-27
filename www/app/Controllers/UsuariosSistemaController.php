<?php
declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\AuxRolModel;
use Com\Daw2\Models\AuxRolUsuarioModel;
use Com\Daw2\Models\UsuariosSistemaModel;

class UsuariosSistemaController extends BaseController
{
    private const array IDIOMAS = ['en', 'es', 'gl'];
    public function index(): void
    {
        $data =
            [
                'titulo' => 'Usuarios Sistema',
                'breadcrumb' => ['Inicio', 'Usuarios Sistema'],
                'js' => ['assets/js/pages/usuarios-sistema.js']
            ];
        $model = new UsuariosSistemaModel();
        $data['usuarios'] = $model->getFilterBy($_GET);
        $data['maxPage'] = $model->getMaxPage($_GET);
        $data['currentPage'] = $model->getCurrentPage($_GET);

        $data['currentOrder'] = $model->getIntOrder($_GET);
        $data['sentido'] = $model->getCurrentSentido($_GET);

        $data['cabeceras'] = ['Nombre', 'Rol', 'Email', 'Últ. acceso', 'Idioma'];
        $data['idiomas'] = self::IDIOMAS;
        $rolesModel = new AuxRolModel();
        $data['roles'] = $rolesModel->getAll();
        $getOrder = $_GET;
        unset($getOrder['order']);
        unset($getOrder['sentido']);
        unset($getOrder['page']);
        $getPage = $_GET;
        unset($getPage['page']);
        $data['queryPage'] = http_build_query($getPage);
        $data['queryParams'] = http_build_query($getOrder);
        $data['input'] = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $data['js'] = ['assets/js/pages/usuarios-sistema.js'];
        $this->view->showViews(array('templates/header.view.php', 'usuarios-sistema.view.php', 'templates/footer.view.php'), $data);
    }

    public function login(bool $error = false): void
    {
        $this->view->show('login.view.php', ['error' => $error]);
    }

    public function doLogin(): void
    {
        $error = false;
        if(!empty($_POST['email']) && !empty($_POST['pass'])){
            $email = $_POST['email'];
            $password = $_POST['pass'];
            $usuario = (new UsuariosSistemaModel())->getByEmail($email);
            if($usuario !== false && password_verify($password, $usuario['pass'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = $usuario;
            } else {
                $error = true;
            }
        } else {
            $error = true;
        }
        if(!$error) {
            header('Location: /');
        } else {
            $this->login(true);
        }
    }

    public function new(array $input = [], array $errores = []): void
    {
        $this->renderForm($input, $errores, 'Alta usuario');
    }

    public function doNew(): void
    {
        $errores = $this->checkUsuarioForm($_POST);
        if ($errores !== []) {
            $this->new(
                filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                $errores
            );
        } else {
            $usuariosModel = new UsuariosSistemaModel();
            $res = $usuariosModel->insert($_POST);
            if ($res !== true) {
                echo 'Error';
            } else {
                if (!isset($_POST['insertar_otro'])) {
                    header('Location: /usuarios-sistema');
                } else {
                    header('Location: /usuarios-sistema/new');
                }
            }
        }
    }

    public function edit(string $username): void
    {
        $model = new TrabajadorModel();
        $row = $model->find($username);
        if ($row !== false) {
            $this->renderForm(input: $row, titulo: 'Editar trabajador', edicion: true);
        } else {
            header('Location: /usuarios-sistema');
        }
    }

    public function doEdit(string $username)
    {
        $errores = $this->checkTrabajadorForm($_POST, true);
        if ($errores !== []) {
            $this->renderForm(
                filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                $errores,
                'Editar trabajador'
            );
        } else {
            $usuariosModel = new TrabajadorModel();
            $res = $usuariosModel->edit($username, $_POST);
            if ($res !== true) {
                echo 'Error';
            } else {
                if (!isset($_POST['insertar_otro'])) {
                    header('Location: /usuarios-sistema');
                } else {
                    header('Location: /usuarios-sistema/new');
                }
            }
        }
    }

    private function renderForm(array $input = [], array $errores = [], string $titulo = '', bool $edicion = false): void {
        $data = array(
            'titulo' => $titulo,
            'breadcrumb' => ['Inicio', 'Usuarios Sistema', 'Alta'],
            'input' => $input,
            'errors' => $errores,
            'edicion' => $edicion,
        );
        $auxTrabajadorRolModel = new AuxRolUsuarioModel();
        $data['roles'] = $auxTrabajadorRolModel->getAll();
        $this->view->showViews(array('templates/header.view.php', 'usuarios-sistema.edit.php', 'templates/footer.view.php'), $data);
    }

    private function checkUsuarioForm(array $datos, bool $edicion = false): array
    {
        $errores = [];
        if (!$edicion) {
            if (empty($datos['username'])) {
                $errores['username'] = 'Campo obligatorio';
            } elseif (!preg_match('/^[\p{L}0-9_]{4,50}$/', $datos['username'])) {
                $errores['username'] = 'Username solo acepta caracteres alfanuméricos y _. Longitud mínima: 4, máxima: 50';
            } else {
                $usuarioModel = new UsuarioModel();
                $usuario = $usuarioModel->find($datos['username']);
                if ($usuario !== false) {
                    $errores['username'] = 'El nombre de usuario ya está en uso';
                }
            }
        }

        if (empty($datos['salarioBruto'])) {
            $errores['salarioBruto'] = 'Campo obligatorio';
        } elseif (!is_numeric($datos['salarioBruto'])) {
            $errores['salarioBruto'] = 'Inserte un número';
        } elseif ($datos['salarioBruto'] < 500) {
            $errores['salarioBruto'] = 'El debe ser mayor que 500';
        }

        if (empty($datos['retencionIRPF'])) {
            $errores['retencionIRPF'] = 'Campo obligatorio';
        } elseif (!is_numeric($datos['retencionIRPF'])) {
            $errores['retencionIRPF'] = 'Inserte un número';
        } elseif ($datos['retencionIRPF'] < 0 || $datos['retencionIRPF'] > 100) {
            $errores['retencionIRPF'] = 'La retención debe tener un valor comprendido entre 0 y 100';
        }

        if (empty($datos['id_rol'])) {
            $errores['id_rol'] = 'Campo obligatorio';
        } elseif (filter_var($datos['id_rol'], FILTER_VALIDATE_INT) === false) {
            $errores['id_rol'] = 'Rol no válido';
        } else {
            $rolModel = new AuxRolusuarioModel();
            $rol = $rolModel->find((int)$datos['id_rol']);
            if ($rol === false) {
                $errores['id_rol'] = 'Rol no válido';
            }
        }

        if (empty($datos['id_country'])) {
            $errores['id_country'] = 'Campo obligatorio';
        } elseif (filter_var($datos['id_country'], FILTER_VALIDATE_INT) === false) {
            $errores['id_country'] = 'País no válido';
        } else {
            $countryModel = new AuxCountriesModel();
            $country = $countryModel->find((int)$datos['id_country']);
            if ($country === false) {
                $errores['id_country'] = 'País no válido';
            }
        }
        return $errores;
    }

    public function delete(string $username): void
    {
        $model = new usuarioModel();

        if ($model->delete($username)) {
            header('location: /usuarios');
        } else {
            echo 'Usuario no eliminado';
        }
    }

}