<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddResponsavelSenhaToEmpresas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('empresas', [

            'nome_responsavel' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],

            'senha_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],

        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('empresas', 'nome_responsavel');
        $this->forge->dropColumn('empresas', 'senha_hash');
    }
}