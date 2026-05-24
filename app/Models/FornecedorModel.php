<?php

namespace App\Models;

use CodeIgniter\Model;

class FornecedorModel extends Model
{
    protected $table      = 'fornecedores';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'empresa_id',
        'nome',
        'email',
        'telefone',
        'cpf_cnpj',
        'tipo_fornecedor',
        'cep',
        'estado',
        'cidade',
        'bairro',
        'rua',
        'numero',
        'complemento',
        'ativo'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    public function listarPorEmpresa(int $empresaId)
    {
        return $this->where('empresa_id', $empresaId)
                    ->orderBy('nome', 'ASC')
                    ->findAll();
    }


    public function buscarPorIdEmpresa(int $id, int $empresaId)
    {
        return $this->where([
            'id' => $id,
            'empresa_id' => $empresaId
        ])->first();
    }


    public function existeCpfCnpj(string $cpfCnpj, int $empresaId): bool
    {
        return $this->where([
                'cpf_cnpj'   => $cpfCnpj,
                'empresa_id' => $empresaId
            ])->countAllResults() > 0;
    }


    public function ativar(int $id, int $empresaId): bool
    {
        return $this->where([
                'id' => $id,
                'empresa_id' => $empresaId
            ])->set(['ativo' => true])
              ->update();
    }

    public function desativar(int $id, int $empresaId): bool
    {
        return $this->where([
                'id' => $id,
                'empresa_id' => $empresaId
            ])->set(['ativo' => false])
              ->update();
    }
}