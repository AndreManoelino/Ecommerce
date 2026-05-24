<?php if(session()->getFlashdata('error')): ?>
    <div style="color:red;">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AM Commerce ERP</title>

    <link rel="stylesheet" href="<?= base_url('css/login/login.css') ?>">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="container">

    <div class="left-side">

        <div class="content">

            <h1>AM Commerce ERP</h1>

            <p class="subtitle">
                Plataforma completa para gestão empresarial,
                vendas, estoque, logística, financeiro e CRM.
            </p>

            <div class="features">

                <div class="feature">
                     Dashboards em tempo real
                </div>

                <div class="feature">
                     Gestão completa de E-commerce
                </div>

                <div class="feature">
                     Controle de estoque inteligente
                </div>

                <div class="feature">
                     Gestão de clientes e fornecedores
                </div>

                <div class="feature">
                     Financeiro integrado
                </div>

                <div class="feature">
                     Multiempresa e escalável
                </div>

            </div>

        </div>

    </div>

    <div class="right-side">

        <div class="login-card">

            <a href="<?= base_url('/') ?>" class="btn-back">
                ← Voltar ao Site
            </a>

            <h2>Entrar no Sistema</h2>

            <p class="text-login">
                Informe suas credenciais para acessar sua empresa.
            </p>

            <form method="POST" action="<?= base_url('login') ?>">

                <?= csrf_field() ?>

                <div class="form-group">

                    <label>E-mail</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Digite seu e-mail"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Senha</label>

                    <input
                        type="password"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >

                </div>

                <button type="submit" class="btn-login">
                    Acessar Plataforma
                </button>

            </form>

            <div class="footer-login">

                <p>
                    © <?= date('Y') ?> AM Commerce ERP
                </p>

            </div>

        </div>

    </div>

</div>

</body>
</html>