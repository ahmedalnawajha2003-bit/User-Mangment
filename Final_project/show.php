<?php
require('../config/database.php');
require '../classes/User.php';

session_start();

// $_REQUEST['id']: الفورم للي جاي من (id) يعني بجيب قيمة 
// intval(): عشان نتأكد إنها رقم مش نص (integer) بتحول القيمة لعدد صحيح 
$id = intval($_REQUEST['id']);

$result = User::getUserById($connection, $id);

// تقدر توصل للبيانات
$user = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show User</title>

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
            max-width: 900px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            padding: 20px;
        }

        .card-header {
            background-color: #2575fc;
            color: #fff;
            font-weight: bold;
            border-radius: 15px 15px 0 0;
        }

        .profile-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-section img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 15px;
        }

        .profile-role {
            font-size: 1rem;
            color: #6d6c6cff;
        }

        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                User Details
            </div>
            <div class="card-body">
                <?php if ($user) { ?>
                    <!-- صورة البروفايل -->
                    <div class="profile-section">
                        <?php if (!empty($user['profile_image'])): ?>
                            <img src="../uploads/<?php echo $user['profile_image']; ?>" alt="Profile Image">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>

                        <div class="profile-name">
                            <?php echo $user['first_name'] . ' ' . $user['last_name']; ?>
                        </div>

                        <div class="profile-role">
                            <?php echo ($user['is_admin'] == 1) ? 'Admin' : 'User'; ?>
                        </div>
                    </div>

                    <!-- جدول التفاصيل -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                    <th>Gender</th>
                                    <th>Address</th>
                                    <th>Mobile</th>
                                    <th>Alt Mobile</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo $user['password']; ?></td>
                                    <td><?php echo ($user['gender'] == 1) ? 'Male' : 'Female'; ?></td>
                                    <td><?php echo $user['address']; ?></td>
                                    <td><?php echo $user['mobile']; ?></td>
                                    <td><?php echo $user['alt_mobile']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center btn-back">
                        <a href="javascript:history.back()" class="btn btn-primary"><i class="bi bi-arrow-left"></i>
                            Back</a>
                    </div>
                <?php } else { ?>
                    <div class="alert alert-warning text-center">No records were found.</div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>

</html>