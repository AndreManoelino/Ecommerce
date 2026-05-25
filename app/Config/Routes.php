<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', function () {
    return view('home');
});

$routes->get('/login', 'LoginController::index');

$routes->post('/login', 'LoginController::autenticar');

$routes->get('/menu', 'MenuController::index');
$routes->get('/primeiro-acesso/(:num)', 'LoginController::primeiroAcesso/$1');
$routes->post('/primeiro-acesso/(:num)', 'LoginController::salvarPrimeiroAcesso/$1');
$routes->get('/logout', 'LoginController::logout');
$routes->post('/empresa/logo/(:num)', 'EmpresaController::atualizarLogo/$1');
$routes->get('/fornecedores', 'FornecedorController::index');
$routes->post('/fornecedores/store', 'FornecedorController::store');
$routes->post('/fornecedores/update/(:num)', 'FornecedorController::update/$1');
$routes->get('/fornecedores/delete/(:num)', 'FornecedorController::delete/$1');
$routes->get('/fornecedores/edit/(:num)', 'FornecedorController::edit/$1');

$routes->get(
    '/recebimentos',
    'RecebimentoController::index'
);

$routes->post(
    '/recebimentos/cadastrar',
    'RecebimentoController::cadastrar'
);

$routes->get(
    '/recebimentos/editar/(:num)',
    'RecebimentoController::editar/$1'
);

$routes->post(
    '/recebimentos/atualizar/(:num)',
    'RecebimentoController::atualizar/$1'
);

$routes->get(
    '/recebimentos/excluir/(:num)',
    'RecebimentoController::excluir/$1'
);

$routes->get(
    '/recebimentos/visualizar/(:num)',
    'RecebimentoController::visualizar/$1'
);

$routes->get(
    '/recebimentos/termo/(:num)',
    'RecebimentoController::gerarTermo/$1'
);

$routes->post(
    '/recebimentos/upload-termo/(:num)',
    'RecebimentoController::uploadTermoAssinado/$1'
);

// rotas de assinaturas de documento 
$routes->get(
    'recebimentos/termo/(:num)',
    'RecebimentoController::gerarTermo/$1'
);

$routes->post(
    'recebimentos/confirmar-assinatura/(:num)',
    'RecebimentoController::confirmarAssinatura/$1'
);
$routes->get(
    'recebimentos/pdf/(:num)',
    'RecebimentoController::pdf/$1'
);

// rotas de produtos
$routes->group('produtos', function($routes){


$routes->get('/', 'Produtos::index');
$routes->get('novo', 'Produtos::novo');

$routes->post('salvar', 'Produtos::salvar');

$routes->get('editar/(:num)', 'Produtos::editar/$1');
$routes->post('atualizar/(:num)', 'Produtos::atualizar/$1');

$routes->get('excluir/(:num)', 'Produtos::excluir/$1');
});
