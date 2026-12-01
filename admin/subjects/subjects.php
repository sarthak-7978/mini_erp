<?php
$base = "../../";
$required_role = "admin";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$conn = get_connection();
$sql = "SELECT s.*, c.course_name, f.faculty_name
        FROM subjects s
        LEFT JOIN courses c ON c.course_id = s.course_id
        LEFT JOIN faculty f ON f.faculty_id = s.faculty_id
        ORDER BY c.course_name, s.semester, s.subject_code";
$ps = $conn->prepare($sql);
$ps->execute();
$rs = $ps->get_result();
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Subjects</h1>
        <div>
            <a href="subject_add.php" class="btn btn-primary">Add Subject</a>
            <a href="../dashboard.php" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Subject Code</th>
                <th>Subject Name</th>
                <th>Course</th>
                <th>Semester</th>
                <th>Assigned Faculty</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($rs->num_rows == 0){ ?>
                <tr>
                    <td colspan="6" class="text-center">No subjects found</td>
                </tr>
            <?php } ?>

            <?php while($s = $rs->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $s['subject_code']; ?></td>
                    <td><?php echo $s['subject_name']; ?></td>
                    <td><?php echo $s['course_name']; ?></td>
                    <td><?php echo $s['semester']; ?></td>
                    <td><?php echo $s['faculty_name'] ? $s['faculty_name'] : 'Not Assigned'; ?></td>
                    <td>
                        <a href="subject_update.php?id=<?php echo $s['subject_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="subject_delete.php?id=<?php echo $s['subject_id']; ?>"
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
