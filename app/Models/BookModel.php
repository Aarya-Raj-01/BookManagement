<?php
namespace app\Models;
use CodeIgniter\Model;
class BookModel extends Model{
     protected $table =  'books';
     protected $primaryKey = 'id';
     protected $allowedFields = [
        'id',
        'title',
        'author',
        'isbn',
        'price',
        'published_year',
        'created_at',
        'updated_at',
     ];
     protected $useTimestamps = true;
} 
?>