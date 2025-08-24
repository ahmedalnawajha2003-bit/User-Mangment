<?php
// داخل هذا الملف بنعمل كلاس اسمه Database
// هذا الكلاس وظيفته يعمل اتصال بقاعدة البيانات باستخدام MySQLi

// هاي الخصائص (المتغيرات) خاصة فقط داخل الكلاس
$dbserver = "localhost";         // عنوان السيرفر، وغالباً بيكون localhost
$dbusername = "root";          // اسم المستخدم لقاعدة البيانات (افتراضياً root في XAMPP)
$dbpassword = "";              // كلمة السر (غالباً بتكون فاضية في XAMPP)
$dbname = "user_management_db"; // اسم قاعدة البيانات

$connection = mysqli_connect($dbserver, $dbusername, $dbpassword, $dbname);                        // هذا المتغير العام راح نخزن فيه الاتصال



// هون بنتأكد إذا صار خطأ بالاتصال
if (!$connection) {
    // لو فيه مشكلة، بنوقف السكربت وبنطبع الخطأ
    die("Error connecting to DB");
}


?>