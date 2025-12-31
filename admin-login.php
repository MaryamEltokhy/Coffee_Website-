<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // فحص الباسوورد مع طباعة النتيجة إذا فشل
        if ($pass == $row['password']) {
            $_SESSION['admin'] = $user;
            header("Location: admin-dashboard.php");
            exit();
        } else {
            // هذا السطر سيخبرك إذا كان الباسوورد المدخل لا يطابق الهاش المخزن
            die("Password verification failed. Hashed in DB: " . $row['password']);
        }
    } else {
        die("Username not found in database.");
    }
}
?>