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

                <div class="card">
                    <div class="card-header">
                        <h3>Add Book
                            <a href="<?= base_url('book') ?>" class="btn btn-danger float-end">Back</a>
                        </h3>
                    </div>

                    <div class="card-body">

                      <form action="<?= base_url('save')?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Title</label>
                                    <input type="text" name ="title" class="form control" placeholder="Title of the Book" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Author</label>
                                    <input type="text" name="author" class="form control" placeholder="Author of the book" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>ISBN</label>
                                    <input type="text" name = "isbn" class="form control" placeholder="Enter the isbn number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Price</label>
                                    <input type="number" name ="price" class="form control" placeholder="Enter the price of book" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Year of publication</label>
                                    <input type="number" name="published_year" class="form control" placeholder="Enter Year of Publication" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                   <button type ="submit" class= "btn btn-primary px-4">Save</button>
                                </div>
                            </div>
                            
                            </div>
                           
                        </div>
                     </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

</body>
</html>
