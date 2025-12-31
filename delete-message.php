<?php
session_start();
// التأكد من أن الذي يحذف هو الأدمن فقط
if (!isset($_SESSION['admin'])) {
    die("Unauthorized access");
}

include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // تحويل القيمة لرقم لزيادة الأمان

    // استخدام Prepared Statement لحماية قاعدة البيانات
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // العودة للوحة التحكم بعد الحذف بنجاح
        header("Location: admin-dashboard.php?msg=DeletedSuccessfully");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>