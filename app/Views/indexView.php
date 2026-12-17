


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">

                
                    <?php
                    if(session()->getFlashData('status'))
                       echo "<h4>".session()->getFlashData('status')."</h4";
                    ?>

                    <div class="card">
                    <div class="card-header">
                        <h3>Available Books
                            <a href="<?= base_url('add-Book') ?>" class="btn btn-primary float-end">Add Book</a>
                        </h3>
                    </div>

                    <div class="card-body">
                        <table class="table table-borderd table-hover align-middle">
                            <thead class= "table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>ISBN</th>
                                    <th>Price</th>
                                    <th>Published_Year</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <?php if (!empty($book)): ?>
                                    <?php $i = 1; ?>
                                    
                                <?php foreach($book as $row) : ?>
                                   
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $row['title'] ?></td>
                                    <td><?= $row['author'] ?></td>
                                    <td><?= $row['isbn'] ?></td>
                                    <td><?= $row['price'] ?></td>
                                    <td><?= $row['published_year'] ?></td>
                                    
                                    <td>
                                        <a href="<?= base_url('books/edit/' . $book['id']) ?>"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                         <form action="<?= base_url('books/delete/' . $book['id']) ?>"
                                                  method="post"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this book?');" >

                                                <?= csrf_field() ?>

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>

                                            </form>
                                    </td>
                                </tr>

                                <?php endforeach; ?>
                                
                                <?php else : ?>

                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No books found. Click on Add New Book to get started.
                                    </td>
                                </tr>

                              <?php endif; ?>
                            </tbody>
                               
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>

</body>
</html>