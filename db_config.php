<?php
$host = 'mysql-30d2914f-fadikhlifat4-9e6a.e.aivencloud.com';
$port = 19375;
$user = 'avnadmin';
$pass = 'AVNS_NhXxyEejNLSwaNjxmgP';
$dbname = 'student_internship_db';

// الإتصال بقاعدة البيانات
$conn = mysqli_connect($host, $user, $pass, $dbname, $port);

// تفعيل اللغة العربية
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die(" :فشل الاتصال" . mysqli_connect_error());
}
?>