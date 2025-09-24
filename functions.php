<?php
header('Content-Type: application/json');
session_start();

// معلومات قاعدة البيانات
$servername = "localhost";
$username = " u3218362_jtvpD6B1Cn";
$password = "R3+cj8ZWTieRasBD^VW6pn12";
$dbname = "s3218362_db1758744291602";

// الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["error" => true, "msg" => "فشل الاتصال بقاعدة البيانات"]);
    exit;
}

// تسجيل الدخول
if (isset($_POST['login'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$user' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            echo json_encode(["Success" => true, "msg" => "تم تسجيل الدخول بنجاح ✅"]);
        } else {
            echo json_encode(["error" => true, "msg" => "كلمة المرور غير صحيحة ❌"]);
        }
    } else {
        echo json_encode(["error" => true, "msg" => "اسم المستخدم غير موجود ❌"]);
    }
}

// إنشاء حساب جديد
if (isset($_POST['register'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE username='$user' OR email='$email'");
    if ($check->num_rows > 0) {
        echo json_encode(["error" => true, "msg" => "المستخدم أو البريد موجود مسبقاً ❌"]);
        exit;
    }

    $sql = "INSERT INTO users (username, password, email) VALUES ('$user', '$pass', '$email')";
    if ($conn->query($sql)) {
        echo json_encode(["Success" => true, "msg" => "تم إنشاء الحساب بنجاح 🎉"]);
    } else {
        echo json_encode(["error" => true, "msg" => "حدث خطأ أثناء إنشاء الحساب ❌"]);
    }
}
?>
