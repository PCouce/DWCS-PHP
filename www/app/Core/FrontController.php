<?php

namespace Com\Daw2\Core;

use Steampixel\Route;

class FrontController
{
    public static function main()
    {
        session_start();
        if (!empty($_SESSION['usuario'])) {
            Route::add(
                '/',
                function () {
                    $controlador = new \Com\Daw2\Controllers\InicioController();
                    $controlador->index();
                },
                'get'
            );
            Route::add(
                '/preferencias',
                function () {
                    $controlador = new \Com\Daw2\Controllers\PreferenciasController();
                    $controlador->showPreferencias();
                },
                'get'
            );
            Route::add(
                '/preferencias',
                function () {
                    $controlador = new \Com\Daw2\Controllers\PreferenciasController();
                    $controlador->savePreferencias();
                },
                'post'
            );
            Route::add(
                '/logout',
                function () {
                    session_destroy();
                    header('Location: /login');
                },
                'get'
            );
            if (str_contains($_SESSION['permisos']['operadores'], 'r')) {
                Route::add(
                    '/ejercicio1-strings',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio1Strings();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicio1-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio1operadores();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicio2-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio2operadores();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicio3-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio3operadores();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicio4-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio4operadores();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicio5-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio5operadores();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicio6-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio6operadores();
                    },
                    'get'
                );
                Route::add(
                    '/ejercicio7-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio7operadores();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicio8-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio8operadores();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicio9-operadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosController();
                        $controlador->ejercicio9operadores();
                    },
                    'get'
                );

                Route::add(
                    '/ejercicio5-decision',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\EjerciciosDecisionController();
                        $controlador->ejercicio5Decision();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['iterativas'], 'r')) {
                Route::add(
                    '/iterativas1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicio1();
                    },
                    'get'
                );

                Route::add(
                    '/iterativas1',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicio1();
                    },
                    'post'
                );
                Route::add(
                    '/iterativas2',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicio2();
                    },
                    'get'
                );

                Route::add(
                    '/iterativas2',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicio2();
                    },
                    'post'
                );
                Route::add(
                    '/iterativas8',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicio8();
                    },
                    'get'
                );

                Route::add(
                    '/iterativas8',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicio8();
                    },
                    'post'
                );
                Route::add(
                    '/iterativas9',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->ejercicio9();
                    },
                    'get'
                );

                Route::add(
                    '/iterativas9',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\IterativasController();
                        $controlador->doEjercicio9();
                    },
                    'post'
                );
            }
            Route::add(
                '/demo-proveedores',
                function () {
                    $controlador = new \Com\Daw2\Controllers\InicioController();
                    $controlador->demo();
                },
                'get'
            );
            Route::add(
                '/proveedores',
                function () {
                    $controlador = new \Com\Daw2\Controllers\ProveedoresController();
                    $controlador->getByFilters();
                },
                'get'
            );
            Route::add(
                '/todos-trabajadores',
                function () {
                    $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                    $controlador->getAllTrabajadores();
                },
                'get'
            );
            if (str_contains($_SESSION['permisos']['trabajadores'], 'r')) {
                Route::add(
                    '/todos-trabajadores-ordenados',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->getAllTrabajadoresOrdenadosSalario();
                    },
                    'get'
                );
                Route::add(
                    '/trabajadores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->getTrabajadores();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['trabajadores'], 'w')) {
                Route::add(
                    '/trabajadores/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->new();
                    },
                    'get'
                );
                Route::add(
                    '/trabajadores/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->doNew();
                    },
                    'post'
                );
                Route::add(
                    '/trabajadores/edit/([\p{L}0-9_]{4,50})',
                    function (string $username) {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->edit($username);
                    },
                    'get'
                );
                Route::add(
                    '/trabajadores/edit/([\p{L}0-9_]{4,50})',
                    function (string $username) {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->doEdit($username);
                    },
                    'post'
                );
            }
            if (str_contains($_SESSION['permisos']['trabajadores'], 'd')) {
                Route::add(
                    '/trabajadores/delete/([\p{L}0-9_]{4,50})',
                    function (string $username) {
                        $controlador = new \Com\Daw2\Controllers\TrabajadorController();
                        $controlador->delete($username);
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'r')) {

                Route::add(
                    '/usuarios-sistema',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                        $controlador->index();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'w')) {
                Route::add(
                    '/usuarios-sistema/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                        $controlador->new();
                    },
                    'get'
                );
                Route::add(
                    '/usuarios-sistema/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                        $controlador->doNew();
                    },
                    'post'
                );
                Route::add(
                    '/usuarios-sistema/edit/([0-9]+)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                        $controlador->edit((int)$id);
                    },
                    'get'
                );
                Route::add(
                    '/usuarios-sistema/edit/([0-9]+)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                        $controlador->doEdit((int)$id);
                    },
                    'post'
                );
            }
            if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'd')) {

                Route::add(
                    '/usuarios-sistema/baja/([0-9]+)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                        $controlador->baja((int)$id);
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['proveedores'], 'r')) {
                Route::add(
                    '/proveedores',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->index();
                    },
                    'get'
                );
            }
            if (str_contains($_SESSION['permisos']['proveedores'], 'w')) {
                Route::add(
                    '/proveedores/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->new();
                    },
                    'get'
                );
                Route::add(
                    '/proveedores/new',
                    function () {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->doNew();
                    },
                    'post'
                );
                Route::add(
                    '/proveedores/edit/(^[A-Z][0-9]{7}[A-Z]$)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->edit((int)$id);
                    },
                    'get'
                );
                Route::add(
                    '/proveedores/edit/(^[A-Z][0-9]{7}[A-Z]$)',
                    function ($id) {
                        $controlador = new \Com\Daw2\Controllers\ProveedorController();
                        $controlador->doEdit((int)$id);
                    },
                    'post'
                );
            }
            Route::pathNotFound(
                function () {
                    $controller = new \Com\Daw2\Controllers\ErroresController();
                    $controller->error404();
                }
            );
            Route::methodNotAllowed(
                function () {
                    $controller = new \Com\Daw2\Controllers\ErroresController();
                    $controller->error405();
                }
            );
        } else {
            Route::add(
                '/login',
                function () {
                    $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                    $controlador->login();
                },
                'get'
            );
            Route::add(
                '/login',
                function () {
                    $controlador = new \Com\Daw2\Controllers\UsuariosSistemaController();
                    $controlador->doLogin();
                },
                'post'
            );
            Route::pathNotFound(
                fn() => header("Location: /login")
            );
        }
        Route::run();
    }
}