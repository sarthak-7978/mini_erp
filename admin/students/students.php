<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$conn = get_connection();
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $key = $_POST['key'];
    $sql = "SELECT s.*, u.username, c.course_name
            FROM students s
            JOIN users u ON u.user_id = s.user_id
            LEFT JOIN courses c ON c.course_id = s.course_id
            WHERE s.student_name LIKE ? OR s.email LIKE ? OR s.mobile LIKE ? OR c.course_name LIKE ?
            ORDER BY c.course_name, s.semester, s.roll_no";
    $ps = $conn->prepare($sql);
    $like_key = "%" . $key . "%";
    $ps->bind_param("ssss", $like_key, $like_key, $like_key, $like_key);
    $ps->execute();
    $rs = $ps->get_result();
}
else{
    $sql = "SELECT s.*, u.username, c.course_name
            FROM students s
            JOIN users u ON u.user_id = s.user_id
            LEFT JOIN courses c ON c.course_id = s.course_id
            ORDER BY c.course_name, s.semester, s.roll_no";
    $ps = $conn->prepare($sql);
    $ps->execute();
    $rs = $ps->get_result();
}
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <form action="students.php" class="d-md-flex gap-2" method="POST">
                <h1 class="h3 mb-0">Students</h1>
                <input type="text" name="key" placeholder="Search by Name, Email, Mobile, Course" class="form-control ">
                <input type="submit" value="Search" class="btn btn-primary">
            </form>
        </div>
        <div>
            <a href="student_add.php" class="btn btn-primary">Add Student</a>
            <a href="../dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Roll No</th>
                <th>Username</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Course</th>
                <th>Semester</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="8" class="text-center">No students found</td>
                </tr>
            <?php } ?>

            <?php while($s = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $s['roll_no']; ?></td>
                    <td><?php echo $s['username']; ?></td>
                    <td><?php echo $s['student_name']; ?></td>
                    <td><?php echo $s['email']; ?></td>
                    <td><?php echo $s['mobile']; ?></td>
                    <td><?php echo $s['course_name'] ? $s['course_name'] : 'Not Assigned'; ?></td>
                    <td><?php echo $s['semester']; ?></td>
                    <td>
                        <a href="student_update.php?id=<?php echo $s['student_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="student_delete.php?id=<?php echo $s['student_id']; ?>"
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
