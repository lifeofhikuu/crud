<?php
include "config.php";

$query = $conn->query("SELECT * FROM supplies");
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
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Supply List</h1>
            <a href="add.php" class="btn btn-primary">Add Supply</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Supply Name</th>
                        <th>Quantity</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
            <?php while ($row = $query->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['supply_name']; ?></td>
                    <td>
                        <?php echo $row['quantity']; ?>
                        <?php if ($row['quantity'] <= 5) { ?>
                            <span class="d-inline-block rounded-circle bg-danger align-middle" style="width: 12px; height: 12px;" role="img" aria-label="Low on supply" title="Low on supply"></span>
                        <?php } ?>
                    </td>
                    <td><?php echo $row['category']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="action.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this supply?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>