<?php

namespace App\Controllers;
Use App\Models\BookModel;
use App\View\create;
class BookController extends BaseController
{
    public function index()
    {
        $book = new BookModel();
        $data['book'] = $book->findAll();
        return view('indexView', $data);
    }

    public function createB(){
        return view('create');
    }

    public function store(){
        $book = new BookModel();
        $data =[
            'title'=>$this->request->getPost('title'),
            'author'=>$this->request->getPost('author'),
            'isbn'=>$this->request->getPost('isbn'),
            'price'=>$this->request->getPost('price'),
            'published_year'=>$this->request->getPost('published_year'),
        ];
        $book->insert($data);
        return redirect()->to('/book');
    }
}