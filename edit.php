<?php
include "config.php";
$id = $_GET['id'];

$query = $conn->query("SELECT * FROM supplies WHERE id=$id");
$user = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Office Supplies Manager</title>
</head>

<body>

    <div class="container">
        <form method="POST" action="action.php?id=<?= $id ?>">
            <h1>Edit Supply</h1>
            <input type="text" name="supply_name" placeholder="Input Supply Name" value="<?= $user['supply_name'] ?>" required>
            <input type="number" name="quantity" placeholder="Input Quantity" value="<?= $user['quantity'] ?>" required>
            <input type="text" name="category" placeholder="Input Category" value="<?= $user['category'] ?>" required>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary" name="update">Update</button>
                <a href="index.php" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</body>

</html>