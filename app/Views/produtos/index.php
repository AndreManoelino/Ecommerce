<div class="container-fluid">

```
<div class="d-flex justify-content-between mb-4">
    <h3>Produtos</h3>

    <a href="<?= base_url('produtos/novo') ?>"
       class="btn btn-success">
        Novo Produto
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="row">

    <?php foreach($produtos as $produto): ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm h-100">

                <?php if(!empty($produto['foto_1'])): ?>

                    <img
                        src="<?= base_url('uploads/produtos/'.$produto['empresa_id'].'/'.$produto['foto_1']) ?>"
                        class="card-img-top"
                        style="height:250px;object-fit:cover;">

                <?php endif; ?>

                <div class="card-body">

                    <h5><?= esc($produto['nome']) ?></h5>

                    <small class="text-muted">
                        <?= esc($produto['modelo']) ?>
                    </small>

                    <hr>

                    <p>
                        <?= esc($produto['descricao']) ?>
                    </p>

                    <?php if(!empty($produto['data_vencimento'])): ?>
                        <strong>
                            Vencimento:
                            <?= date('d/m/Y', strtotime($produto['data_vencimento'])) ?>
                        </strong>
                    <?php endif; ?>

                </div>

                <div class="card-footer">

                    <a href="<?= base_url('produtos/editar/'.$produto['id']) ?>"
                       class="btn btn-primary btn-sm">
                        Editar
                    </a>

                    <a href="<?= base_url('produtos/excluir/'.$produto['id']) ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Excluir produto?')">
                        Excluir
                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>
```

</div>
