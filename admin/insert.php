<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

include('config.php');
// isset:// // يتحقق هل تم ارسال الفورم 
// upload:يتاكد ان اهذا الزر تم الضغط عليه
// يمنع الاخطاء اذاالصفحة تم فتحها بدون ارسال البيانات
if (isset($_POST['upload'])) {
    $NAME = $_POST['name'];//ياخذ قمية الحقل من الفورم ويخزنها في المتغير
    $PRICE = $_POST['price'];
    $IMAGE = $_FILES['image'];//يخزن مصفوفة الملف المرسلةالتي تحتوي معلومات عن الملف
    $image_location = $_FILES['image']['tmp_name'];//مسار الملف المؤقت
    $image_name = $_FILES['image']['name'];//اسم الملف الاصلي كما كان في جهاز المستخدم
    move_uploaded_file($image_location, 'images/' . $image_name);//هذه الدالة تتحققق من ان الملف الذي تم رفعه عبر البوست قبل التنفيذ
    $image_up = "images/" . $image_name;//يخزن المسار النهائي للصورة من اجل استخدامه في قاعدة البيانا
    $insert = "INSERT INTO  products (name, price ,image) VALUES ('$NAME','$PRICE','$image_up')";
    mysqli_query($conn, $insert);
    header('location: index.php');
}
?>