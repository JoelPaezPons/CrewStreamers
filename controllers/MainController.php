<?php
require_once __DIR__ . '/UsuarioController.php';
require_once __DIR__ . '/StreamerController.php';

class MainController
{

    public function processRequest()
    {
        $action = $_GET['action'] ?? 'login';

        switch ($action) {
            case 'login':
                (new UsuarioController())->login();
                break;
            case 'dashboard':
                (new StreamerController())->dashboard();
                break;
            case 'destacar':
                (new StreamerController())->destacar();
                break;
            case 'editar_categorias':
                (new StreamerController())->editarCategorias();
                break;
            case 'logout':
                (new UsuarioController())->logout();
                break;
            case 'guardar_streamer':
                (new StreamerController())->procesarFormulario();
                break;
            case 'eliminar':
                (new StreamerController())->eliminar();
                break;
            default:
                (new UsuarioController())->login();
        }
    }
}
