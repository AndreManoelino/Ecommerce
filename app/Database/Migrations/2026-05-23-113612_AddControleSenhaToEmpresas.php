<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddControleSenhaToEmpresas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('empresas', [

            'resetar_senha' => [
                'type'       => 'SMALLINT',
                'default'    => 1,
            ],

            'primeiro_acesso' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
            ],

            'ultimo_login' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],

        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('empresas', 'resetar_senha');
        $this->forge->dropColumn('empresas', 'primeiro_acesso');
        $this->forge->dropColumn('empresas', 'ultimo_login');
    }
}