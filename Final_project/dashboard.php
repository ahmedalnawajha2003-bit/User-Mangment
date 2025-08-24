<?php
session_start();
require('../config/database.php');
require '../classes/User.php';

if (!isset($_SESSION['id'])) {
    die("<p style='color:red;'>You must log in first.</p>");
}

// جلب بيانات المستخدم المسجل فقط
$user_id = $_SESSION['id'];
$is_admin = $_SESSION['is_admin'];

$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($connection, $user_query);
$logged_user = mysqli_fetch_assoc($user_result);

// لو كان أدمن اعرض كل المستخدمين
if ($is_admin == 1) {
    $result = User::getAllUser($connection);
} else {
    // لو كان مستخدم عادي اعرض بياناته فقط
    $result = User::getUserById($connection, $user_id);
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <style>
        body {
            background: linear-gradient(135deg, #f0f4f8, #d9e2ef);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        .card-header {
            background-color: #2575fc;
            color: #fff;
            font-weight: bold;
        }

        .btn-primary {
            border-radius: 50px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .action-buttons a {
            margin-right: 5px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<!-- Admin Dashboard -->
    <div class="container">
        <div class="welcome">
            <h2>Welcome, <?php echo $logged_user['first_name']; ?>!</h2>
            <p class="text-muted"> <?php if ($is_admin == 1) {  ?>
                                            Admin Dashboard
                                       <?php } else {  ?>
                                            User Information
                                           <?php } ?> </p>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Records</span>
                <a href="create.php" class="btn btn-light btn-sm"><i class="bi bi-person-plus"></i> Add New User</a>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['first_name']; ?></td>
                                        <td><?php echo $row['last_name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td>
                                            <?php echo ($row['is_admin'] == 1) ? "Admin" : "User"; ?>
                                        </td>
                                        <td class="action-buttons">
                                            <a href="show.php?id=<?php echo $row['id'] ?>" class="btn btn-info btn-sm"
                                                title="Show"><i class="bi bi-eye"></i></a>

                                            <a href="update.php?id=<?php echo $row['id'] ?>" class="btn btn-warning btn-sm"
                                                title="Update"><i class="bi bi-pencil-square"></i></a>
                                                
                                            <a href="delete.php?id=<?php echo $row['id'] ?>&is_admin=<?php echo $row['is_admin']; ?>"
                                                class="btn btn-danger btn-sm" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this user?');"><i
                                                    class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <p class="text-center text-muted"><em>No records found.</em></p>
                <?php } ?>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="login.php" class="btn btn-outline-primary"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>
    </div>

</body>

</html>