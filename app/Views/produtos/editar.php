<div class="container">

```
<h3 class="mb-4">Editar Produto</h3>

<form action="<?= base_url('produtos/atualizar/'.$produto['id']) ?>"
      method="post"
      enctype="multipart/form-data">

    <?= csrf_field() ?>

    <div class="mb-3">
        <label>Nome</label>
        <input type="text"
               name="nome"
               value="<?= esc($produto['nome']) ?>"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Modelo</label>
        <input type="text"
               name="modelo"
               value="<?= esc($produto['modelo']) ?>"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao"
                  class="form-control"
                  rows="4"><?= esc($produto['descricao']) ?></textarea>
    </div>

    <div class="mb-3">
        <label>Data de Vencimento</label>
        <input type="date"
               name="data_vencimento"
               value="<?= $produto['data_vencimento'] ?>"
               class="form-control">
    </div>

    <hr>

    <h5>Atualizar Fotos</h5>

    <div class="row">

        <?php for($i=1;$i<=5;$i++): ?>

            <div class="col-md-4 mb-3">

                <?php if(!empty($produto['foto_'.$i])): ?>
                    <img
                        src="<?= base_url('uploads/produtos/'.$produto['empresa_id'].'/'.$produto['foto_'.$i]) ?>"
                        class="img-fluid rounded mb-2">
                <?php endif; ?>

                <input
                    type="file"
                    name="foto_<?= $i ?>"
                    class="form-control">

            </div>

        <?php endfor; ?>

    </div>

    <button class="btn btn-primary">
        Atualizar Produto
    </button>

</form>
```

</div>
