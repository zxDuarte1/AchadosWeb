<?php
session_start();
require_once __DIR__ . '/app/controller/usuarioController.php';
require_once __DIR__ . '/app/controller/solicitacaoController.php';
require_once __DIR__ . '/app/controller/ObjetoController.php';

$controller = new UsuarioController();
$solicitacaoController = new SolicitacaoController();
$objetoController = new ObjetoController();

$action = $_GET['action'] ?? 'index';
switch ($action) {

    case 'catalogo':
        $objetoController->listarObjetos();
        break;
    case 'detalhes':
        $objetoController->detalhesObjeto();
        break;
    case 'solicitacao':
        $controller->solicitacao();
        break;


    // ===== Solicitações (SolicitacaoController) =====
    case 'enviar_solicitacao':
        $solicitacaoController->enviar();
        break;
    case 'solicitacoes':
        $solicitacaoController->listar();
        break;
    case 'detalhes_solicitacao':
        $solicitacaoController->detalhesSolicitacao();
        break;
    case 'aprovar_solicitacao':
        $solicitacaoController->aprovar();
        break;
    case 'rejeitar_solicitacao':
        $solicitacaoController->rejeitar();
        break;
    case 'registrar_entrega':
        $solicitacaoController->registrarEntrega();
        break;

    // ===== Usuários =====
    case 'login':
        $controller->loginLocation();
        break;
    case 'autenticar':
        $controller->autenticar();
        break;
    case 'criarUsuario':
        $controller->criarUsuario();
        break;
    case 'register':
        $controller->registerLocation();
        break;
    case 'dashboard':
        $controller->dashboardLocation();
        break;
    case 'logout':
        $controller->logout();
        break;


    // ===== Objeto =====

    case 'cadastrarObjeto':
        $objetoController->cadastroObjeto();
        break;

    case 'dashboard_equipe':
        $solicitacaoController->dashboard();
        break;




    default:
        $controller->index();
        break;

}
?>