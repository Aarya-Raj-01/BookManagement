<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

   
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('books') ?>">
                Book Management System
            </a>
        </div>
    </nav>
<div class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm">

                    <div class="card-header bg-warning">
                        <h4 class="mb-0">Edit Book</h4>
                    </div>

                    <div class="card-body">

                        <form action="<?= base_url('update' . $book['id']) ?>" method="post">

                            <?= csrf_field() ?>

                            
                            <div class="mb-3">
                                <label class="form-label">Book Title</label>
                                <input type="text" name="title" class="form-control" value="<?= esc($book['title']) ?>" required>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label">Author</label>
                                <input type="text"
                                       name="author"
                                       class="form-control"
                                       value="<?= esc($book['author']) ?>"
                                       required>
                            </div>

                           
                            <div class="mb-3">
                                <label class="form-label">ISBN</label>
                                <input type="text"
                                       name="isbn"
                                       class="form-control"
                                       value="<?= esc($book['isbn']) ?>"
                                       required>
                            </div>

                           
                            <div class="mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number"
                                       name="price"
                                       class="form-control"
                                       value="<?= esc($book['price']) ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Published Year</label>
                                <input type="number"name="published_year" class="form-control"value="<?= esc($book['published_year']) ?>"min="1"required>
                            </div>

                            
                            <div class="d-flex justify-content-between">

                                <a href="<?= base_url('/') ?>" class="btn btn-secondary">
                                    Back
                                </a>

                                <button type="submit" class="btn btn-warning">
                                    Update Book
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
