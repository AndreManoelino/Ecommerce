<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecebimentos extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'empresa_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],

            'fornecedor_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],

            'numero_nota_fiscal' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],

            'data_entrega' => [
                'type' => 'DATE',
            ],

            'observacoes' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'ABERTO',
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->addKey('empresa_id');
        $this->forge->addKey('fornecedor_id');
        $this->forge->addKey('numero_nota_fiscal');

        $this->forge->addForeignKey(
            'empresa_id',
            'empresas',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'fornecedor_id',
            'fornecedores',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('recebimentos');
    }

    public function down()
    {
        $this->forge->dropTable('recebimentos');
    }
}