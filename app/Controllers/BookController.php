<?php

namespace App\Controllers;
Use App\Models\BookModel;
class BookController extends BaseController
{
    

    public function index()
{
    $book = new BookModel();
    $data['books'] = $book->findAll();

    return view('indexView', $data);
}

    public function createB(){
        return view('create');
    }

    

    public function store()
{
    $rules = [
        'title' => 'required|regex_match[/^[a-zA-Z\s\p{P}\p{S}]+$/u]|max_length[255]',
        'author' => 'required|regex_match[/^[a-zA-Z\s\p{P}\p{S}]+$/u]|max_length[150]',
        'isbn' => 'required|regex_match[/^[0-9]{10}([0-9]{3})?$/]|is_unique[books.isbn]',
        'price' => 'required|numeric|greater_than[0]',
        'published_year' => 'required|greater_than_equal_to[' . 1965 . ']|less_than_equal_to[' . date('Y') . ']'
    ];

   if (!$this->validate($rules)) {
    return view('create', [
        'validation' => $this->validator,
        'formData' => $this->request->getPost()
    ]);
}

    $book = new BookModel();

    $data = [
        'title'          => $this->request->getPost('title'),
        'author'         => $this->request->getPost('author'),
        'isbn'           => $this->request->getPost('isbn'),
        'price'          => $this->request->getPost('price'),
        'published_year' => $this->request->getPost('published_year'),
    ];

    $book->save($data);

    return redirect()->to(base_url('/book'))->with('status', 'Added Successfully');
}
    public  function edit($id){
        $book = new BookModel();
        $data['book'] = $book->find($id);
        if(!$data['book']){
            return redirect()->to('/book');
        }

        return view('edit',$data);
    }
    public function update($id)
{
    $book = new BookModel();

    $rules = [
    'title'          => 'required|regex_match[/^[a-zA-Z\s\p{P}\p{S}]+$/u]|max_length[255]',
    'author'         => 'required|regex_match[/^[a-zA-Z\s\p{P}\p{S}]+$/u]|max_length[150]',
    'price'          => 'required|numeric|greater_than[0]',
    'published_year' => 'required|greater_than_equal_to[1965]|less_than_equal_to[' . date('Y') . ']',
];

            if (empty($id)) {
                $rules['isbn'] = 'required|regex_match[/^[0-9]{10}([0-9]{3})?$/]|is_unique[books.isbn]';
            }


            if (!$this->validate($rules)) {
                return view('edit', [
                    'book' => $book->find($id),
                    'validation' => $this->validator,
                    'formData' => $this->request->getPost()
                ]);
            }

    $data = [
        'title' => $this->request->getPost('title'),
        'author' => $this->request->getPost('author'),
        'isbn' => $this->request->getPost('isbn'),
        'price' => $this->request->getPost('price'),
        'published_year' => $this->request->getPost('published_year')
    ];

    $book->update($id, $data);

    return redirect()->to('/book')
        ->with('status', 'Book updated successfully!');
}

    public function delete($id)
    {
        $book = new BookModel();
        $book->delete($id);

        return redirect()->to('/')
            ->with('status', 'Book deleted successfully!');
    }

}