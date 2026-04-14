<?php
include 'db_config.php';
session_start(); // عشان يبلش الجلسة للمستخدم

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // البحث في جدول الطلاب
    $sql = "SELECT * FROM students WHERE email = '$email' AND password = '$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // إذا البيانات صحيحة بخزنها في الجلسة
        $user = mysqli_fetch_assoc($result);
        $_SESSION['student_id']   = $user['student_id'];
        $_SESSION['student_name'] = $user['full_name'];

        // توجيه لصفحة الـ Dashboard
        header("Location: student-dashboard.html");
    } else {
        // إذا البيانات غلط
        echo "<script>
                alert('البريد الإلكتروني أو كلمة المرور غير صحيحة');
                window.location.href='sign-in.html';
              </script>";
    }
}
?>