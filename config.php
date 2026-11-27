<?php
$conn = mysqli_connect("localhost", "root", "", "supplies_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}