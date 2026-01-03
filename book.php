    <?php
// تضمين ملف إعدادات قاعدة البيانات
require_once "db_config.php";

// التحقق من أن الطلب هو POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من وجود جميع الحقول المطلوبة
    if (isset($_POST['destination_id']) && isset($_POST['user_name']) && isset($_POST['user_email']) && isset($_POST['booking_date'])) {
        
        // تنظيف البيانات المدخلة
        $destination_id = mysqli_real_escape_string($link, $_POST['destination_id']);
        $user_name = mysqli_real_escape_string($link, $_POST['user_name']);
        $user_email = mysqli_real_escape_string($link, $_POST['user_email']);
        $booking_date = mysqli_real_escape_string($link, $_POST['booking_date']);

        // إعداد استعلام الإدخال
        $sql = "INSERT INTO bookings (destination_id, user_name, user_email, booking_date) VALUES (?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            // ربط المتغيرات بالاستعلام كمعاملات
            mysqli_stmt_bind_param($stmt, "isss", $param_destination_id, $param_user_name, $param_user_email, $param_booking_date);
            
            // تعيين قيم المعاملات
            $param_destination_id = $destination_id;
            $param_user_name = $user_name;
            $param_user_email = $user_email;
            $param_booking_date = $booking_date;
            
            // محاولة تنفيذ الاستعلام
            if (mysqli_stmt_execute($stmt)) {
                // إعادة توجيه المستخدم إلى صفحة التأكيد أو الرئيسية
                echo "
                <!DOCTYPE html>
                <html lang='ar' dir='rtl'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>تأكيد الحجز</title>
                    <link rel='stylesheet' href='style.css'>
                    <style>
                        .message-box {
                            background-color: #d4edda;
                            color: #155724;
                            border: 1px solid #c3e6cb;
                            padding: 20px;
                            margin: 50px auto;
                            width: 80%;
                            max-width: 600px;
                            border-radius: 5px;
                            text-align: center;
                        }
                        .message-box a {
                            color: #155724;
                            text-decoration: underline;
                        }
                    </style>
                </head>
                <body>
                    <div class='message-box'>
                        <h2>تم الحجز بنجاح!</h2>
                        <p>شكراً لك، تم تسجيل حجزك للوجهة رقم: " . htmlspecialchars($destination_id) . ".</p>
                        <p>سنرسل لك تأكيداً على بريدك الإلكتروني: " . htmlspecialchars($user_email) . ".</p>
                        <p><a href='index.html'>العودة إلى الصفحة الرئيسية</a></p>
                    </div>
                </body>
                </html>
                ";
            } else {
                echo "خطأ! لم يتم تنفيذ الاستعلام: " . mysqli_error($link);
            }

            // إغلاق الاستعلام
            mysqli_stmt_close($stmt);
        }
    } else {
        echo "خطأ: يرجى ملء جميع الحقول المطلوبة.";
    }
    
    // إغلاق الاتصال
    mysqli_close($link);
} else {
    // إذا لم يكن الطلب POST، قم بإعادة التوجيه إلى الصفحة الرئيسية
    header("location: index.html");
    exit();
}
?>
