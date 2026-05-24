<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CommercePro - Sistema Inteligente para E-commerce</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f5f7fb;
}

.navbar{
    background:#0f172a;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 80px;
    position:fixed;
    width:100%;
    z-index:999;
}

.logo{
    color:white;
    font-size:28px;
    font-weight:700;
}

.logo span{
    color:#3b82f6;
}

.nav-links{
    display:flex;
    gap:30px;
}

.nav-links a{
    color:white;
    text-decoration:none;
    transition:.3s;
}

.nav-links a:hover{
    color:#3b82f6;
}

.btn-login{
    background:#3b82f6;
    color:white;
    padding:10px 25px;
    border-radius:8px;
    text-decoration:none;
}

.hero{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    background:
    linear-gradient(rgba(15,23,42,.85),rgba(15,23,42,.85)),
    url('https://images.unsplash.com/photo-1556740749-887f6717d7e4');
    background-size:cover;
    color:white;
    padding:100px 20px;
}

.hero-content{
    max-width:900px;
}

.hero h1{
    font-size:60px;
    margin-bottom:20px;
}

.hero p{
    font-size:20px;
    margin-bottom:30px;
}

.btn{
    display:inline-block;
    padding:15px 35px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
}

.section{
    padding:90px 10%;
}

.section-title{
    text-align:center;
    margin-bottom:50px;
}

.section-title h2{
    font-size:40px;
    color:#0f172a;
}

.section-title p{
    color:#666;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-10px);
}

.card h3{
    color:#0f172a;
    margin-bottom:15px;
}

.card p{
    color:#666;
}

.stats{
    background:#0f172a;
    color:white;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    text-align:center;
    gap:30px;
}

.stat h3{
    font-size:45px;
    color:#3b82f6;
}

.cta{
    text-align:center;
    background:#3b82f6;
    color:white;
    padding:80px 20px;
}

.cta h2{
    font-size:40px;
    margin-bottom:20px;
}

.footer{
    background:#020617;
    color:#ddd;
    text-align:center;
    padding:30px;
}

@media(max-width:768px){

.navbar{
    flex-direction:column;
    gap:15px;
    padding:20px;
}

.hero h1{
    font-size:38px;
}

}

</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">
        Commerce<span>Pro</span>
    </div>

    <div class="nav-links">
        <a href="#">Início</a>
        <a href="#sobre">Sobre</a>
        <a href="#servicos">Serviços</a>
        <a href="#funcionalidades">Funcionalidades</a>
        <a href="#contato">Contato</a>
    </div>

    <a href="<?= base_url('login') ?>" class="btn-login">Entrar</a>
</nav>

<section class="hero">

    <div class="hero-content">

        <h1>AM Commerce ERP</h1>

        <p>
            Plataforma empresarial completa para gestão de e-commerce,
            vendas, estoque, logística, funcionários, clientes,
            empresas parceiras e processos corporativos.
        </p>

        <br>

        <a href="#contato" class="btn">
            Solicitar Demonstração
        </a>
        
        <a href="<?= base_url('login') ?>" class="btn" style="margin-left:10px;background:#10b981;">
            Acessar Sistema
        </a>

    </div>

</section>

<section class="section" id="sobre">

    <div class="section-title">
        <h2>Sobre o Sistema</h2>
        <p>Solução moderna para empresas que desejam crescer digitalmente.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Gestão Empresarial</h3>
            <p>
                Controle completo de setores, departamentos,
                funcionários e processos internos.
            </p>
        </div>

        <div class="card">
            <h3>Controle de Vendas</h3>
            <p>
                Gerencie pedidos, faturamento,
                pagamentos e histórico de vendas.
            </p>
        </div>

        <div class="card">
            <h3>Gestão de Clientes</h3>
            <p>
                Cadastro completo de clientes,
                histórico de compras e suporte.
            </p>
        </div>

    </div>

</section>
<section class="section">

    <div class="section-title">
        <h2>Por que escolher nossa plataforma?</h2>
    </div>

    <div class="cards">

        <div class="card">
            <h3> Segurança</h3>
            <p>
                Controle de acesso por perfil,
                autenticação segura e proteção de dados.
            </p>
        </div>

        <div class="card">
            <h3> Performance</h3>
            <p>
                Sistema otimizado para grandes volumes
                de vendas e operações simultâneas.
            </p>
        </div>

        <div class="card">
            <h3> Business Intelligence</h3>
            <p>
                Dashboards inteligentes com métricas
                estratégicas em tempo real.
            </p>
        </div>

        <div class="card">
            <h3> Escalabilidade</h3>
            <p>
                Cresça sem limites e adicione novos módulos
                conforme sua empresa evolui.
            </p>
        </div>

    </div>

</section>
<section class="section" id="servicos">

    <div class="section-title">
        <h2>Serviços Disponíveis</h2>
        <p>Tudo que sua empresa precisa em uma única plataforma.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Cadastro de Funcionários</h3>
            <p>
                Controle de cargos, salários,
                departamentos e acessos.
            </p>
        </div>

        <div class="card">
            <h3>Catálogo de Produtos</h3>
            <p>
                Cadastro completo de produtos,
                categorias e estoque.
            </p>
        </div>

        <div class="card">
            <h3>Empresas Parceiras</h3>
            <p>
                Área exclusiva para empresas
                acompanharem serviços contratados.
            </p>
        </div>

        <div class="card">
            <h3>Entregas</h3>
            <p>
                Rastreamento de pedidos e gestão logística.
            </p>
        </div>

        <div class="card">
            <h3>Relatórios</h3>
            <p>
                Indicadores estratégicos e dashboards em tempo real.
            </p>
        </div>

        <div class="card">
            <h3>Financeiro</h3>
            <p>
                Controle de receitas, despesas e faturamento.
            </p>
        </div>

    </div>

</section>

<section class="section stats">

    <div class="stats-grid">

        <div class="stat">
            <h3>100%</h3>
            <p>Controle Empresarial</p>
        </div>

        <div class="stat">
            <h3>24h</h3>
            <p>Monitoramento</p>
        </div>

        <div class="stat">
            <h3>+50</h3>
            <p>Módulos Integrados</p>
        </div>

        <div class="stat">
            <h3>∞</h3>
            <p>Possibilidades de Expansão</p>
        </div>

    </div>

</section>

<section class="section" id="funcionalidades">

    <div class="section-title">
        <h2>Funcionalidades Futuras</h2>
        <p>O sistema foi projetado para crescer junto com sua empresa.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Aplicativo Mobile</h3>
        </div>

        <div class="card">
            <h3>Integração com Marketplaces</h3>
        </div>

        <div class="card">
            <h3>Integração com Correios</h3>
        </div>

        <div class="card">
            <h3>Inteligência Artificial</h3>
        </div>

        <div class="card">
            <h3>Chat Corporativo</h3>
        </div>

        <div class="card">
            <h3>CRM Completo</h3>
        </div>

    </div>

</section>

<section class="cta">

    <h2>Transforme sua empresa com tecnologia</h2>

    <p>
        Centralize vendas, produtos, entregas,
        funcionários e parceiros em uma única plataforma.
    </p>

    <br>

    <a href="#" class="btn">
        Começar Agora
    </a>

</section>
<section class="section" id="contato">

    <div class="section-title">
        <h2>Fale Conosco</h2>
        <p>Entre em contato para solicitar demonstrações, parcerias ou implantação do sistema.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3> Telefone / WhatsApp</h3>
            <p>
                (31) 99107-0255
            </p>
        </div>

        <div class="card">
            <h3> LinkedIn</h3>
            <p>
                <a href="https://www.linkedin.com/in/andre-manoelino-a1519a231/"
                   target="_blank">
                    André Manoelino
                </a>
            </p>
        </div>

        <div class="card">
            <h3> Desenvolvedor</h3>
            <p>
                André Manoelino<br>
                Analista de Sistemas e Desenvolvedor Full Stack
            </p>
        </div>

    </div>

</section>
<footer class="footer">

    <h2>AM Commerce ERP</h2>

    <br>

    <p>
        Sistema Empresarial para Gestão de E-commerce,
        Logística, Financeiro, RH, Estoque e Relacionamento
        com Clientes.
    </p>

    <br>

    <p>
        Desenvolvido por André Manoelino
    </p>

    <p>
        WhatsApp: (31) 99107-0255
    </p>

    <p>
        LinkedIn:
        <a
            href="https://www.linkedin.com/in/andre-manoelino-a1519a231/"
            target="_blank"
            style="color:#60a5fa;">
            André Manoelino
        </a>
    </p>

    <br>

    <p>
        © <?= date('Y') ?> AM Commerce ERP.
        Todos os direitos reservados.
    </p>

</footer>

</body>
</html>