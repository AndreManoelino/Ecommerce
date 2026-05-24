<?php

namespace App\Controllers;

use App\Models\RecebimentoModel;
use App\Models\RecebimentoProdutoModel;
use App\Models\FornecedorModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class RecebimentoController extends BaseController
{
    protected $recebimentoModel;
    protected $produtoModel;
    protected $fornecedorModel;

    public function __construct()
    {
        $this->recebimentoModel = new RecebimentoModel();
        $this->produtoModel = new RecebimentoProdutoModel();
        $this->fornecedorModel = new FornecedorModel();
    }

    public function index()
    {
        $empresaId = session()->get('empresa_id');

        $data['recebimentos'] =
            $this->recebimentoModel
                ->listarPorEmpresa($empresaId);

        $data['fornecedores'] =
            $this->fornecedorModel
                ->where('empresa_id', $empresaId)
                ->where('ativo', true)
                ->findAll();

        $data['page'] =
            view('recebimentos/recebimento', $data);

        return view('menuPadrao/menu', $data);
    }

    public function cadastrar()
    {
        $empresaId = session()->get('empresa_id');

        $dados = [

            'empresa_id' => $empresaId,

            'fornecedor_id' =>
                $this->request->getPost('fornecedor_id'),

            'numero_nota_fiscal' =>
                $this->request->getPost('numero_nota_fiscal'),

            'data_entrega' =>
                $this->request->getPost('data_entrega'),

            'observacoes' =>
                $this->request->getPost('observacoes'),

            'status' => 'ABERTO'
        ];

        $recebimentoId =
            $this->recebimentoModel->insert($dados);

        $produtos =
            $this->request->getPost('produto');

        $quantidades =
            $this->request->getPost('quantidade');

        $validades =
            $this->request->getPost('validade');

        if ($produtos) {

            foreach ($produtos as $key => $produto) {

                if (empty(trim($produto))) {
                    continue;
                }

                $this->produtoModel->insert([

                    'recebimento_id' => $recebimentoId,

                    'produto' => $produto,

                    'quantidade' =>
                        $quantidades[$key] ?? 0,

                    'data_validade' =>
                        $validades[$key] ?? null
                ]);
            }
        }

        return redirect()
            ->to('/recebimentos')
            ->with(
                'success',
                'Recebimento cadastrado com sucesso'
            );
    }

    public function editar($id)
    {
        $empresaId = session()->get('empresa_id');

        $recebimento =
            $this->recebimentoModel
                ->buscarPorId($id, $empresaId);

        if (!$recebimento) {

            return redirect()
                ->to('/recebimentos')
                ->with(
                    'error',
                    'Recebimento não encontrado'
                );
        }

        $data['editando'] = $recebimento;

        $data['produtos'] =
            $this->produtoModel
                ->buscarPorRecebimento($id);

        $data['recebimentos'] =
            $this->recebimentoModel
                ->listarPorEmpresa($empresaId);

        $data['fornecedores'] =
            $this->fornecedorModel
                ->where('empresa_id', $empresaId)
                ->where('ativo', true)
                ->findAll();

        $data['page'] =
            view('recebimentos/recebimento', $data);

        return view('menuPadrao/menu', $data);
    }

    public function atualizar($id)
    {
        $empresaId = session()->get('empresa_id');

        $this->recebimentoModel
            ->where('id', $id)
            ->where('empresa_id', $empresaId)
            ->set([

                'fornecedor_id' =>
                    $this->request->getPost('fornecedor_id'),

                'numero_nota_fiscal' =>
                    $this->request->getPost('numero_nota_fiscal'),

                'data_entrega' =>
                    $this->request->getPost('data_entrega'),

                'observacoes' =>
                    $this->request->getPost('observacoes')
            ])
            ->update();

        $this->produtoModel
            ->excluirPorRecebimento($id);

        $produtos =
            $this->request->getPost('produto');

        $quantidades =
            $this->request->getPost('quantidade');

        $validades =
            $this->request->getPost('validade');

        if ($produtos) {

            foreach ($produtos as $key => $produto) {

                if (empty(trim($produto))) {
                    continue;
                }

                $this->produtoModel->insert([

                    'recebimento_id' => $id,

                    'produto' => $produto,

                    'quantidade' =>
                        $quantidades[$key] ?? 0,

                    'data_validade' =>
                        $validades[$key] ?? null
                ]);
            }
        }

        return redirect()
            ->to('/recebimentos')
            ->with(
                'success',
                'Recebimento atualizado'
            );
    }

    public function excluir($id)
    {
        $empresaId = session()->get('empresa_id');

        $recebimento =
            $this->recebimentoModel
                ->buscarPorId($id, $empresaId);

        if (!$recebimento) {

            return redirect()
                ->to('/recebimentos')
                ->with(
                    'error',
                    'Recebimento não encontrado'
                );
        }

        $this->produtoModel
            ->excluirPorRecebimento($id);

        $this->recebimentoModel
            ->excluirRecebimento(
                $id,
                $empresaId
            );

        return redirect()
            ->to('/recebimentos')
            ->with(
                'success',
                'Recebimento removido'
            );
    }

    public function visualizar($id)
    {
        $empresaId = session()->get('empresa_id');

        $recebimento =
            $this->recebimentoModel
                ->buscarPorId($id, $empresaId);

        if (!$recebimento) {

            return redirect()
                ->to('/recebimentos')
                ->with(
                    'error',
                    'Recebimento não encontrado'
                );
        }

        $data['recebimento'] = $recebimento;

        $data['produtos'] =
            $this->produtoModel
                ->buscarPorRecebimento($id);

        $data['page'] =
            view(
                'recebimentos/detalhes',
                $data
            );

        return view(
            'menuPadrao/menu',
            $data
        );
    }

    public function gerarTermo($id)
    {
        $empresaId = session()->get('empresa_id');

        $recebimento =
            $this->recebimentoModel
                ->buscarPorId($id, $empresaId);

        if (!$recebimento) {

            return redirect()
                ->to('/recebimentos')
                ->with(
                    'error',
                    'Recebimento não encontrado'
                );
        }

        $data['recebimento'] = $recebimento;

        $data['produtos'] =
            $this->produtoModel
                ->buscarPorRecebimento($id);

        $data['page'] =
            view(
                'recebimentos/termo_recebimento',
                $data
            );

        return view(
            'menuPadrao/menu',
            $data
        );
    }
    public function confirmarAssinatura($id)
    {
        $empresaId = session()->get('empresa_id');

        $this->recebimentoModel
            ->where('id', $id)
            ->where('empresa_id', $empresaId)
            ->set([
                'status' => 'ASSINADO',
                'termo_assinado' => 1,
                'data_assinatura' => date('Y-m-d H:i:s')
            ])
            ->update();

        return redirect()
            ->to('/recebimentos/termo/'.$id)
            ->with(
                'success',
                'Termo assinado com sucesso.'
            );
    }

    public function uploadTermoAssinado($id)
    {
        return redirect()
            ->to('/recebimentos')
            ->with(
                'success',
                'Upload do termo será implementado na próxima etapa'
            );
    }
    public function pdf($id)
    {
        $empresaId = session()->get('empresa_id');

        $recebimento =
            $this->recebimentoModel
                ->buscarPorId($id, $empresaId);

        if (!$recebimento) {

            return redirect()
                ->to('/recebimentos')
                ->with(
                    'error',
                    'Recebimento não encontrado'
                );
        }

        $data['recebimento'] = $recebimento;

        $data['produtos'] =
            $this->produtoModel
                ->buscarPorRecebimento($id);

        $html = view(
            'recebimentos/termo_pdf',
            $data
        );

        $options = new Options();

        $options->set(
            'isRemoteEnabled',
            true
        );

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);

        $dompdf->setPaper(
            'A4',
            'portrait'
        );

        $dompdf->render();

        $dompdf->stream(
            'TERMO_RECEBIMENTO_'.$id.'.pdf',
            [
                'Attachment' => true
            ]
        );

        exit;
    }
}