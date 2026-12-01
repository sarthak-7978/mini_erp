<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$conn = get_connection();
$sql = "SELECT * FROM notices ORDER BY notice_date DESC, notice_id DESC";
$ps = $conn->prepare($sql);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Notices</h1>
        <div>
            <a href="notice_add.php" class="btn btn-primary">Publish Notice</a>
            <a href="../dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="4" class="text-center">No notices found</td>
                </tr>
            <?php } ?>

            <?php while($n = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $n['notice_date']; ?></td>
                    <td><?php echo $n['title']; ?></td>
                    <td><?php echo $n['description']; ?></td>
                    <td>
                        <a href="notice_update.php?id=<?php echo $n['notice_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="notice_delete.php?id=<?php echo $n['notice_id']; ?>"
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
