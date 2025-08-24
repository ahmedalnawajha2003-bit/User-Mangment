<?php

require '../config/database.php';
require '../classes/User.php';

session_start();

$result = User::create($connection);

?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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
    <h3 class="text-center mb-4">Create Account</h3>

    <form method="post" enctype="multipart/form-data">
      <!-- First Name -->
      <div class="mb-3 position-relative">
        <label class="form-label">First Name</label>
         <i class="bi-person-circle" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input type="text" class="form-control ps-5" name="first_name" placeholder="Enter your first name" required>
      </div>

      <!-- Last Name -->
      <div class="mb-3 position-relative">
        <label class="form-label">Last Name</label>
        <i class="bi-person-circle" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input type="text" class="form-control ps-5" name="last_name" placeholder="Enter your last name" required>
      </div>

      <!-- Email -->
      <div class="mb-3 position-relative">
        <label class="form-label">Email</label>
        <i class="bi bi-envelope-fill" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input type="email" class="form-control ps-5" name="email" placeholder="Enter your email" required>
      </div>

      <!-- Password -->
      <div class="mb-3 position-relative">
        <label class="form-label">Password</label>
        <i class="bi bi-lock-fill" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input type="password" class="form-control ps-5" name="password" placeholder="Enter password" required>
      </div>
      
      <!-- Gender -->
      <label class="form-label">Gender</label>
      <div class="mb-3">
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" value="1" required>
          <label class="form-check-label">Male</label>
        </div><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" value="2" required>
          <label class="form-check-label">Female</label>
        </div>
      </div>

      <!-- Address -->
      <div class="mb-3 position-relative">
        <label class="form-label">Address</label>
        <i class="bi-house" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <textarea name="address" class="form-control ps-5" placeholder="Enter Address" required></textarea>
      </div>
      
      <!-- Mobile -->
      <div class="mb-3 position-relative">
        <label for="mobile" class="form-label">Mobile</label>
        <i class="bi-telephone-fill" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input type="text" class="form-control ps-5" name="mobile" placeholder="Enter mobile number" required>
      </div>
      
      <!-- alt Mobile -->
      <div class="mb-3 position-relative">
        <label class="form-label">Alternative Mobile (Optional):</label>
        <i class="bi-telephone-fill" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input type="text" class="form-control ps-5" name="alt_mobile" placeholder="Enter mobile number">
      </div>
      
      
      
      <!-- Profile Image -->
      <div class="mb-3 position-relative">
        <label class="form-label">Profile Image (JPG only)</label>
        <i class="bi-image" style="position: absolute; left: 10px; top: 70%; transform: translateY(-50%); color: #66BB6A;"></i>
        <input class="form-control ps-5" type="file" name="profile_image" accept=".jpg,.jpeg">
      </div>



      <div class="mb-3">
        <label class="form-label">Is Admin(1-Admin, 2-User):</label>
        <input type="text" class="form-control" name="is_admin" placeholder="Enter is admin" required>
      </div>




      <!-- Submit Button -->
      <div class="d-grid mt-3">
        <button type="submit" name="submit" class="btn btn-primary">
          <i class="bi bi-person-plus"></i> Create Account
        </button>
      </div>

      
      <!-- Already have account -->
      <div class="text-center mt-3">
        <a href="login.php" class="text-decoration-none">Already have an account? Login</a>
      </div>
    </form>
  </div>

</body>

</html>