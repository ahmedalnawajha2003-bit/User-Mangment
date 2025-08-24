<?php
require('../config/database.php');
require '../classes/User.php';

session_start();
$errors = [];

$id = intval($_REQUEST['id']); // المستخدم المراد تعديل بياناته

// نحدث البيانات submit لو ضغط 
$errors = User::update($connection, $id);  

// form جلب بيانات المستخدم لعرضها بالـ 
$result = User::getUserById($connection, $id);
$user = mysqli_fetch_row($result);

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Account</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #979ea5ff, #2575fc);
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
    <h3 class="text-center mb-4">Update Account</h3>

    <!--  بنطبع رسالة لو فيه خطأ أو نجاح -->
    <?php if (count($errors) > 0) { ?>
      <h4>Errors</h4>
    <?php } ?>
    <ul>
      <?php foreach ($errors as $error) { ?>
        <li><?php echo $error . '<br>' ?></li>
      <?php } ?>
    </ul>

    <form method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label class="form-label">First Name</label>
        <input type="text" class="form-control" name="first_name" value='<?php echo $user[1] ?>'>
      </div>


      <!-- Last Name -->
      <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" class="form-control" name="last_name" value='<?php echo $user[2] ?>'>
      </div>


      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value='<?php echo $user[3] ?>'>
      </div>


      <!-- Password -->
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" value='<?php echo $user[4] ?>'>
      </div>


      <!-- Gender -->
      <label class="form-label">Gender</label>
      <div class="mb-3">
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" value="1" <?php echo ($user[5] == 1) ? 'checked' : ''; ?>>
          <label class="form-check-label">Male</label>
        </div><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" value="2" <?php echo ($user[5] == 2) ? 'checked' : ''; ?>>
          <label class="form-check-label">Female</label>
        </div>
      </div>




      <!-- Address -->
      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"><?php echo $user[6] ?></textarea>
      </div>


      <!-- Mobile -->
      <div class="mb-3">
        <label for="mobile" class="form-label">Mobile</label>
        <input type="text" class="form-control" name="mobile" value='<?php echo $user[7] ?>'>
      </div>


      <!-- alt Mobile -->
      <div class="mb-3">
        <label class="form-label">Alternative Mobile (Optional):</label>
        <input type="text" class="form-control" name="alt_mobile" value='<?php echo $user[8] ?>'>
      </div>



      <!-- Profile Image -->
      <div class="mb-3">
        <label class="form-label">Profile Image (JPG only)</label>
        <input class="form-control" type="file" name="profile_image" accept=".jpg,.jpeg" value='<?php echo $user[9] ?>'>
      </div>


      <!-- Submit Button -->
      <div class="d-grid mt-3">
        <button type="submit" name="submit" class="btn btn-primary">
          <i class="bi bi-pencil-square"></i> Update
        </button>
      </div>


    </form>
  </div>

</body>

</html>