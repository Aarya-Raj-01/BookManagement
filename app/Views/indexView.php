<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book managment System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
     <div class="d-inline p-2 bg-primary text-white">Add Books</div>
     <div class ="container"> 
        <div class =  "row">
            <div class="col-md-12">
                <div class="card">
                <div class="card-header">
                    <h3> Available Books</h3></div>
                    <div class="class-body"></div>
                </div>
            </div>  
</div>
</div>
</div>
</body>
</html> -->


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
                        <h3>Available Books
                            <a href="<?= base_url('add-Book') ?>" class="btn btn-primary float-end">Add Employees</a>
                        </h3>
                    </div>

                    <div class="card-body">
                        <table class="table table-borederd">
                            <thead>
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
                                <?php foreach($book as $row) : ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['title'] ?></td>
                                    <td><?= $row['author'] ?></td>
                                    <td><?= $row['isbn'] ?></td>
                                    <td><?= $row['price'] ?></td>
                                    <td><?= $row['published_year'] ?></td>
                                    <td><?= $row['action'] ?></td>
                                    <td>
                                        <a href="" class= "btn btn-sucess btn-sm">Edit</a>
                                        <a href="" class= "btn btn-danger btn-sm">
                                </tr>
                            </tbody>
                               <?php endforeach; ?>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>

</body>
</html>
