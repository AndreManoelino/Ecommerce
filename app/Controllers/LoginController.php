<?php

namespace App\Controllers;

use App\Models\EmpresaModel;

class LoginController extends BaseController
{
    public function index()
    {
        return view('login/login');
    }

    public function autenticar()
    {
        helper(['documento', 'email', 'telefone', 'string']);

        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        if (empty($email) || empty($senha)) {
            return redirect()->back()->with('error', 'Preencha todos os campos');
        }

        if (!emailValido($email)) {
            return redirect()->back()->with('error', 'E-mail inválido');
        }

        $empresaModel = new EmpresaModel();

        $empresa = $empresaModel->buscarLogin($email);

        if (!$empresa) {
            return redirect()->back()->with('error', 'Empresa não encontrada ou inativa');
        }

        $senhaPadrao = 'Redefina@01';
        $senhaValida = false;

        if (!empty($empresa['senha_hash']) && password_verify($senha, $empresa['senha_hash'])) {
            $senhaValida = true;
        }

        if ($senha === $senhaPadrao && empty($empresa['senha_hash'])) {
            $senhaValida = true;
        }

        if (!$senhaValida) {
            return redirect()->back()->with('error', 'Senha incorreta');
        }

        $empresaModel->atualizarUltimoLogin($empresa['id']);

        $primeiroAcesso = filter_var($empresa['primeiro_acesso'], FILTER_VALIDATE_BOOLEAN);

        if ($primeiroAcesso) {
            return redirect()->to('/primeiro-acesso/' . $empresa['id']);
        }

        session()->set([
            'empresa_id'   => $empresa['id'],
            'empresa_nome' => $empresa['nome_empresa'],
            'empresa_logo' => $empresa['logo'],
            'logado'       => true
        ]);

        return redirect()->to('/menu');
    }
    public function primeiroAcesso($id)
    {
        return view('login/primeiro_acesso', ['id' => $id]);
    }

    public function salvarPrimeiroAcesso($id)
    {
        $novaSenha = $this->request->getPost('senha');

        if (empty($novaSenha)) {
            return redirect()->back()->with('error', 'Digite a nova senha');
        }

        $empresaModel = new \App\Models\EmpresaModel();

        $empresaModel->update($id, [
            'senha_hash'      => password_hash($novaSenha, PASSWORD_DEFAULT),
            'senha_padrao'    => null,
            'primeiro_acesso' => false   
        ]);

        return redirect()->to('/menu');
    }
    
    public function atualizarLogo($id)
    {
        $file = $this->request->getFile('logo');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'Arquivo inválido');
        }

        $newName = $file->getRandomName();

        $file->move('uploads/logos', $newName);

        $empresaModel = new \App\Models\EmpresaModel();

        $empresaModel->update($id, [
            'logo' => $newName
        ]);

        // atualiza session
        session()->set('empresa_logo', $newName);

        return redirect()->to('/menu');
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}