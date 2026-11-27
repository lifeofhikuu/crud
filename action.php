<?php
include "config.php";

if (isset($_POST['add'])) {
    $name = $_POST['supply_name'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];

    if (!is_numeric($quantity) || $quantity < 0) {
        http_response_code(400);
        exit('Quantity must be zero or greater.');
    }

    mysqli_query($conn, "INSERT INTO supplies (supply_name, quantity, category) VALUES ('$name', '$quantity', '$category')");
    header("Location: index.php");
    exit;
}
if (isset($_POST['update'])) {
    $id = $_GET['id'];
    $name = $_POST['supply_name'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];

    if (!is_numeric($quantity) || $quantity < 0) {
        http_response_code(400);
        exit('Quantity must be zero or greater.');
    }

    mysqli_query($conn, "UPDATE supplies SET supply_name='$name', quantity='$quantity', category='$category' WHERE id=$id");
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM supplies WHERE id=$id");
    header("Location: index.php");
    exit;
}