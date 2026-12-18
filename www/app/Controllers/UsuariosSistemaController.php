<?php
declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Libraries\Mensaje;
use Com\Daw2\Models\AuxRolModel;
use Com\Daw2\Models\UsuariosSistemaModel;
use \InvalidArgumentException;

class UsuariosSistemaController extends BaseController
{
    private const array IDIOMAS = ['en', 'es', 'gl'];
    private const int ROL_ADMIN = 1;
    private const int ROL_ENCARGADO = 2;
    private const int ROL_STAFF = 3;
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
            $model = new UsuariosSistemaModel();
            $usuario = $model->getByEmail($email);
            if($usuario !== false && password_verify($password, $usuario['pass'])) {
                session_regenerate_id(true);
                $model->refreshLastDate((int)$usuario['id_usuario']);
                $_SESSION['permisos'] = $this->getPermisos((int)$usuario['id_rol']);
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

    private function getPermisos(int $idRol): array {
        $permisos = [
            'trabajadores' => '',
            'usuarios-sistema' => '',
            'proveedores' => '',
            'operadores' => '',
            'iterativas' => ''
        ];
        return match ($idRol) {
            self::ROL_ADMIN => array_merge($permisos, [
                'trabajadores' => 'rwd',
                'usuarios-sistema' => 'rwd',
                'proveedores' => 'rwd',
                'operadores' => 'r',
                'iterativas' => 'r'
            ]),
            self::ROL_ENCARGADO => array_merge($permisos, [
                'trabajadores' => 'r',
                'proveedores' => 'r',
                'operadores' => 'r',
                'iterativas' => 'r',
            ]),
            self::ROL_STAFF => array_merge($permisos, [
                'operadores' => 'r',
                'iterativas' => 'r'
            ]),
            default => $permisos
        };
    }


    public function new(array $input = [], array $errors = []): void
    {
        $data =
            [
                'titulo' => 'Alta Usuario',
                'breadcrumb' => ['Inicio', 'Usuarios Sistema', 'Alta usuario'],
                'input' => $input,
                'errors' => $errors,
            ];
        $rolModel = new AuxRolModel();
        $data['roles'] = $rolModel->getAll();
        $data['idiomas'] = self::IDIOMAS;
        $this->view->showViews(array('templates/header.view.php', 'usuarios-sistema.edit.php', 'templates/footer.view.php'), $data);
    }

    public function doNew(): void
    {
        $errors = $this->checkUsuarioForm($_POST);
        if ($errors === []) {
            $model = new UsuariosSistemaModel();
            if ($model->insert($_POST)) {
                $mensaje = new Mensaje('Usuario creado correctamente', Mensaje::SUCCESS);
                $this->addFlashMessage($mensaje);
            } else {
                $mensaje = new Mensaje('Error indeterminado al guardar', Mensaje::ERROR, 'No se pudo guardar');
                $this->addFlashMessage($mensaje);
            }
            header('Location: /usuarios-sistema');
        } else {
            $this->new(filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS), $errors);
        }

    }

    public function edit(int $idUsuario, array $input = [], array $errors = []): void
    {
        $model = new UsuariosSistemaModel();
        $usuario = $model->find($idUsuario);
        if ($usuario === false) {
            header('Location: /usuarios-sistema');
        } else {
            $row = ($input === []) ? $usuario : $input;
            $data =
                [
                    'titulo' => 'Editar Usuario',
                    'breadcrumb' => ['Inicio', 'Usuarios Sistema', 'Editar usuario'],
                    'input' => $row,
                    'errors' => $errors,
                ];
            $rolModel = new AuxRolModel();
            $data['roles'] = $rolModel->getAll();
            $data['idiomas'] = self::IDIOMAS;
            $this->view->showViews(array('templates/header.view.php', 'usuarios-sistema.edit.php', 'templates/footer.view.php'), $data);
        }
    }

    public function doEdit(int $idUsuario): void
    {
        $errors = $this->checkUsuarioForm($_POST, $idUsuario);
        if ($errors === []) {
            $model = new UsuariosSistemaModel();
            $ok = (empty($POST['password'])) ? $model->edit($idUsuario, $_POST) : $model->edit($idUsuario, $_POST) && $model->changePass($idUsuario, $_POST['password']);
            if ($ok) {
                if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
                    try {
                        $this->uploadProfileImg($idUsuario, $_FILES['imagen']);
                    }
                    catch(InvalidArgumentException $exception) {
                        $mensaje = new Mensaje($exception->getMessage(), Mensaje::WARNING);
                        $this->addFlashMessage($mensaje);
                    }
                }
                $mensajeOk = new Mensaje('Usuario editado correctamente', Mensaje::SUCCESS);
                $this->addFlashMessage($mensajeOk);
                header('Location: /usuarios-sistema');
            } else {
                $mensaje = new Mensaje('Error indeterminado al guardar', Mensaje::ERROR);
                $this->addFlashMessage($mensaje);
            }
        } else {
            $this->edit($idUsuario, filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS), $errors);
        }
    }

    public function baja(int $idUsuario): void
    {
        $model = new UsuariosSistemaModel();
        if ($model->baja($idUsuario)) {
            $mensaje = new Mensaje('Usuario eliminado correctamente', Mensaje::SUCCESS);
        } else {
            $mensaje = new Mensaje('El usuario no ha sido borrado', Mensaje::ERROR);
        }
        $this->addFlashMessage($mensaje);
        header('Location: /usuarios-sistema');
    }

    public function checkUsuarioForm(array $data, int $idUsuario = -1): array
    {
        $errors = [];
        $model = new UsuariosSistemaModel();
        if (empty($data['nombre'])) {
            $errors['nombre'] = 'Campo obligatorio';
        } else if (!preg_match('/^[\p{L}\p{N}_]{5,20}$/u', $data['nombre'])) {
            $errors['nombre'] = 'Sólo se permiten letras, números y _. Longitud entre 5 y 20';
        } else {
            $row = $model->getByNombre($data['nombre']);
            if ($row !== false && $row['id_usuario'] != $idUsuario) {
                $errors['nombre'] = 'El nombre ya está en uso';
            }
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Campo obligatorio';
        } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Inserte un email válido';
        } else {
            $row = $model->getByEmail($data['email']);
            if ($row !== false && $row['id_usuario'] != $idUsuario) {
                $errors['email'] = 'El email ya está en uso';
            }
        }

        if (empty($data['id_rol'])) {
            $errors['id_rol'] = 'Campo obligatorio';
        } elseif (filter_var($data['id_rol'], FILTER_VALIDATE_INT) === false) {
            $errors['id_rol'] = 'Valor incorrecto';
        } else {
            $rolModel = new AuxRolModel();
            if ($rolModel->find((int)$data['id_rol']) === false) {
                $errors['id_rol'] = 'valor incorrecto (2)';
            }
        }

        if (empty($data['idioma'])) {
            $errors['idioma'] = 'Campo obligatorio';
        } elseif(in_array($data['idioma'], self::IDIOMAS) === false) {
            $errors['idioma'] = 'Valor incorrecto';
        }

        if ($idUsuario === -1 || $idUsuario > 0 && !empty($data['password'])) {
            if (empty($data['password'])) {
                $errors['password'] = 'Campo obligatorio';
            } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/u', $data['password'])) {
                $errors['password'] = 'La contraseña debe contener al menos una mayúscula, una minúscula y un número. Longitud >= 8';
            } elseif ($data['password'] != $data['password2']) {
                $errors['password'] = 'Las contraseñas no coinciden';
            }
        }

        return $errors;
    }

    private function uploadProfileImg(int $id, array $img): bool {
        if ($img['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Error uploading file');
        }

        $maxSize = 5 * 1024 * 1024;
        if ($img['size'] > $maxSize) {
            throw new InvalidArgumentException('El archivo supera los 5 MB permitidos.');
        }

        // Comprobar el tipo MIME real del archivo en el servidor
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($img['tmp_name']);

        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
        ];

        if (!array_key_exists($mime, $permitidos)) {
            throw new InvalidArgumentException('Solo se permiten imágenes en formato JPG o PNG.');
        }

        $carpetaDestino = $_SERVER['DOCUMENT_ROOT'] . '/assets/img/profile/';

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0755, true);
        }

        $fileName = $carpetaDestino . $id . '.' . $permitidos[$mime];

        return move_uploaded_file($img['tmp_name'], $fileName);
    }

}