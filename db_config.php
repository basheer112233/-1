<?php
// إعدادات الاتصال بقاعدة البيانات
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // اسم المستخدم الافتراضي لـ MySQL في بيئة Sandbox
define('DB_PASSWORD', '');     // كلمة المرور الافتراضية لـ MySQL في بيئة Sandbox
define('DB_NAME', 'coastal_tourism');

// محاولة الاتصال بقاعدة البيانات MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// التحقق من الاتصال
if($link === false){
    die("خطأ في الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>
