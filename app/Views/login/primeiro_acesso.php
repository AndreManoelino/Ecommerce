<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Primeiro Acesso</title>
</head>
<body>

<h2>Redefinir Senha</h2>

<?php if(session()->getFlashdata('error')): ?>
    <p style="color:red;">
        <?= session()->getFlashdata('error') ?>
    </p>
<?php endif; ?>

<form method="POST" action="<?= base_url('primeiro-acesso/'.$id) ?>">
    <?= csrf_field() ?>

    <input type="password" name="senha" placeholder="Nova senha" required>

    <button type="submit">Salvar senha</button>
</form>

</body>
</html>