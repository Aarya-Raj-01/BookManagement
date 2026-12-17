<?php

namespace App\Controllers;
Use App\Models\BookModel;
class BookController extends BaseController
{
    // public function index()
    // {
    //     $book = new BookModel();
    //     $data['book'] = $books->findAll();
    //     return view('indexView', $data);
    // }

    public function index()
{
    $book = new BookModel();
    $data['books'] = $book->findAll();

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
        $book->save($data);
        return redirect()->to(base_url('/book'))->with('status','Added Successfully');
    }
    public  function edit($id){
        $book = new BookModel();
        $data['books'] = $book->find($id);
        if(!$data['books']){
            return redirect()->to('/book');
        }

        return view('edit',$data);
    }
    public function update($id)
    {
        $book = new BookModel();

        $data = [
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            'isbn' => $this->request->getPost('isbn'),
            'price' => $this->request->getPost('price'),
            'published_year' => $this->request->getPost('published_year')
        ];

        $book->update($id, $data);

        return redirect()->to('/')
            ->with('success', 'Book updated successfully!');
    }

    public function delete($id)
    {
        $book = new BookModel();
        $book->delete($id);

        return redirect()->to('/')
            ->with('success', 'Book deleted successfully!');
    }

}