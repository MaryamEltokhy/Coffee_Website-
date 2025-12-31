<?php
session_start();

// 1. حماية الصفحة: التأكد من أن المستخدم "أدمن"
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.html");
    exit();
}

// 2. الاتصال بقاعدة البيانات
include "db.php"; 

// 3. جلب الرسائل (استخدمنا id للترتيب لتجنب خطأ العمود غير الموجود)
$sql = "SELECT * FROM messages ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Coffee Shop</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #3b141c; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3b141c; color: white; }
        .logout { float: right; background: #f3961c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
        .delete-link { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .delete-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <a href="logout.php" class="logout">Logout</a>
    <h2>Welcome, Admin</h2>
    <p>Logged in as: <strong><?php echo $_SESSION['admin']; ?></strong></p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) { 
            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['message']) ?></td>
                    <td>
                        <a href="delete-message.php?id=<?= $row['id'] ?>" 
                           class="delete-link" 
                           onclick="return confirm('Are you sure you want to delete this message?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No messages found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>