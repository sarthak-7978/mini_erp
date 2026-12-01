<?php
if(!isset($_GET['id'])){
    header("location:faculty.php");
}
$id = $_GET['id'];

$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$msg = "";
$error = false;
$conn = get_connection();

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $faculty_name = $_POST['faculty_name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $department = $_POST['department'];

        $sql = "UPDATE faculty SET faculty_name = ?, email = ?, mobile = ?, department = ? WHERE faculty_id = ?";
        $ps = $conn->prepare($sql);
        $ps->bind_param("ssssi", $faculty_name, $email, $mobile, $department, $id);
        if($ps->execute()){
            $msg = "Faculty Updated Successfully";
            $error = false;
        }
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}

$sql = "SELECT * FROM faculty WHERE faculty_id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$ps->execute();
$rs = $ps->get_result();

if($rs->num_rows != 1){
?>
    <script>
        alert("Invalid Faculty ID");
        window.location = "faculty.php";
    </script>
<?php
}
$f = $rs->fetch_assoc();
$conn->close();
?>

<main class="container py-4 min-vh-75">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3>Update Faculty</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="faculty_update.php?id=<?php echo $f['faculty_id']; ?>" method="post">
                        <label>Faculty Name</label>
                        <input type="text" name="faculty_name" value="<?php echo $f['faculty_name']; ?>" class="form-control mb-2" required>

                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $f['email']; ?>" class="form-control mb-2">

                        <label>Mobile</label>
                        <input type="text" name="mobile" value="<?php echo $f['mobile']; ?>" class="form-control mb-2">

                        <label>Department</label>
                        <input type="text" name="department" value="<?php echo $f['department']; ?>" class="form-control mb-3">

                        <input type="submit" class="btn btn-primary" value="Update">
                        <a href="faculty.php" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once "../../config/footer.php"; ?>
