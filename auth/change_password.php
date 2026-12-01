<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("location:../index.php");
}
require_once "../config/db.php";

$role = $_SESSION['role'];
$dashboard = "../" . $role . "/dashboard.php";
$msg = "";
$error = false;

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];
        $user_id = $_SESSION['user_id'];

        if($new != $confirm){
            $msg = "New password and confirm password do not match";
            $error = true;
        } else {
            $conn = get_connection();
            $sql = "SELECT password FROM users WHERE user_id = ?";
            $ps = $conn->prepare($sql);
            $ps->bind_param("i", $user_id);
            $ps->execute();
            $user = $ps->get_result()->fetch_assoc();

            if($user && password_verify($current, $user['password'])){
                $hashed = password_hash($new, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET password = ? WHERE user_id = ?";
                $ps = $conn->prepare($sql);
                $ps->bind_param("si", $hashed, $user_id);
                $ps->execute();

                $msg = "Password Changed Successfully";
                $error = false;
            } else {
                $msg = "Current password is incorrect";
                $error = true;
            }
            $conn->close();
        }
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - E-Campus</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
    <style>
        .min-vh-75 {
            min-height: 75vh;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $dashboard; ?>">E-Campus</a>
            <div class="d-flex">
                <a href="<?php echo $dashboard; ?>" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Log Out</a>
            </div>
        </div>
    </nav>

    <main class="container py-4 min-vh-75">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h3>Change Password</h3>
                    </div>
                    <div class="card-body">
                        <?php if($msg != ""){ ?>
                            <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                        <?php } ?>

                        <form action="change_password.php" method="post">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control mb-2" required>

                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control mb-2" required>

                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control mb-3" required>

                            <input type="submit" class="btn btn-primary" value="Change Password">
                            <a href="<?php echo $dashboard; ?>" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-light text-center py-3">
        <p class="mb-0">&copy; 2026 E-Campus. All Rights Reserved.</p>
    </footer>
    <script src="../bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
