<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$msg = "";
$error = false;

if($_SERVER['REQUEST_METHOD'] == "POST"){
    try{
        $title = $_POST['title'];
        $description = $_POST['description'];
        $notice_date = $_POST['notice_date'];

        $conn = get_connection();
        $sql = "INSERT INTO notices(title, description, notice_date) VALUES(?, ?, ?)";
        $ps = $conn->prepare($sql);
        $ps->bind_param("sss", $title, $description, $notice_date);
        if($ps->execute()){
            $msg = "Notice Published Successfully";
            $error = false;
        }
        $conn->close();
    } catch(mysqli_sql_exception $se){
        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}
?>

<main class="container py-4 min-vh-75">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Publish Notice</h3>
                </div>
                <div class="card-body">
                    <?php if($msg != ""){ ?>
                        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
                    <?php } ?>

                    <form action="notice_add.php" method="post">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control mb-2" required>

                        <label>Date</label>
                        <input type="date" name="notice_date" value="<?php echo date('Y-m-d'); ?>" class="form-control mb-2" required>

                        <label>Description</label>
                        <textarea name="description" rows="4" class="form-control mb-3" required></textarea>

                        <input type="submit" class="btn btn-primary" value="Publish">
                        <a href="notices.php" class="btn btn-secondary">View Notices</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once "../../config/footer.php"; ?>
