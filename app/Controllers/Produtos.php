<?php

namespace App\Controllers;

use App\Models\ProdutoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produtos extends BaseController
{
    protected ProdutoModel $produtoModel;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
    }

    public function index()
    {
        $empresaId = session()->get('empresa_id');

        $page = view('produtos/index', [
            'produtos' => $this->produtoModel->listarPorEmpresa($empresaId)
        ]);

        return view('menuPadrao/menu', [
            'titulo' => 'Produtos',
            'page'   => $page
        ]);
    }

    public function novo()
    {
        $page = view('produtos/novo');

        return view('menuPadrao/menu', [
            'titulo' => 'Novo Produto',
            'page'   => $page
        ]);
    }

    public function salvar()
    {
        $empresaId = session()->get('empresa_id');

        $dados = [
            'empresa_id'      => $empresaId,
            'nome'            => $this->request->getPost('nome'),
            'modelo'          => $this->request->getPost('modelo'),
            'descricao'       => $this->request->getPost('descricao'),
            'data_vencimento' => $this->request->getPost('data_vencimento'),

            'foto_1' => $this->uploadFoto('foto_1', $empresaId),
            'foto_2' => $this->uploadFoto('foto_2', $empresaId),
            'foto_3' => $this->uploadFoto('foto_3', $empresaId),
            'foto_4' => $this->uploadFoto('foto_4', $empresaId),
            'foto_5' => $this->uploadFoto('foto_5', $empresaId),
        ];

        $this->produtoModel->insert($dados);

        return redirect()->to('/produtos')
            ->with('success', 'Produto cadastrado com sucesso.');
    }

    public function editar($id)
    {
        $empresaId = session()->get('empresa_id');

        $produto = $this->produtoModel->buscarPorEmpresa($id, $empresaId);

        if (!$produto) {
            throw PageNotFoundException::forPageNotFound();
        }

        $page = view('produtos/editar', [
            'produto' => $produto
        ]);

        return view('menuPadrao/menu', [
            'titulo' => 'Editar Produto',
            'page'   => $page
        ]);
    }

    public function atualizar($id)
    {
        $empresaId = session()->get('empresa_id');

        $produto = $this->produtoModel->buscarPorEmpresa($id, $empresaId);

        if (!$produto) {
            return redirect()->to('/produtos');
        }

        $dados = [
            'nome'            => $this->request->getPost('nome'),
            'modelo'          => $this->request->getPost('modelo'),
            'descricao'       => $this->request->getPost('descricao'),
            'data_vencimento' => $this->request->getPost('data_vencimento'),
        ];

        for ($i = 1; $i <= 5; $i++) {

            $foto = $this->uploadFoto('foto_' . $i, $empresaId);

            if ($foto) {
                $dados['foto_' . $i] = $foto;
            }
        }

        $this->produtoModel->update($id, $dados);

        return redirect()->to('/produtos')
            ->with('success', 'Produto atualizado com sucesso.');
    }

    public function excluir($id)
    {
        $empresaId = session()->get('empresa_id');

        $produto = $this->produtoModel->buscarPorEmpresa($id, $empresaId);

        if (!$produto) {
            return redirect()->to('/produtos');
        }

        $this->produtoModel->delete($id);

        return redirect()->to('/produtos')
            ->with('success', 'Produto removido com sucesso.');
    }

    private function uploadFoto($campo, $empresaId)
    {
        $arquivo = $this->request->getFile($campo);

        if (!$arquivo || !$arquivo->isValid() || $arquivo->hasMoved()) {
            return null;
        }

        $diretorio = FCPATH . 'uploads/produtos/' . $empresaId;

        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0775, true);
        }

        $nomeArquivo = $arquivo->getRandomName();

        $arquivo->move($diretorio, $nomeArquivo);

        return $nomeArquivo;
    }
}
