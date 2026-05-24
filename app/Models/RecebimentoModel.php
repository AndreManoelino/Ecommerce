<?php

namespace App\Models;

use CodeIgniter\Model;

class RecebimentoModel extends Model
{
    protected $table = 'recebimentos';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'empresa_id',
        'fornecedor_id',

        'numero_nota_fiscal',

        'data_entrega',

        'observacoes',

        'status',
        'termo_assinado',
        'data_assinatura'
    ];

    public function listarPorEmpresa($empresaId)
    {
        return $this->db
            ->table('recebimentos r')
            ->select('
                r.*,
                f.nome as fornecedor_nome
            ')
            ->join(
                'fornecedores f',
                'f.id = r.fornecedor_id'
            )
            ->where('r.empresa_id', $empresaId)
            ->orderBy('r.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function buscarPorId($id, $empresaId)
    {
        return $this->db
            ->table('recebimentos r')
            ->select('
                r.*,

                f.nome as fornecedor_nome,
                f.cpf_cnpj as fornecedor_cpf_cnpj,
                f.email as fornecedor_email,
                f.telefone as fornecedor_telefone,
                f.cep as fornecedor_cep,
                f.estado as fornecedor_estado,
                f.cidade as fornecedor_cidade,
                f.bairro as fornecedor_bairro,
                f.rua as fornecedor_rua,
                f.numero as fornecedor_numero,
                f.complemento as fornecedor_complemento,

                e.nome_empresa,
                e.nome_responsavel,
                e.documento,
                e.email as empresa_email,
                e.telefone as empresa_telefone,
                e.cep as empresa_cep,
                e.estado as empresa_estado,
                e.cidade as empresa_cidade,
                e.bairro as empresa_bairro,
                e.rua as empresa_rua,
                e.numero as empresa_numero,
                e.complemento as empresa_complemento,
                e.logo
            ')
            ->join(
                'fornecedores f',
                'f.id = r.fornecedor_id'
            )
            ->join(
                'empresas e',
                'e.id = r.empresa_id'
            )
            ->where('r.id', $id)
            ->where('r.empresa_id', $empresaId)
            ->get()
            ->getRowArray();
    }

    public function cadastrar(array $dados)
    {
        return $this->insert($dados);
    }

    public function atualizarRecebimento($id, $empresaId, array $dados)
    {
        return $this
            ->where('id', $id)
            ->where('empresa_id', $empresaId)
            ->set($dados)
            ->update();
    }

    public function excluirRecebimento($id, $empresaId)
    {
        return $this
            ->where('id', $id)
            ->where('empresa_id', $empresaId)
            ->delete();
    }
}