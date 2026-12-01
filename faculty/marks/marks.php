<?php
$base = "../../";
$required_role = "faculty";
include_once $base . "config/navbar.php";
require_once "../../config/db.php";

$user_id = $_SESSION['user_id'];
$subject_id = $_GET['subject_id'] ?? 0;
$exam = $_GET['exam'] ?? 'Mid Term';
$msg = "";
$error = false;

$conn = get_connection();

$sql = "SELECT s.*, c.course_name
        FROM subjects s
        JOIN faculty f ON f.faculty_id = s.faculty_id
        LEFT JOIN courses c ON c.course_id = s.course_id
        WHERE f.user_id = ?
        ORDER BY s.subject_code";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $user_id);
$ps->execute();
$subjects_rs = $ps->get_result();

$subjects = [];
while($row = $subjects_rs->fetch_assoc()){
    $subjects[$row['subject_id']] = $row;
}

$students = [];
if($subject_id && isset($subjects[$subject_id])){
    $sub = $subjects[$subject_id];
    $sql = "SELECT st.student_id, st.roll_no, st.student_name, m.marks_obtained, m.total_marks
            FROM students st
            LEFT JOIN marks m ON m.student_id = st.student_id
                AND m.subject_id = ? AND m.exam_type = ?
            WHERE st.course_id = ? AND st.semester = ?
            ORDER BY st.roll_no";
    $ps = $conn->prepare($sql);
    $ps->bind_param("isii", $subject_id, $exam, $sub['course_id'], $sub['semester']);
    $ps->execute();
    $rs = $ps->get_result();
    $students = $rs->fetch_all(MYSQLI_ASSOC);
}

if($_SERVER['REQUEST_METHOD'] == "POST" && isset($subjects[$subject_id])){
    $obtained_arr = $_POST['marks_obtained'] ?? [];
    $total_arr = $_POST['total_marks'] ?? [];

    $valid = true;
    foreach($students as $st){
        $sid = $st['student_id'];
        $obt = $obtained_arr[$sid] ?? '';
        $tot = $total_arr[$sid] ?? '';

        if($obt === '' || $tot === ''){
            $msg = "Please enter marks for all students. Some fields are empty.";
            $error = true;
            $valid = false;
            break;
        }
        if($tot < 1 || $obt < 0 || $obt > $tot){
            $msg = "Invalid marks for " . $st['roll_no'] . ". Obtained must be between 0 and Total.";
            $error = true;
            $valid = false;
            break;
        }
    }

    if($valid){
        try{
            $conn->begin_transaction();
            $sql = "INSERT INTO marks(student_id, subject_id, exam_type, marks_obtained, total_marks)
                    VALUES(?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE marks_obtained = ?, total_marks = ?";
            $ps = $conn->prepare($sql);

            foreach($students as $i => $st){
                $sid = $st['student_id'];
                $obt = $obtained_arr[$sid];
                $tot = $total_arr[$sid];

                $ps->bind_param("iisiiii", $sid, $subject_id, $exam, $obt, $tot, $obt, $tot);
                $ps->execute();

                $students[$i]['marks_obtained'] = $obt;
                $students[$i]['total_marks'] = $tot;
            }

            $conn->commit();
            $msg = "All Marks Saved Successfully";
            $error = false;
        } catch(mysqli_sql_exception $se){
            $conn->rollback();
            $msg = "DB Error: " . $se->getMessage();
            $error = true;
        }
    } else {
        // Keep submitted values in form on error
        foreach($students as $i => $st){
            $sid = $st['student_id'];
            if(isset($obtained_arr[$sid])){
                $students[$i]['marks_obtained'] = $obtained_arr[$sid];
            }
            if(isset($total_arr[$sid])){
                $students[$i]['total_marks'] = $total_arr[$sid];
            }
        }
    }
}
?>

<main class="container py-4 min-vh-75">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Marks Management</h1>
        <a href="../dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <form action="marks.php" method="get" class="row g-2 mb-4">
        <div class="col-md-5">
            <label>Subject</label>
            <select name="subject_id" class="form-select" required>
                <option value="">Select Subject</option>
                <?php foreach($subjects as $s){ ?>
                    <option value="<?php echo $s['subject_id']; ?>"
                        <?php if($subject_id == $s['subject_id']) echo "selected"; ?>>
                        <?php echo $s['subject_code']; ?> - <?php echo $s['subject_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Exam Type</label>
            <select name="exam" class="form-select">
                <option value="Mid Term" <?php if($exam == 'Mid Term') echo "selected"; ?>>Mid Term</option>
                <option value="End Term" <?php if($exam == 'End Term') echo "selected"; ?>>End Term</option>
            </select>
        </div>
        <div class="col-md-auto align-self-end">
            <input type="submit" class="btn btn-primary" value="Load Students">
        </div>
    </form>

    <?php if($msg != ""){ ?>
        <p class="<?php echo $error ? "text-danger" : "text-success"; ?>"><?php echo $msg; ?></p>
    <?php } ?>

    <?php if($subject_id && isset($subjects[$subject_id])){ ?>
        <?php if(count($students) == 0){ ?>
            <p class="text-muted">No students found for this subject.</p>
        <?php } else { ?>
            <form action="marks.php?subject_id=<?php echo $subject_id; ?>&exam=<?php echo urlencode($exam); ?>" method="post">
                <table class="table table-striped table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>Roll No</th>
                            <th>Student Name</th>
                            <th>Marks Obtained</th>
                            <th>Total Marks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $st){ ?>
                            <tr>
                                <td><?php echo $st['roll_no']; ?></td>
                                <td><?php echo $st['student_name']; ?></td>
                                <td>
                                    <input type="number" name="marks_obtained[<?php echo $st['student_id']; ?>]"
                                           min="0" class="form-control" placeholder="Obtained"
                                           value="<?php echo $st['marks_obtained']; ?>">
                                </td>
                                <td>
                                    <input type="number" name="total_marks[<?php echo $st['student_id']; ?>]"
                                           min="1" class="form-control" placeholder="Total"
                                           value="<?php echo $st['total_marks']; ?>">
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <input type="submit" class="btn btn-success" value="Save All Marks">
            </form>
        <?php } ?>
    <?php } ?>
</main>

<?php
$conn->close();
include_once "../../config/footer.php";
?>
