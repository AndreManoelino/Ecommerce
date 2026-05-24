<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFornecedores extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],


            'empresa_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],


            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],

            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],

            'telefone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],


            'cpf_cnpj' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],


            'tipo_fornecedor' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'PJ',
            ],

            'ativo' => [
                'type'    => 'BOOLEAN',
                'default' => true,
            ],


            'cep' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],

            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,
                'null'       => true,
            ],

            'cidade' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],

            'bairro' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],

            'rua' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],

            'numero' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],

            'complemento' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],

   
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);


        $this->forge->addKey('id', true);

     
        $this->forge->addKey('empresa_id');
        $this->forge->addKey('cpf_cnpj');

        // Relacionamento 
        $this->forge->addForeignKey(
            'empresa_id',
            'empresas',
            'id',
            'CASCADE',
            'CASCADE'
        );

        //  UNIQUE CPF/CNPJ POR EMPRESA (IMPORTANTE EM ERP)
        $this->forge->addUniqueKey(['empresa_id', 'cpf_cnpj']);

        $this->forge->createTable('fornecedores');
    }

    public function down()
    {
        $this->forge->dropTable('fornecedores');
    }
}