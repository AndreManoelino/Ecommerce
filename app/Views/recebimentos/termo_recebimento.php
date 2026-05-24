<div class="termo-container">

    <h1>TERMO DE RECEBIMENTO</h1>

    <hr>

    <h3>Fornecedor</h3>

    <p>
        <strong>Nome:</strong>
        <?= $recebimento['fornecedor_nome'] ?>
    </p>

    <h3>Nota Fiscal</h3>

    <p>
        <strong>Número:</strong>
        <?= $recebimento['numero_nota_fiscal'] ?>
    </p>

    <p>
        <strong>Data Entrega:</strong>
        <?= date(
            'd/m/Y',
            strtotime($recebimento['data_entrega'])
        ) ?>
    </p>

    <hr>

    <h3>Produtos Recebidos</h3>

    <table border="1" width="100%" cellpadding="8">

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
                            strtotime($produto['data_validade'])
                        )
                        : '-' ?>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <br><br>

    <?php if(!empty($recebimento['termo_assinado'])): ?>

        <div
            style="
                background:#d4edda;
                color:#155724;
                border:1px solid #c3e6cb;
                padding:20px;
                border-radius:10px;
                font-weight:bold;
                text-align:center;
                font-size:18px;
            ">

             DOCUMENTO ASSINADO

            <br><br>

            Data da assinatura:

            <?= date(
                'd/m/Y H:i',
                strtotime($recebimento['data_assinatura'])
            ) ?>

        </div>

    <?php else: ?>

        <form
            method="POST"
            action="<?= base_url(
                'recebimentos/confirmar-assinatura/' .
                $recebimento['id']
            ) ?>">

            <button
                type="submit"
                style="
                    padding:15px 30px;
                    font-size:16px;
                    cursor:pointer;
                ">

                Confirmar Assinatura

            </button>

        </form>

    <?php endif; ?>

</div>