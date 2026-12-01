<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$conn = get_connection();
$sql = "SELECT * FROM courses ORDER BY course_name";
$ps = $conn->prepare($sql);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Courses</h1>
        <div>
            <a href="course_add.php" class="btn btn-primary">Add Course</a>
            <a href="../dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Course Name</th>
                <th>Total Semesters</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="3" class="text-center">No courses found</td>
                </tr>
            <?php } ?>

            <?php while($c = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $c['course_name']; ?></td>
                    <td><?php echo $c['total_semesters']; ?></td>
                    <td>
                        <a href="course_update.php?id=<?php echo $c['course_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="course_delete.php?id=<?php echo $c['course_id']; ?>"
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
