<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$msg = "";
$error = false;

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $conn = get_connection();
    try{
        $username = strtoupper($_POST['username']);
        $faculty_name = $_POST['faculty_name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $department = $_POST['department'];

        $hashed_password = password_hash(strtolower($username), PASSWORD_DEFAULT);

        $conn->begin_transaction();

        $sql = "INSERT INTO users(username, password, role) VALUES(?, ?, 'faculty')";
        $ps = $conn->prepare($sql);
        $ps->bind_param("ss", $username, $hashed_password);
        $ps->execute();

        $user_id = $conn->insert_id;

        $sql = "INSERT INTO faculty(user_id, faculty_name, email, mobile, department)
                VALUES(?, ?, ?, ?, ?)";
        $ps = $conn->prepare($sql);
        $ps->bind_param("issss", $user_id, $faculty_name, $email, $mobile, $department);
        $ps->execute();

        $conn->commit();
        $msg = "Faculty Added Successfully. Default password is same as username.";
        $error = false;
    } catch(mysqli_sql_exception $se){
        $conn->rollback();
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
    $conn->close();
}
?>

<main class="container py-4 min-vh-75">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Add Faculty</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="faculty_add.php" method="post">
                        <label>Username (Used for Login & Default Password)</label>
                        <input type="text" name="username" class="form-control mb-2" required>

                        <label>Faculty Name</label>
                        <input type="text" name="faculty_name" class="form-control mb-2" required>

                        <label>Email</label>
                        <input type="email" name="email" class="form-control mb-2">

                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control mb-2">

                        <label>Department</label>
                        <input type="text" name="department" class="form-control mb-3">

                        <input type="submit" class="btn btn-primary " value="Add Faculty">
                        <a href="faculty.php" class="btn btn-secondary ">View Faculty</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once "../../config/footer.php"; ?>
