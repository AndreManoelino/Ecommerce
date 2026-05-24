<?php

namespace App\Models;

use CodeIgniter\Model;

class RecebimentoProdutoModel extends Model
{
    protected $table = 'recebimento_produtos';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'recebimento_id',

        'produto',

        'quantidade',

        'data_validade'
    ];

    public function listarPorRecebimento($recebimentoId)
    {
        return $this
            ->where('recebimento_id', $recebimentoId)
            ->findAll();
    }

    public function adicionarProduto(array $dados)
    {
        return $this->insert($dados);
    }

    public function atualizarProduto($id, array $dados)
    {
        return $this
            ->where('id', $id)
            ->set($dados)
            ->update();
    }

    public function excluirProduto($id)
    {
        return $this
            ->where('id', $id)
            ->delete();
    }

    public function excluirTodosProdutos($recebimentoId)
    {
        return $this
            ->where('recebimento_id', $recebimentoId)
            ->delete();
    }

    public function totalProdutosRecebimento($recebimentoId)
    {
        return $this
            ->where('recebimento_id', $recebimentoId)
            ->countAllResults();
    }

    public function quantidadeTotalRecebida($recebimentoId)
    {
        return $this
            ->selectSum('quantidade')
            ->where('recebimento_id', $recebimentoId)
            ->first();
    }
    public function buscarPorRecebimento($recebimentoId)
    {
        return $this
            ->where('recebimento_id', $recebimentoId)
            ->findAll();
    }

    public function excluirPorRecebimento($recebimentoId)
    {
        return $this
            ->where('recebimento_id', $recebimentoId)
            ->delete();
    }

}