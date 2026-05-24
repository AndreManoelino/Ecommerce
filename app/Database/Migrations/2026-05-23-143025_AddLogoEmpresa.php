<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLogoToEmpresas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('empresas', [
            'logo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('empresas', 'logo');
    }
}