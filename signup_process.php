<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من الفورم
    $name  = $_POST['fullname'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];
    $phone = $_POST['phone'];

    // هاظ بدخل البيانات كلها لجدول الطلاب في الداتا بيز
    $sql = "INSERT INTO students (full_name, email, password, phone_number) 
            VALUES ('$name', '$email', '$pass', '$phone')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('!تم إنشاء حساب الطالب بنجاح');
                window.location.href='sign-in.html';
              </script>";
    } else {
        echo " :خطأ في التسجيل" . mysqli_error($conn);
    }
}
?>