<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpresaModel extends Model
{
    protected $table      = 'empresas';
    protected $primaryKey = 'id';

    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $protectFields = true;

    protected $allowedFields = [
        'nome_empresa',
        'nome_responsavel',
        'tipo_documento',
        'documento',
        'email',
        'senha_hash',
        'telefone',
        'cep',
        'estado',
        'cidade',
        'bairro',
        'rua',
        'numero',
        'complemento',
        'ativo',
        'resetar_senha',
        'primeiro_acesso',
        'ultimo_login',
        'senha_padrao',
        'logo'
    ];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';



    public function buscarPorId(int $id): ?array
    {
        return $this->find($id);
    }

    public function buscarPorDocumento(string $documento): ?array
    {
        return $this->where('documento', somenteNumeros($documento))->first();
    }

    public function buscarPorEmail(string $email): ?array
    {
        return $this->where('email', normalizarEmail($email))->first();
    }

    public function buscarLogin(string $email): ?array
    {
        return $this->where([
            'email' => normalizarEmail($email),
            'ativo' => true 
        ])->first();
    }

 

    public function emailExiste(string $email): bool
    {
        return $this->where('email', normalizarEmail($email))
                    ->countAllResults() > 0;
    }

    public function documentoExiste(string $documento): bool
    {
        return $this->where('documento', somenteNumeros($documento))
                    ->countAllResults() > 0;
    }



    public function listarAtivas(): array
    {
        return $this->where('ativo', true)
                    ->orderBy('nome_empresa', 'ASC')
                    ->findAll();
    }

    public function listarTodas(): array
    {
        return $this->orderBy('nome_empresa', 'ASC')
                    ->findAll();
    }


    public function ativar(int $id): bool
    {
        return $this->update($id, ['ativo' => true]);
    }

    public function desativar(int $id): bool
    {
        return $this->update($id, ['ativo' => false]);
    }



    public function atualizarUltimoLogin(int $empresaId): bool
    {
        return $this->update($empresaId, [
            'ultimo_login' => date('Y-m-d H:i:s')
        ]);
    }



    public function marcarPrimeiroAcessoConcluido(int $empresaId): bool
    {
        return $this->update($empresaId, [
            'primeiro_acesso' => false
        ]);
    }

    public function alterarSenha(int $empresaId, string $novaSenhaHash): bool
    {
        return $this->update($empresaId, [
            'senha_padrao'   => 'Redefina@01',
            'senha_hash'      => $novaSenhaHash,
            'primeiro_acesso' => false,
            'resetar_senha'   => 1
        ]);
    }

    public function solicitarResetSenha(int $empresaId): bool
    {
        return $this->update($empresaId, [
            'resetar_senha' => 2
        ]);
    }
}