<div class="container produto-container">

    <h3>Cadastrar Produto</h3>

    <form class="produto-form">

        <div class="produto-grid">

            <div class="produto-campo col-6">
                <label>Nome</label>
                <input type="text" class="form-control">
            </div>

            <div class="produto-campo col-6">
                <label>Modelo</label>
                <input type="text" class="form-control">
            </div>

            <div class="produto-campo col-12">
                <label>Descrição</label>
                <textarea class="form-control"></textarea>
            </div>

            <div class="produto-campo col-4">
                <label>Data de Vencimento</label>
                <input type="date" class="form-control">
            </div>

            <div class="produto-campo col-12">

                <label>Fotos do Produto</label>

                <div class="fotos-grid">

                    <div class="foto-upload">
                        <input type="file" class="form-control">
                    </div>

                    <div class="foto-upload">
                        <input type="file" class="form-control">
                    </div>

                    <div class="foto-upload">
                        <input type="file" class="form-control">
                    </div>

                    <div class="foto-upload">
                        <input type="file" class="form-control">
                    </div>

                    <div class="foto-upload">
                        <input type="file" class="form-control">
                    </div>

                </div>

            </div>

        </div>

        <div class="produto-acoes">
            <button class="btn btn-success">
                Salvar Produto
            </button>
        </div>

    </form>

</div>