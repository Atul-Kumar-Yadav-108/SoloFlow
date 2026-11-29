<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class AddUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'email' => [
                'type' => 'VARCHAR',
                'null' => false,
                'constraint' => '60',
            ],
            'password' => [
                'type' => 'VARCHAR',
                'null' => false,
                'constraint' => '255',
            ],
            'org_password' => [
                'type' => 'VARCHAR',
                'null' => false,
                'constraint' => '60',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['0','1'],
                'default' => '1',
                'null' => false,
                'comment' => '0=>inactive, 1=active'
            ],
            'is_deleted' => [
                'type' => 'ENUM',
                'constraint' => ['0','1'],
                'default' => '0',
                'null' => false,
                'comment' => '0=>not deleted, 1=deleted'
            ],
            'created_on' => [
                'type'    => 'DATETIME',
                'null'    => true,
                'default' => null,
            ],
            'updated_on' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tbl_users');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_users');
    }
}
