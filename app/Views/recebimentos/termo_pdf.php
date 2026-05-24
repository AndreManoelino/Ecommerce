<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans;
    color:#333;
    font-size:12px;
}

.header{
    text-align:center;
    margin-bottom:20px;
}

.logo{
    height:90px;
    margin-bottom:10px;
}

.titulo{
    font-size:24px;
    font-weight:bold;
    color:#0f172a;
}

.bloco{
    border:1px solid #d1d5db;
    border-radius:8px;
    padding:12px;
    margin-bottom:15px;
}

.bloco h3{
    margin:0 0 10px;
    background:#2563eb;
    color:white;
    padding:8px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#2563eb;
    color:white;
    padding:8px;
    border:1px solid #ccc;
}

table td{
    padding:8px;
    border:1px solid #ccc;
}

.assinado{
    background:#dcfce7;
    border:2px solid #16a34a;
    color:#166534;
    text-align:center;
    padding:20px;
    margin-top:25px;
    font-weight:bold;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="header">

<?php
$logo = FCPATH . 'uploads/logos/' . $recebimento['logo'];

if(
    !empty($recebimento['logo']) &&
    file_exists($logo)
):
?>

<img
    src="<?= $logo ?>"
    class="logo">

<?php endif; ?>

<div class="titulo">
    TERMO DE RECEBIMENTO
</div>

</div>

<div class="bloco">

<h3>DADOS DA EMPRESA</h3>

<p>
<strong>Empresa:</strong>
<?= $recebimento['nome_empresa'] ?>
</p>

<p>
<strong>Responsável:</strong>
<?= $recebimento['nome_responsavel'] ?>
</p>

<p>
<strong>CPF/CNPJ:</strong>
<?= $recebimento['documento'] ?>
</p>

<p>
<strong>Email:</strong>
<?= $recebimento['empresa_email'] ?>
</p>

<p>
<strong>Telefone:</strong>
<?= $recebimento['empresa_telefone'] ?>
</p>

<p>
<strong>Endereço:</strong>

<?= $recebimento['rua_empresa'] ?? $recebimento['empresa_rua'] ?>,

<?= $recebimento['empresa_numero'] ?>

-

<?= $recebimento['empresa_bairro'] ?>

-

<?= $recebimento['empresa_cidade'] ?>/<?= $recebimento['empresa_estado'] ?>

</p>

</div>

<div class="bloco">

<h3>DADOS DO FORNECEDOR</h3>

<p>
<strong>Fornecedor:</strong>
<?= $recebimento['fornecedor_nome'] ?>
</p>

<p>
<strong>CPF/CNPJ:</strong>
<?= $recebimento['fornecedor_cpf_cnpj'] ?>
</p>

<p>
<strong>Email:</strong>
<?= $recebimento['fornecedor_email'] ?>
</p>

<p>
<strong>Telefone:</strong>
<?= $recebimento['fornecedor_telefone'] ?>
</p>

<p>
<strong>Cidade:</strong>
<?= $recebimento['fornecedor_cidade'] ?>/<?= $recebimento['fornecedor_estado'] ?>
</p>

</div>

<div class="bloco">

<h3>DADOS DO RECEBIMENTO</h3>

<p>
<strong>Nota Fiscal:</strong>
<?= $recebimento['numero_nota_fiscal'] ?>
</p>

<p>
<strong>Data Entrega:</strong>
<?= date(
    'd/m/Y',
    strtotime($recebimento['data_entrega'])
) ?>
</p>

<p>
<strong>Status:</strong>
<?= $recebimento['status'] ?>
</p>

</div>

<div class="bloco">

<h3>PRODUTOS RECEBIDOS</h3>

<table>

<tr>
    <th>Produto</th>
    <th>Quantidade</th>
    <th>Validade</th>
</tr>

<?php foreach($produtos as $produto): ?>

<tr>

<td>
<?= $produto['produto'] ?>
</td>

<td>
<?= $produto['quantidade'] ?>
</td>

<td>

<?= !empty($produto['data_validade'])
    ? date(
        'd/m/Y',
        strtotime(
            $produto['data_validade']
        )
    )
    : '-' ?>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

<?php if(!empty($recebimento['termo_assinado'])): ?>

<div class="assinado">

DOCUMENTO ASSINADO DIGITALMENTE

<br><br>

Data da Assinatura:

<?= date(
    'd/m/Y H:i',
    strtotime(
        $recebimento['data_assinatura']
    )
) ?>

</div>

<?php endif; ?>

</body>
</html>