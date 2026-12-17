
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>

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

   
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <div class="card shadow border-0">

                    <div class="card-header text-center py-3" style="background-color: #1f4d43;">
                       <h4 class="mb-1 text-white">Add New Book</h4>
                        <small class="text-white">Enter your book details</small>
                    </div>

                    <div class="card-body p-4">

                        <form action="<?= base_url('save') ?>" method="post">

                            <?= csrf_field() ?>

                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Book Title</label>

                                <input type="text" name="title"
                                    class="form-control <?= isset($validation) && $validation->hasError('title') ? 'is-invalid' : '' ?>"
                                    value="<?= esc(old('title', $formData['title'] ?? '')) ?>"
                                    placeholder="Enter book title">

                                <?php if (isset($validation) && $validation->hasError('title')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('title') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                           
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Author</label>

                                <input type="text" name="author"
                                    class="form-control <?= isset($validation) && $validation->hasError('author') ? 'is-invalid' : '' ?>"
                                    value="<?= esc(old('author', $formData['author'] ?? '')) ?>"
                                    placeholder="Enter author name">

                                <?php if (isset($validation) && $validation->hasError('author')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('author') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">ISBN</label>

                                <input type="text" name="isbn"
                                    class="form-control <?= isset($validation) && $validation->hasError('isbn') ? 'is-invalid' : '' ?>"
                                    value="<?= esc(old('isbn', $formData['isbn'] ?? '')) ?>"
                                    placeholder="Enter 10 or 13 digit ISBN"
                                    inputmode="numeric">

                                <?php if (isset($validation) && $validation->hasError('isbn')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('isbn') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Price (₹)</label>

                                <input type="number" name="price" step="0.01" min="0.01"
                                    class="form-control <?= isset($validation) && $validation->hasError('price') ? 'is-invalid' : '' ?>"
                                    value="<?= esc(old('price', $formData['price'] ?? '')) ?>"
                                    placeholder="Enter book price">

                                <?php if (isset($validation) && $validation->hasError('price')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('price') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                           
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Published Year</label>

                                <input type="number" name="published_year"
                                    min="1000" max="<?= date('Y') ?>"
                                    class="form-control <?= isset($validation) && $validation->hasError('published_year') ? 'is-invalid' : '' ?>"
                                    value="<?= esc(old('published_year', $formData['published_year'] ?? '')) ?>"
                                    placeholder="Enter publication year">

                                <?php if (isset($validation) && $validation->hasError('published_year')): ?>
                                    <div class="text-danger small mt-1">
                                        <?= $validation->getError('published_year') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-2">
                                    Save Book
                                </button>

                                <a href="<?= base_url('book') ?>" class="btn btn-outline-secondary">
                                    Cancel
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
