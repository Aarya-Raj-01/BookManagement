


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">
    <style>
       .flash-container {
          position: fixed;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          z-index: 9999;
          width: 90%;
          max-width: 400px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold mx-auto" href="<?= base_url('book') ?>">
            Book Management System
        </a>
    </div>
</nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">

               
               <div class="flash-container">

    <?php if (session()->getFlashdata('status')): ?>
        <div class="alert alert-success text-center" id="flash">
            <?= esc(session()->getFlashdata('status')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center" id="flash">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

</div>

<script>
setTimeout(function() {
    let message = document.getElementById('flash');

    if (message) {
        message.remove();
    }
}, 3000);
</script>

                    <div class="card">
                    <div class="card-header">
                        <h3>Available Books
                            <a href="<?= base_url('add-Book') ?>" class="btn btn-primary float-end">Add Book</a>
                        </h3>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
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
                                 <?php if (!empty($books)): ?>
                                    <?php $i = 1; ?>

                                <?php foreach ($books as $row) : ?>

                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($row['title']) ?></td>
                                    <td><?= esc($row['author']) ?></td>
                                    <td><?= esc($row['isbn']) ?></td>
                                    <td><?= esc($row['price']) ?></td>
                                    <td><?= esc($row['published_year']) ?></td>

                                    <td>
                                        <a href="<?= base_url('books/edit/' . $row['id']) ?>"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                         <form action="<?= base_url('books/delete/' . $row['id']) ?>"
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
                          <tfooter>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>

</body>
</html>
