<?php

// require: بتستدعي ملف ثاني لازم ينفذ قبل هاد الملف
// ../config/database.php: هذا الملف مسؤول عن الاتصال بقاعدة البيانات
require '../config/database.php';

class User
{

    // (new بتنادي عليها بدون ما تعمل ) static وظيفتها تعمل إنشاء مستخدم ، ميثود 
    public static function create($connection)
    {
        // مصفوفة لتخزين الأخطاء
        $errors = [];

        // في الفورم submit إذا ضغط المستخدم على زر 
        if (isset($_POST['submit'])) {
            // htmlspecialchars: من الإدخال عشان الحماية HTML/JS بتشيل أي أكواد 
            $first_name = htmlspecialchars($_POST['first_name']);
            $last_name = htmlspecialchars($_POST['last_name']);
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);
            $gender = htmlspecialchars($_POST['gender']);
            $address = htmlspecialchars($_POST['address']);
            $mobile = htmlspecialchars($_POST['mobile']);
            $alt_mobile = htmlspecialchars($_POST['alt_mobile']);
            $profile_image = htmlspecialchars($_POST['profile_image']);
            $is_admin = htmlspecialchars($_POST['is_admin']); // نوع الحساب (أدمن أو عادي)


            // التحقق من الاسم
            if ($first_name == '') {
                $errors[] = 'Name can be empty'; // إذا الاسم فاضي
            } else if (strlen($first_name) <= 3) { // strlen: طول النص
                $errors[] = 'Name can not be less than 3 chars'; // أقل من 3 حروف
            }


            if ($last_name == '') {
                $errors[] = 'Name can be empty'; // إذا الاسم فاضي
            } else if (strlen($last_name) <= 3) { // strlen: طول النص
                $errors[] = 'Name can not be less than 3 chars'; // أقل من 3 حروف
            }


            // التحقق من الايميل
            if ($email == '') {
                $email[] = 'email can not be empty';
            } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email';
            }


            // التحقق من رفع صورة بروفايل
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                $target_dir = "../uploads/"; // المجلد اللي رح نخزن فيه الصور
                $file_name = time() . "_" . basename($_FILES["profile_image"]["name"]);  // اسم مميز للصورة
                $target_file = $target_dir . $file_name;

                // التأكد من صيغة الملف
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                if ($imageFileType != "jpg" && $imageFileType != "jpeg") {
                    $errors[] = "Only JPG or JPEG images are allowed"; // لو مش صورة
                } else {
                    // نقل الصورة من مكانها المؤقت للمجلد
                    move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
                    $profile_image = $file_name;
                }
            } else {
                $profile_image = ''; // إذا ما رفع صورة
            }

            // لو ما في أخطاء أضف المستخدم
            if (empty($result)) {
                $query_insert = "INSERT into users (first_name, last_name, email, password, gender, address, mobile,
                                                    alt_mobile, profile_image, is_admin)
                                 values ('$first_name', '$last_name', '$email', '$password', '$gender', '$address',
                                         '$mobile', '$alt_mobile', '$profile_image', '$is_admin')";

                // mysqli_query: تنفيذ الاستعلام
                $result = mysqli_query($connection, $query_insert);
                if ($result) {
                    // بعد النجاح رح يحوله لصفحة تسجيل الدخول
                    header('Location: index.php');
                    exit();
                }
            }
            return $result;
        }
    }



    // ميثود لتسجيل الدخول
    public static function login($connection, $email, $password)
    {
        $query_login = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($connection, $query_login);

        if (mysqli_num_rows($result) == 1) { // إذا لقى مستخدم واحد
            $row = mysqli_fetch_assoc($result); // يحول النتيجة لمصفوفة
            $_SESSION['email'] = $row['email']; // نخزن الايميل في السيشن
            $_SESSION['id'] = $row['id']; // المستخدم ID نخزن 
            $_SESSION['is_admin'] = $row['is_admin']; // نخزن نوع الحساب في السيشن
            
            header("Location: dashboard.php");

        } else {
            echo 'The Email or Password or Is_Admin not corect...';
        }
    }



    // ميثود تعرض كل المستخدمين
    public static function getAllUser($connection)
    {

        $show_query = "SELECT * FROM users";
        return mysqli_query($connection, $show_query);
    }



    // ID ميثود تعرض مستخدم محدد بالـ 
    public static function getUserById($connection, $id)
    {
        $show_query = "SELECT * FROM users WHERE id = $id";
        return mysqli_query($connection, $show_query);
    }



    // ميثود لتحديث بيانات مستخدم
    public static function update($connection, $id)
    {
        $errors = [];

        // ناخد القيم الجديدة
        if (isset($_POST['submit'])) {
            $New_first_name = htmlspecialchars($_POST['first_name']);
            $New_last_name = htmlspecialchars($_POST['last_name']);
            $New_email = htmlspecialchars($_POST['email']);
            $New_password = htmlspecialchars($_POST['password']);
            $New_gender = htmlspecialchars($_POST['gender']);
            $New_address = htmlspecialchars($_POST['address']);
            $New_mobile = htmlspecialchars($_POST['mobile']);
            $New_alt_mobile = htmlspecialchars($_POST['alt_mobile']);

            // نجيب بيانات المستخدم القديم
            $result = self::getUserById($connection, $id);
            $user = mysqli_fetch_assoc($result);
            $New_profile_image = $user['profile_image']; // الصورة القديمة

            // لو المستخدم رفع صورة جديدة
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
                $target_dir = "../uploads/";
                $file_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
                $target_file = $target_dir . $file_name;

                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                if ($imageFileType != "jpg" && $imageFileType != "jpeg") {
                    $errors[] = "Only JPG or JPEG images are allowed";
                } else {
                    // نحذف الصورة القديمة لو موجودة
                    if (!empty($user['profile_image']) && file_exists($target_dir . $user['profile_image'])) {
                        unlink($target_dir . $user['profile_image']); 
                    }
                    move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
                    $New_profile_image = $file_name;
                }
            }

            // // استعلام التحديث لبيانات المستخدم
            $update_query = "UPDATE users SET 
                   first_name = '$New_first_name',
                   last_name = '$New_last_name',
                   email = '$New_email',
                   password = '$New_password',
                   gender = '$New_gender',
                   address = '$New_address',
                   mobile = '$New_mobile',
                   alt_mobile = '$New_alt_mobile',
                   profile_image = '$New_profile_image'
                 WHERE id = $id";

            if (mysqli_query($connection, $update_query)) {

                header('Location: dashboard.php');
                exit();
            } else {
                $errors[] = "Error updating record: " . mysqli_error($connection);
            }
        }
        return $errors;

    }



    // ميثود لحذف المستخدم
    public static function delete($connection, $id)
    {
        // نجلب معلومات المستخدم الحالي (اللي عامل تسجيل دخول)
        $current_user_id = $_SESSION['user_id'];
        $current_is_admin = $_SESSION['is_admin'];

        // لو كان أدمن
        if ($current_is_admin == 1) {
            // جلب معلومات المستخدم المطلوب حذفه
            $select_query = "SELECT profile_image, is_admin FROM users WHERE id = " . $id;
            $result = mysqli_query($connection, $select_query);
            $user = mysqli_fetch_assoc($result);

            if (!$user) {
                header('Location: dashboard.php?error=user_not_found');
                exit();
            }

            // التحقق: الأدمن ما بيحذف حاله
            if ($id == $current_user_id) {
                header('Location: dashboard.php?error=cannot_delete_self');
                exit();
            }

            // التحقق: الأدمن ما بيحذف أدمن ثاني
            if ($user['is_admin'] == 1) {
                header('Location: dashboard.php?error=cannot_delete_admin');
                exit();
            }

            // جلب صورة المستخدم قبل الحذف
            $select_query = "SELECT profile_image FROM users WHERE id = " . $id;
            $result = mysqli_query($connection, $select_query);
            $user = mysqli_fetch_assoc($result);

            if ($user && !empty($user['profile_image'])) {
                $image_path = "../uploads/" . $user['profile_image'];

                // التأكد أن الملف موجود ثم حذفه
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            // حذف المستخدم (العادي فقط)
            $del_query = "DELETE FROM users WHERE id = " . $id;
            mysqli_query($connection, $del_query);

            // توجيه الأدمن بعد الحذف
            header('Location: dashboard.php?success=deleted');
            exit();
        }

        // لو كان مستخدم عادي
        elseif ($current_is_admin == 2) {
            // المستخدم العادي ما بيقدر يحذف حاله → مجرد إعادة توجيه
            header('Location: dashboard.php?error=cannot_delete_self');
            exit();
        }
    }

    
}

?>