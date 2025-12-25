<?php
include 'db_connect.php';
session_start(); // لبدء جلسة المستخدم

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // التحقق من كلمة السر المشفرة
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            
            header("Location: index.php"); // التحويل للصفحة الرئيسية عند النجاح
            exit();
        } else {
            echo "كلمة السر غير صحيحة";
        }
    } else {
        echo "هذا البريد الإلكتروني غير مسجل";
    }
}
?>