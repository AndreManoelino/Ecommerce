<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmpresas extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'nome_empresa' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],

            'tipo_documento' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'default'    => 'CNPJ',
            ],

            'documento' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],

            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],

            'telefone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],

            'cep' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],

            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,
            ],

            'cidade' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],

            'bairro' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],

            'rua' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],

            'numero' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],

            'complemento' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],

            'ativo' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
            ],

            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->addUniqueKey('documento', 'uk_empresas_documento');

        $this->forge->addUniqueKey('email', 'uk_empresas_email');

        $this->forge->createTable('empresas');
    }

    public function down()
    {
        $this->forge->dropTable('empresas');
    }
}