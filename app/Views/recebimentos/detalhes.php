<div class="page">

    <div class="page-header">
        <h2>Detalhes do Recebimento</h2>
    </div>

    <div class="card">

        <h3>Dados Gerais</h3>

        <p>
            <strong>Fornecedor:</strong>
            <?= $recebimento['fornecedor_nome'] ?? 'Não informado' ?>
        </p>

        <p>
            <strong>Nota Fiscal:</strong>
            <?= $recebimento['numero_nota_fiscal'] ?>
        </p>

        <p>
            <strong>Data Entrega:</strong>
            <?= date('d/m/Y', strtotime($recebimento['data_entrega'])) ?>
        </p>

        <p>
            <strong>Observações:</strong>
            <?= $recebimento['observacoes'] ?>
        </p>

    </div>

    <div class="card">

        <h3>Produtos Recebidos</h3>

        <table class="table">

            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Validade</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($produtos as $produto): ?>

                <tr>

                    <td>
                        <?= $produto['produto'] ?>
                    </td>

                    <td>
                        <?= $produto['quantidade'] ?>
                    </td>

                    <td>

                        <?php if(!empty($produto['data_validade'])): ?>

                            <?= date(
                                'd/m/Y',
                                strtotime($produto['data_validade'])
                            ) ?>

                        <?php else: ?>

                            Não informada

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <a
        class="btn-primary"
        href="<?= base_url('/recebimentos') ?>">

        Voltar

    </a>

</div>