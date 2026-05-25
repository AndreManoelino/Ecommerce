<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table = 'produtos';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'empresa_id',
        'nome',
        'modelo',
        'descricao',
        'data_vencimento',
        'foto_1',
        'foto_2',
        'foto_3',
        'foto_4',
        'foto_5'
    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    protected $validationRules = [
        'empresa_id'      => 'required|integer',
        'nome'            => 'required|min_length[3]|max_length[150]',
        'modelo'          => 'permit_empty|max_length[100]',
        'descricao'       => 'permit_empty',
        'data_vencimento' => 'permit_empty|valid_date',
    ];

    protected $validationMessages = [
        'nome' => [
            'required'   => 'O nome do produto é obrigatório.',
            'min_length' => 'O nome deve possuir no mínimo 3 caracteres.'
        ]
    ];

    public function listarPorEmpresa(int $empresaId)
    {
        return $this->where('empresa_id', $empresaId)
                    ->orderBy('nome', 'ASC')
                    ->findAll();
    }

    public function buscarPorEmpresa(int $produtoId, int $empresaId)
    {
        return $this->where('id', $produtoId)
                    ->where('empresa_id', $empresaId)
                    ->first();
    }

    public function totalProdutosEmpresa(int $empresaId)
    {
        return $this->where('empresa_id', $empresaId)
                    ->countAllResults();
    }

    public function produtosVencidos(int $empresaId)
    {
        return $this->where('empresa_id', $empresaId)
                    ->where('data_vencimento <', date('Y-m-d'))
                    ->findAll();
    }

    public function produtosVencendo(int $empresaId, int $dias = 30)
    {
        return $this->where('empresa_id', $empresaId)
                    ->where(
                        'data_vencimento <=',
                        date('Y-m-d', strtotime("+{$dias} days"))
                    )
                    ->findAll();
    }
}