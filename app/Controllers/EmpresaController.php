<?php

namespace App\Controllers;

use App\Models\EmpresaModel;

class EmpresaController extends BaseController
{
    public function atualizarLogo($id)
    {
        $file = $this->request->getFile('logo');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Arquivo inválido');
        }

        $newName = $file->getRandomName();

        $file->move(FCPATH . 'uploads/logos', $newName);

        $empresaModel = new EmpresaModel();

        $empresaModel->update($id, [
            'logo' => $newName
        ]);

        // atualiza sessão
        session()->set('empresa_logo', $newName);

        return redirect()->to('/menu')->with('success', 'Logo atualizada com sucesso');
    }
}