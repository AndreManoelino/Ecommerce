<?php

namespace App\Controllers;

class MenuController extends BaseController
{
    public function index()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        return view('menuPadrao/menu');
    }
}