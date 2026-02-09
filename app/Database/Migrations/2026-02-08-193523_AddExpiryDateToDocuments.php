<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddExpiryDateToDocuments extends Migration
{
    public function up()
    {
        $fields = [
            'expiry_date' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'description',
            ],
        ];
        $this->forge->addColumn('documents', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('documents', 'expiry_date');
    }
}
