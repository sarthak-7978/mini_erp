<?php
session_start();
if(!isset($_SESSION['user_id']) || (isset($required_role) && $_SESSION['role'] != $required_role)){
    header("location:" . $base . "index.php");
}
$role = $_SESSION['role'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Campus</title>
    <link rel="stylesheet" href="<?php echo $base; ?>bootstrap/bootstrap.min.css">
    <style>
        .nav-link {
            color: #fff;
            font-weight: 500;
        }
        .min-vh-75 {
            min-height: 75vh;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $base . $role; ?>/dashboard.php">
                E-Campus
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if($role == "admin"){ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>admin/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>admin/courses/courses.php">Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>admin/students/students.php">Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>admin/faculty/faculty.php">Faculty</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>admin/subjects/subjects.php">Subjects</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>admin/notices/notices.php">Notices</a>
                        </li>
                    <?php } elseif($role == "faculty"){ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>faculty/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>faculty/attendance/attendance.php">Attendance</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>faculty/marks/marks.php">Marks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>faculty/notices/notices.php">Notices</a>
                        </li>
                    <?php } elseif($role == "student"){ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>student/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>student/subjects/subjects.php">Academic Details</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>student/attendance/attendance.php">Attendance</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>student/marks/marks.php">Results</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base; ?>student/notices/notices.php">Notices</a>
                        </li>
                    <?php } ?>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3">Welcome, <?php echo $_SESSION['username']; ?></span>
                    <?php if($role == "faculty" || $role == "student"){ ?>
                        <a href="<?php echo $base; ?>auth/change_password.php" class="btn btn-outline-light btn-sm me-2">Change Password</a>
                    <?php } ?>
                    <a href="<?php echo $base; ?>auth/logout.php" class="btn btn-outline-light btn-sm">Log Out</a>
                </div>
            </div>
        </div>
    </nav>
