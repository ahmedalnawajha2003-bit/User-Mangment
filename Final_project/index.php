<?php
require '../config/database.php';
require '../classes/User.php';

// session_start(): هاي الدالة بتشغّل السيشن 
// يعني بتفتح "جلسة" للمستخدم عشان نخزن بياناته 
// وبتضل البيانات متاحة في كل صفحة طول ما المستخدم فاتح الموقع
session_start();

// في الفورم  "login" هون بنفحص إذا المستخدم كبس على زر اسمه 
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    User::login($connection, $email, $password);

}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #90caf9);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            background-color: #fff;
        }

        .form-control:focus {
            box-shadow: 0 0 5px rgba(37, 117, 252, 0.5);
            border-color: #2575fc;
        }

        .btn-primary {
            border-radius: 50px;
            padding: 10px;
            font-weight: bold;
        }
    </style>


</head>

<body>


    <div class="card" style="width: 400px;">
        <h3 class="text-center mb-4">Login</h3>

        <!-- لو فيه رسالة (زي خطأ أو نجاح) بنعرضها -->
        <?php if (isset($_SESSION['message'])): ?>
            <p style="color: red;"><?php echo $_SESSION['message'];
            unset($_SESSION['message']); ?></p>
        <?php endif; ?>

        <!-- نموذج تسجيل الدخول -->
        <form action="" method="POST">
            <div class="mb-3 position-relative">
                <label class="form-label">Email</label>
                <i class="bi bi-envelope-fill" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
                <input class="form-control ps-5" type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">Password</label>
                <i class="bi bi-lock-fill" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
                <input class="form-control ps-5" type="password" name="password" placeholder="Enter password" required>
            </div>

            <div class="d-grid mt-3">
                <button class="btn btn-primary" type="submit" name="login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </div>

            <div class="text-center mt-3">
                <a href="create.php" class="text-decoration-none"> Create Acount</a>
            </div>

        </form>
    </div>

</body>

</html>