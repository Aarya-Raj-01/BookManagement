<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Book extends Migration
{
    public function up()
    {
       $this->forge->addField([
        "id"=>[
            "type"=>"INT",
            "auto-increment"=> true;
        ],
        "title"=>[
            "type"=> "VARCHAR",
            "constraint"=>255,
        ],
        "author"=>[
            "type"=> "VARCHAR",
            "constraint"=>150,
        ],
        "isbn"=>[
            "type"=> "VARCHAR",
            "constraint"=>50,
        ],
        "price",
        "published_year",
        "created_at",
        "updated_at"
       ])
    }

    public function down()
    {
        //
    }
}
