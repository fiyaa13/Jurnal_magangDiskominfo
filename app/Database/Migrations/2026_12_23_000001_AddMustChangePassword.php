<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * users.must_change_password
 *   1 = password baru saja direset admin; pengguna wajib menggantinya saat login.
 *   0 = normal (semua akun yang sudah ada).
 *
 * Jalankan: php spark migrate
 */
class AddMustChangePassword extends Migration
{
    /**
     * @var \CodeIgniter\Database\BaseConnection
     */
    protected $db;

    public function up()
    {
        if (! $this->db->fieldExists('must_change_password', 'users')) {
            $this->forge->addColumn('users', [
                'must_change_password' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => false,
                    'default'    => 0,
                    'after'      => 'is_verified',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('must_change_password', 'users')) {
            $this->forge->dropColumn('users', 'must_change_password');
        }
    }
}
