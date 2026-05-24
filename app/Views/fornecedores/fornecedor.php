<div class="page">

    <div class="page-header">
        <h2>Fornecedores</h2>
        <p>Gerencie os fornecedores da sua empresa</p>
    </div>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <!-- FORM -->
    <div class="card form-card">

        <form action="<?= isset($editando)
            ? base_url('/fornecedores/update/'.$editando['id'])
            : base_url('/fornecedores/store') ?>"
            method="POST"
            class="form-grid">

            <input type="text" name="nome"
                value="<?= $editando['nome'] ?? '' ?>"
                placeholder="Nome" required>

            <input type="text" name="email"
                value="<?= $editando['email'] ?? '' ?>"
                placeholder="Email">

            <input type="text" name="telefone"
                value="<?= $editando['telefone'] ?? '' ?>"
                placeholder="Telefone">

            <input type="text" name="cpf_cnpj"
                value="<?= $editando['cpf_cnpj'] ?? '' ?>"
                placeholder="CPF ou CNPJ" required>

            <input type="text" name="cep"
                value="<?= $editando['cep'] ?? '' ?>"
                placeholder="CEP">

            <input type="text" name="estado"
                value="<?= $editando['estado'] ?? '' ?>"
                placeholder="UF">

            <input type="text" name="cidade"
                value="<?= $editando['cidade'] ?? '' ?>"
                placeholder="Cidade">

            <input type="text" name="bairro"
                value="<?= $editando['bairro'] ?? '' ?>"
                placeholder="Bairro">

            <input type="text" name="rua"
                value="<?= $editando['rua'] ?? '' ?>"
                placeholder="Rua">

            <input type="text" name="numero"
                value="<?= $editando['numero'] ?? '' ?>"
                placeholder="Número">

            <input type="text" name="complemento"
                value="<?= $editando['complemento'] ?? '' ?>"
                placeholder="Descrição Fornecedor">

            <button type="submit" class="btn-primary">
                <?= isset($editando) ? 'Atualizar Fornecedor' : 'Cadastrar Fornecedor' ?>
            </button>

        </form>

    </div>

    <!-- LISTA -->
    <div class="card table-card">

        <table class="table">

            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Documento</th>
                    <th>Email</th>
                    <th>Telefone</th>

                    <th>CEP</th>
                    <th>UF</th>
                    <th>Cidade</th>
                    <th>Bairro</th>
                    <th>Rua</th>
                    <th>Número</th>
                    <th>Complemento</th>

                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($fornecedores as $f): ?>
                <tr>

                    <td><?= $f['nome'] ?></td>

                    <td><?= formatarDocumento($f['cpf_cnpj']) ?></td>

                    <td><?= $f['email'] ?></td>

                    <td><?= $f['telefone'] ?></td>

                    <td><?= formatarCep($f['cep']) ?></td>

                    <td><?= $f['estado'] ?></td>

                    <td><?= $f['cidade'] ?></td>

                    <td><?= $f['bairro'] ?></td>

                    <td><?= $f['rua'] ?></td>

                    <td><?= $f['numero'] ?></td>

                    <td><?= $f['complemento'] ?></td>

                    <td>
                        <span class="status <?= $f['ativo'] ? 'on' : 'off' ?>">
                            <?= $f['ativo'] ? 'Ativo' : 'Inativo' ?>
                        </span>
                    </td>

                    <td>
                        <a class="btn-edit"
                           href="<?= base_url('/fornecedores/edit/'.$f['id']) ?>">
                            Editar
                        </a>

                        <a class="btn-delete"
                           href="<?= base_url('/fornecedores/delete/'.$f['id']) ?>">
                            Excluir
                        </a>
                    </td>

                </tr>
            <?php endforeach; ?>

            </tbody>

        </table>

    </div>
</div>