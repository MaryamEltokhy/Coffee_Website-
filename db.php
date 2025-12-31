<?php
$conn = mysqli_connect("localhost", "root", "", "coffee_shop");

if (!$conn) {
    die("Database connection failed");
}