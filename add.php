<!DOCTYPE html>
<html lang="en">
s
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Office Supplies Manager</title>
</head>

<body>

    <div class="container">
        <form method="POST" action="action.php">
            <h1>Add Supply</h1>
            <input type="text" name="supply_name" placeholder="Input Supply Name" required>
            <input type="number" name="quantity" placeholder="Input Quantity" min="0" required>
            <input type="text" name="category" placeholder="Input Category" required>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary" name="add">Submit</button>
                 <a href="index.php" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>



</body>

</html>