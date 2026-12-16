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
            "auto-increment"=>true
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
            "null"=> false
        ],
        "price"=>[
            "type"=> "DECIMAL",
            "constraint"=>(10.2),
            "null"=> false
        ],
        "published_year"=>[
            "type"=> "INT",
            "null"=> false
        ],
        "created_at datetime default current_timestamp",
        "updated_at datetime default current_timestamp"
       ]);

        $this->forge->addPrimaryKey('id',true);
        $this->forge->createTable("Books");
    }

    public function down()
    {
        //
    }
}
