<?php
session_start();
require_once "config/db.php";

$msg = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $username = strtoupper($_POST['username']);
        $password = $_POST['password'];

        $conn = get_connection();
        $sql = "SELECT * FROM users WHERE username = ?";
        $ps = $conn->prepare($sql);
        $ps->bind_param("s", $username);
        $ps->execute();
        $rs = $ps->get_result();

        if($rs->num_rows == 1){
            $user = $rs->fetch_assoc();
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if($user['role'] == "admin"){
                    header("location:admin/dashboard.php");
                } elseif($user['role'] == "faculty"){
                    header("location:faculty/dashboard.php");
                } elseif($user['role'] == "student"){
                    header("location:student/dashboard.php");
                }
            } else {
                $msg = "Invalid Username or Password";
            }
        } else {
            $msg = "Invalid Username or Password";
        }
        $conn->close();
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Campus - Login</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <style>
        .min-vh-75 {
            min-height: 75vh;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">E-Campus</a>
        </div>
    </nav>

    <main class="container py-5 min-vh-75">
        <div class="text-center mb-4">
            <h1>E-Campus</h1>
            <p class="text-muted">College ERP System</p>
        </div>

        <div class="row">
            <div class="col-md-5 mx-auto">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Login Here</h3>
                    </div>
                    <div class="card-body">
                        <?php if($msg != ""){ ?>
                            <p class="text-danger"><?php echo $msg; ?></p>
                        <?php } ?>

                        <form action="index.php" method="post">
                            <!-- <label>Username</label> -->
                            <input type="text" name="username" class="form-control mb-4" placeholder="Enter Username" required>
                            <!-- <label>Password</label> -->
                            <input type="password" name="password" class="form-control mb-4" placeholder="Enter Password" required>
                            <input type="submit" class="btn btn-primary w-100" value="Log In">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-light text-center py-3 mt-auto">
        <p class="mb-0">&copy; 2026 E-Campus. All Rights Reserved.</p>
    </footer>
    <script src="bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
