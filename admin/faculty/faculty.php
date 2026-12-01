<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$conn = get_connection();
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $key = $_POST['key'];
    $sql = "SELECT f.*, u.username
            FROM faculty f
            JOIN users u ON u.user_id = f.user_id
            WHERE f.faculty_name LIKE ? OR f.email LIKE ? OR f.mobile LIKE ? OR f.department LIKE ?
            ORDER BY f.faculty_name";
    $ps = $conn->prepare($sql);
    $like_key = "%" . $key . "%";
    $ps->bind_param("ssss", $like_key, $like_key, $like_key, $like_key);
    $ps->execute();
    $rs = $ps->get_result();
}
else{
    $sql = "SELECT f.*, u.username
            FROM faculty f
            JOIN users u ON u.user_id = f.user_id
            ORDER BY f.department, f.faculty_name";
    $ps = $conn->prepare($sql);
    $ps->execute();
    $rs = $ps->get_result();
}
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form action="faculty.php" method="post" class="d-md-flex gap-2">
            <h1 class="h3 mb-0">Faculty</h1>
            <input type="text" name="key" placeholder="Search by Name, Email, Mobile, Department" style="width: 340px;" class="form-control">
            <input type="submit" value="Search" class="btn btn-primary">
        </form>
        <div>
            <a href="faculty_add.php" class="btn btn-primary">Add Faculty</a>
            <a href="../dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Username</th>
                <th>Faculty Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Department</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="6" class="text-center">No faculty found</td>
                </tr>
            <?php } ?>

            <?php while($f = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $f['username']; ?></td>
                    <td><?php echo $f['faculty_name']; ?></td>
                    <td><?php echo $f['email']; ?></td>
                    <td><?php echo $f['mobile']; ?></td>
                    <td><?php echo $f['department']; ?></td>
                    <td>
                        <a href="faculty_update.php?id=<?php echo $f['faculty_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="faculty_delete.php?id=<?php echo $f['faculty_id']; ?>"
                           onclick="return confirm('Are you sure?')"
                           class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
