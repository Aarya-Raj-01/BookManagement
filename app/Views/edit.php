<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
</head>

<body class="bg-light">

   
    <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold mx-auto" href="<?= base_url('book') ?>">
            Book Management System
        </a>
    </div>
</nav>
<div class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm">

                     <div class="card-header text-center py-3" style="background-color: #1f4d43;">
                        <h4 class="mb-1 text-white">Edit Book</h4>
                    </div>

                    <div class="card-body">

                        <form action="<?= base_url('/books/update/' . $book['id']) ?>" method="post">

                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Book Title</label>
                                <input type="text" name="title"
                                    class="form-control <?= isset($validation) && $validation->hasError('title') ? 'is-invalid' : '' ?>"
                                    value="<?= esc($formData['title'] ?? $book['title']) ?>"
                                    required>

                                <?php if (isset($validation) && $validation->hasError('title')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('title') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label">Author</label>
                                <input type="text" name="author"
                                    class="form-control <?= isset($validation) && $validation->hasError('author') ? 'is-invalid' : '' ?>"
                                    value="<?= esc($formData['author'] ?? $book['author']) ?>"
                                    required>

                                <?php if (isset($validation) && $validation->hasError('author')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('author') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label">ISBN</label>
                                <input type="text" name="isbn"
                                    class="form-control <?= isset($validation) && $validation->hasError('isbn') ? 'is-invalid' : '' ?>"
                                    value="<?= esc($formData['isbn'] ?? $book['isbn']) ?>"
                                    required>

                                <?php if (isset($validation) && $validation->hasError('isbn')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('isbn') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" name="price"
                                    class="form-control <?= isset($validation) && $validation->hasError('price') ? 'is-invalid' : '' ?>"
                                    value="<?= esc($formData['price'] ?? $book['price']) ?>"
                                    required>

                                <?php if (isset($validation) && $validation->hasError('price')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('price') ?>
                                    </div>
                                <?php endif; ?>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Published Year</label>
                                <input type="number" name="published_year"
                                    class="form-control <?= isset($validation) && $validation->hasError('published_year') ? 'is-invalid' : '' ?>"
                                    value="<?= esc($formData['published_year'] ?? $book['published_year']) ?>"
                                    required>

                                <?php if (isset($validation) && $validation->hasError('published_year')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('published_year') ?>
                                    </div>
                                <?php endif; ?>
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
