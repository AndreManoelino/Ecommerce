<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>ERP SaaS Enterprise</title>

<link rel="stylesheet" href="<?= base_url('css/menu/menu.css') ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body class="dark">

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <!-- TOP -->
    <div class="sidebar-top">
        <button class="icon-btn" onclick="toggleSidebar()">☰</button>
        <button class="icon-btn" onclick="toggleTheme()">◐</button>
    </div>

    <!-- BRAND -->
    <?php
        $logo = session()->get('empresa_logo');
        $defaultLogo = base_url('img/menu/logo.png');

        $logoFinal = (!empty($logo) && file_exists(FCPATH.'uploads/logos/'.$logo))
            ? base_url('uploads/logos/'.$logo)
            : $defaultLogo;
    ?>

    <div class="brand">
        <img src="<?= $logoFinal ?>">
        <div class="brand-text">
            <h2>ERP SaaS</h2>
            <small><?= session()->get('empresa_nome') ?></small>
        </div>
    </div>

    <!-- MENU FULL ERP -->

    <nav class="menu">

        <a class="menu-link" href="#">Dashboard</a>

        <!-- CRM -->
        <div class="menu-item">
            <button class="menu-btn toggle">CRM <span>›</span></button>
            <div class="submenu">
                <a href="#">Clientes</a>
                <a href="#">Leads</a>
                <a href="#">Oportunidades</a>
                <a href="#">Pipeline</a>
                <a href="#">Campanhas</a>
            </div>
        </div>

        <!-- VENDAS -->
        <div class="menu-item">
            <button class="menu-btn toggle">Vendas</button>
            <div class="submenu">
                <a href="#">Pedidos</a>
                <a href="#">PDV</a>
                <a href="#">Orçamentos</a>
                <a href="#">Notas Fiscais</a>
                <a href="#">Comissões</a>
            </div>
        </div>

        <!-- ESTOQUE -->
        <div class="menu-item">
            <button class="menu-btn toggle">Estoque</button>
            <div class="submenu">
                <a href="<?= base_url('produtos') ?>">Produtos</a>
                <a href="#">Categorias</a>
                <a href="#">Movimentações</a>
                <a href="#">Inventário</a>
            </div>
        </div>

        <!-- COMPRAS -->
        <div class="menu-item">
            <button class="menu-btn toggle">Compras</button>
            <div class="submenu">
                <a href="<?= base_url('/fornecedores') ?>">Fornecedores</a>
                <a href="#">Pedidos de Compra</a>
                <a href="<?= base_url('/recebimentos') ?>">Recebimentos</a>
            </div>
        </div>

        <!-- FINANCEIRO -->
        <div class="menu-item">
            <button class="menu-btn toggle">Financeiro</button>
            <div class="submenu">
                <a href="#">Caixa</a>
                <a href="#">Contas a Pagar</a>
                <a href="#">Contas a Receber</a>
                <a href="#">Fluxo de Caixa</a>
                <a href="#">Bancos</a>
                <a href="#">Conciliação</a>
            </div>
        </div>

        <!-- RH -->
        <div class="menu-item">
            <button class="menu-btn toggle">Recursos Humanos</button>
            <div class="submenu">
                <a href="#">Funcionários</a>
                <a href="#">Departamentos</a>
                <a href="#">Cargos</a>
                <a href="#">Ponto</a>
                <a href="#">Folha</a>
            </div>
        </div>

        <!-- LOGÍSTICA -->
        <div class="menu-item">
            <button class="menu-btn toggle">Logística</button>
            <div class="submenu">
                <a href="#">Entregas</a>
                <a href="#">Rotas</a>
                <a href="#">Transportadoras</a>
            </div>
        </div>

        <!-- SISTEMA -->
        <div class="menu-item">
            <button class="menu-btn toggle">Sistema</button>
            <div class="submenu">

                <a href="#">Usuários</a>
                <a href="#">URL Clientes</a>
                <a href="#">Permissões</a>
                <a href="#">Logs</a>
                <a href="#">Auditoria</a>

                <form action="<?= base_url('/empresa/logo/'.session()->get('empresa_id')) ?>"
                      method="POST"
                      enctype="multipart/form-data">

                    <input type="file" name="logo">
                    <button type="submit">Atualizar Logo</button>

                </form>

            </div>
        </div>

        <a class="menu-link danger" href="<?= base_url('/logout') ?>">Sair</a>

    </nav>

</aside>

<!-- MAIN -->
<main class="main">

<header class="topbar">
    <h3><?= session()->get('empresa_nome') ?></h3>
</header>

<section class="content">
    <?= $page ?? '' ?>
</section>

</main>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('collapsed');
}

function toggleTheme(){
    document.body.classList.toggle('light');
}

document.querySelectorAll('.menu-btn.toggle').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        document.querySelectorAll('.menu-item').forEach(i=>{
            if(i !== btn.parentElement) i.classList.remove('active');
        });
        btn.parentElement.classList.toggle('active');
    });
});
</script>

</body>
</html>