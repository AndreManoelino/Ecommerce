<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecebimentoProdutos extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'recebimento_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],

            'produto' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],

            'quantidade' => [
                'type' => 'INT',
            ],

            'data_validade' => [
                'type' => 'DATE',
                'null' => true,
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

        $this->forge->addKey('recebimento_id');

        $this->forge->addForeignKey(
            'recebimento_id',
            'recebimentos',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('recebimento_produtos');
    }

    public function down()
    {
        $this->forge->dropTable('recebimento_produtos');
    }
}