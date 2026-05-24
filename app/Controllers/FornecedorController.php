<?php

namespace App\Controllers;

use App\Models\FornecedorModel;

class FornecedorController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new FornecedorModel();

        helper([
            'documento',
            'email',
            'endereco',
            'telefone',
            'string'
        ]);
    }


    public function index()
    {
        $empresaId = session()->get('empresa_id');

        $data['fornecedores'] = $this->model
            ->where('empresa_id', $empresaId)
            ->where('ativo', true)
            ->findAll();

        $data['page'] = view('fornecedores/fornecedor', $data);

        return view('menuPadrao/menu', $data);
    }

    public function store()
    {
        try {

            $empresaId = session()->get('empresa_id');

            $documento = somenteNumeros(
                $this->request->getPost('cpf_cnpj')
            );

            if (! documentoValido($documento)) {
                return redirect()->back()
                    ->with('error', 'CPF/CNPJ inválido');
            }

            $data = [
                'empresa_id'      => $empresaId,
                'nome'            => $this->request->getPost('nome'),
                'email'           => normalizarEmail($this->request->getPost('email')),
                'telefone'        => somenteNumeros($this->request->getPost('telefone')),
                'cpf_cnpj'        => $documento,
                'tipo_fornecedor' => tipoDocumento($documento),

                'cep'             => cepSomenteNumeros($this->request->getPost('cep')),
                'estado'          => normalizarUf($this->request->getPost('estado')),
                'cidade'          => $this->request->getPost('cidade'),
                'bairro'          => $this->request->getPost('bairro'),
                'rua'             => $this->request->getPost('rua'),
                'numero'          => $this->request->getPost('numero'),
                'complemento'     => $this->request->getPost('complemento'),

                'ativo'           => true
            ];

            $fornecedorExistente = $this->model
                ->where('empresa_id', $empresaId)
                ->where('cpf_cnpj', $documento)
                ->first();

            if ($fornecedorExistente) {

                if (!$fornecedorExistente['ativo']) {

                    $this->model->update(
                        $fornecedorExistente['id'],
                        array_merge($data, [
                            'ativo' => true
                        ])
                    );

                    return redirect()->to('/fornecedores')
                        ->with(
                            'success',
                            'Fornecedor reativado com sucesso.'
                        );
                }

                return redirect()->back()
                    ->with(
                        'error',
                        'Já existe um fornecedor cadastrado com este CPF/CNPJ.'
                    );
            }

            $this->model->insert($data);

            return redirect()->to('/fornecedores')
                ->with('success', 'Fornecedor cadastrado com sucesso.');

        } catch (\Throwable $e) {

            log_message('error', $e->getMessage());

            return redirect()->back()
                ->with(
                    'error',
                    'Não foi possível cadastrar o fornecedor. Verifique os dados informados.'
                );
        }
    }

    public function update($id)
    {
        $empresaId = session()->get('empresa_id');

        $data = [
            'nome'        => $this->request->getPost('nome'),
            'email'       => normalizarEmail($this->request->getPost('email')),
            'telefone'    => somenteNumeros($this->request->getPost('telefone')),
            'cep'         => cepSomenteNumeros($this->request->getPost('cep')),
            'estado'      => normalizarUf($this->request->getPost('estado')),
            'cidade'      => $this->request->getPost('cidade'),
            'bairro'      => $this->request->getPost('bairro'),
            'rua'         => $this->request->getPost('rua'),
            'numero'      => $this->request->getPost('numero'),
            'complemento' => $this->request->getPost('complemento'),
        ];

        $this->model
            ->where('id', $id)
            ->where('empresa_id', $empresaId)
            ->set($data)
            ->update();

        return redirect()->to('/fornecedores')
            ->with('success', 'Fornecedor atualizado');
    }


    public function delete($id)
    {
        $empresaId = session()->get('empresa_id');

        $this->model
            ->where('id', $id)
            ->where('empresa_id', $empresaId)
            ->set(['ativo' => false])
            ->update();

        return redirect()->to('/fornecedores')
            ->with('success', 'Fornecedor desativado');
    }

    public function edit($id)
	{
	    $empresaId = session()->get('empresa_id');

	    $fornecedor = $this->model
	        ->where('id', $id)
	        ->where('empresa_id', $empresaId)
	        ->first();

	    if (!$fornecedor) {
	        return redirect()->to('/fornecedores')
	            ->with('error', 'Fornecedor não encontrado');
	    }

	    $data['fornecedores'] = $this->model
	        ->where('empresa_id', $empresaId)
	        ->where('ativo', true)
	        ->findAll();

	    $data['editando'] = $fornecedor;

	    $data['page'] = view('fornecedores/fornecedor', $data);

	    return view('menuPadrao/menu', $data);
	}
}