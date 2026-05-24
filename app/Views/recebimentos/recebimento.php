<div class="page">

    <div class="page-header">
        <h2>Recebimentos</h2>
        <p>Controle de entregas e notas fiscais recebidas</p>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card form-card">

        <form
            action="<?= isset($editando)
                ? base_url('/recebimentos/atualizar/'.$editando['id'])
                : base_url('/recebimentos/cadastrar') ?>"
            method="POST">

            <div class="form-grid">

                <select name="fornecedor_id" required>

                    <option value="">
                        Selecione o fornecedor
                    </option>

                    <?php foreach($fornecedores as $fornecedor): ?>

                        <option
                            value="<?= $fornecedor['id'] ?>"
                            <?= isset($editando)
                                && $editando['fornecedor_id'] == $fornecedor['id']
                                ? 'selected'
                                : '' ?>>

                            <?= $fornecedor['nome'] ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <input
                    type="text"
                    name="numero_nota_fiscal"
                    placeholder="Número da Nota Fiscal"
                    value="<?= $editando['numero_nota_fiscal'] ?? '' ?>"
                    required>

                <input
                    type="date"
                    name="data_entrega"
                    value="<?= $editando['data_entrega'] ?? '' ?>"
                    required>

            </div>

            <textarea
                name="observacoes"
                rows="3"
                placeholder="Observações da entrega"><?= $editando['observacoes'] ?? '' ?></textarea>

            <hr class="divider">

            <h3>Produtos Recebidos</h3>

            <div id="produtos">

                <?php if(isset($produtos) && count($produtos) > 0): ?>

                    <?php foreach($produtos as $produto): ?>

                        <div class="produto-item">

                            <input
                                type="text"
                                name="produto[]"
                                value="<?= $produto['produto'] ?>"
                                placeholder="Produto">

                            <input
                                type="number"
                                name="quantidade[]"
                                value="<?= $produto['quantidade'] ?>"
                                placeholder="Quantidade">

                            <input
                                type="date"
                                name="validade[]"
                                value="<?= $produto['data_validade'] ?>"
                                placeholder="Data validade">


                            <button
                                type="button"
                                class="btn-remover"
                                onclick="removerProduto(this)">
                                Remover
                            </button>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="produto-item">

                        <input
                            type="text"
                            name="produto[]"
                            placeholder="Produto">

                        <input
                            type="number"
                            name="quantidade[]"
                            placeholder="Quantidade">

                        <div class="campo-data">

                            <label>Data de Validade</label>

                            <input
                                type="date"
                                name="validade[]"
                                value="<?= $produto['data_validade'] ?? '' ?>">

                        </div>

                        <button
                            type="button"
                            class="btn-remover"
                            onclick="removerProduto(this)">
                            Remover
                        </button>

                    </div>

                <?php endif; ?>

            </div>

            <button
                type="button"
                class="btn-add"
                onclick="adicionarProduto()">

                + Adicionar Produto

            </button>

            <button
                type="submit"
                class="btn-primary">

                <?= isset($editando)
                    ? 'Atualizar Recebimento'
                    : 'Salvar Recebimento' ?>

            </button>

        </form>

    </div>

    <div class="card table-card">

        <table class="table">

            <thead>

                <tr>

                    <th>Fornecedor</th>
                    <th>NF</th>
                    <th>Entrega</th>
                    <th>Termo</th>
                    <th>Ações</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach($recebimentos as $r): ?>

                    <tr>

                        <td><?= $r['fornecedor_nome'] ?></td>

                        <td><?= $r['numero_nota_fiscal'] ?></td>

                        <td><?= date('d/m/Y', strtotime($r['data_entrega'])) ?></td>

                        <td>

                            <?php if($r['status'] == 'ASSINADO'): ?>

                                <span class="status on">
                                    Assinado
                                </span>

                            <?php else: ?>

                                <span class="status off">
                                    Pendente
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a
                                class="btn-view"
                                href="<?= base_url('/recebimentos/visualizar/'.$r['id']) ?>">
                                Ver
                            </a>

                            <a
                                class="btn-edit"
                                href="<?= base_url('/recebimentos/editar/'.$r['id']) ?>">
                                Editar
                            </a>

                            <a
                                class="btn-delete"
                                href="<?= base_url('/recebimentos/excluir/'.$r['id']) ?>">
                                Excluir
                            </a>

                            <a
                                class="btn-view"
                                href="<?= base_url('/recebimentos/termo/'.$r['id']) ?>">
                                Assinar
                            </a>

                            <?php if($r['status'] == 'ASSINADO'): ?>

                                <a
                                    class="btn-pdf"
                                    href="<?= base_url('/recebimentos/pdf/'.$r['id']) ?>">
                                    PDF
                                </a>

                            <?php endif; ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<script>

function adicionarProduto(){

    let html = `
        <div class="produto-item">

            <input
                type="text"
                name="produto[]"
                placeholder="Produto">

            <input
                type="number"
                name="quantidade[]"
                placeholder="Quantidade">

            <input
                type="date"
                name="validade[]">



            <button
                type="button"
                class="btn-remover"
                onclick="removerProduto(this)">
                Remover
            </button>

        </div>
    `;

    document
        .getElementById('produtos')
        .insertAdjacentHTML(
            'beforeend',
            html
        );
}

function removerProduto(btn){

    btn.parentElement.remove();

}

</script>